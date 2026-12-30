<?php
if (!defined('IS_ADMIN_FLAG') && PHP_SAPI !== 'cli') { die('Illegal Access'); }
use Zencart\PluginSupport\ScriptedInstaller as ScriptedInstallBase;
class ScriptedInstaller extends ScriptedInstallBase
{
    /**
     * Rename migration: releases before v1.0.1 shipped under the legacy
     * plugin folder/identity JnsNews; this release ships as ZenxNews.
     * Configuration keys, tables, settings and merchant data are
     * preserved untouched. This removes the legacy plugin registration,
     * moves version history and admin-profile access to the new
     * identity, deregisters the legacy admin page(s), and rewrites any
     * stored set_function/use_function strings that named legacy
     * classes/functions. The legacy strings in this one method are the
     * only place the old identity remains, solely to find and migrate
     * it. After installing v1.0.1 the old plugin folder can be deleted.
     */
    private function migrateRenamedPlugin(): void
    {
        global $db;
        $legacyKey = 'JnsNews';
        $legacyPages = ['jnsNews'];
        $newPage = 'zenxNews';
        $prefix = defined('DB_PREFIX') ? (string)DB_PREFIX : '';
        $exists = static function (string $table) use ($db): bool {
            $row = $db->Execute("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '" . zen_db_input($table) . "' LIMIT 1");
            return !$row->EOF;
        };
        $versionsTable = defined('TABLE_PLUGIN_CONTROL_VERSIONS') ? TABLE_PLUGIN_CONTROL_VERSIONS : $prefix . 'plugin_control_versions';
        if ($exists($versionsTable)) {
            $db->Execute("INSERT IGNORE INTO " . $versionsTable . " (unique_key, version, author, zc_versions, infs) SELECT 'ZenxNews', version, 'zenX', zc_versions, infs FROM " . $versionsTable . " WHERE unique_key = '" . zen_db_input($legacyKey) . "'");
            $db->Execute("DELETE FROM " . $versionsTable . " WHERE unique_key = '" . zen_db_input($legacyKey) . "'");
        }
        $pluginTable = defined('TABLE_PLUGIN_CONTROL') ? TABLE_PLUGIN_CONTROL : $prefix . 'plugin_control';
        if ($exists($pluginTable)) {
            $db->Execute("DELETE FROM " . $pluginTable . " WHERE unique_key = '" . zen_db_input($legacyKey) . "'");
        }
        $profilesTable = defined('TABLE_ADMIN_PAGES_TO_PROFILES') ? TABLE_ADMIN_PAGES_TO_PROFILES : $prefix . 'admin_pages_to_profiles';
        foreach ($legacyPages as $legacyPage) {
            if ($newPage !== null && $exists($profilesTable)) {
                $db->Execute("INSERT IGNORE INTO " . $profilesTable . " (profile_id, page_key) SELECT profile_id, '" . zen_db_input($newPage) . "' FROM " . $profilesTable . " WHERE page_key = '" . zen_db_input($legacyPage) . "'");
                $db->Execute("DELETE FROM " . $profilesTable . " WHERE page_key = '" . zen_db_input($legacyPage) . "'");
            }
        }
        if ($legacyPages !== [] && function_exists('zen_deregister_admin_pages')) {
            zen_deregister_admin_pages($legacyPages);
        }
        $configTable = defined('TABLE_CONFIGURATION') ? TABLE_CONFIGURATION : $prefix . 'configuration';
        if ($exists($configTable)) {
            $rows = $db->Execute("SELECT configuration_id, set_function, use_function FROM " . $configTable . " WHERE set_function LIKE '%jns%' OR set_function LIKE '%Jns%' OR use_function LIKE '%jns%' OR use_function LIKE '%Jns%'");
            $map = ['JnsNews' => 'ZenxNews', 'jns_lac_' => 'zenx_lac_'];
            while (!$rows->EOF) {
                $set = str_replace(array_keys($map), array_values($map), (string)($rows->fields['set_function'] ?? ''));
                $use = str_replace(array_keys($map), array_values($map), (string)($rows->fields['use_function'] ?? ''));
                if ($set !== (string)($rows->fields['set_function'] ?? '') || $use !== (string)($rows->fields['use_function'] ?? '')) {
                    $db->Execute("UPDATE " . $configTable . " SET set_function = '" . zen_db_input($set) . "', use_function = '" . zen_db_input($use) . "' WHERE configuration_id = " . (int)$rows->fields['configuration_id']);
                }
                $rows->MoveNext();
            }
        }
    }

    protected function executeInstall()
    {
        $this->migrateRenamedPlugin();
        global $db;
        $db->Execute("CREATE TABLE IF NOT EXISTS " . DB_PREFIX . "zenx_news_articles (
            article_id int(11) NOT NULL AUTO_INCREMENT,
            title varchar(255) NOT NULL DEFAULT '',
            excerpt text,
            content mediumtext,
            image varchar(255) NOT NULL DEFAULT '',
            status tinyint(1) NOT NULL DEFAULT 1,
            start_date date DEFAULT NULL,
            end_date date DEFAULT NULL,
            sort_order int(11) NOT NULL DEFAULT 0,
            author varchar(128) NOT NULL DEFAULT '',
            date_added datetime DEFAULT NULL,
            last_modified datetime DEFAULT NULL,
            PRIMARY KEY (article_id), KEY idx_status_date (status,start_date,end_date)
        ) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4");
        $db->Execute("CREATE TABLE IF NOT EXISTS " . DB_PREFIX . "zenx_news_settings (
            setting_key varchar(64) NOT NULL, setting_value varchar(255) NOT NULL DEFAULT '',
            PRIMARY KEY (setting_key)
        ) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4");
        foreach ([['enabled','1'],['heading','Latest News'],['homepage_count','3'],['sidebox_count','5'],['show_homepage','1']] as $s) {
            $db->Execute("INSERT IGNORE INTO " . DB_PREFIX . "zenx_news_settings (setting_key,setting_value) VALUES ('" . $s[0] . "','" . $s[1] . "')");
        }
        if (!zen_page_key_exists('zenxNews')) {
            zen_register_admin_page('zenxNews', 'BOX_ZENX_NEWS', 'FILENAME_ZENX_NEWS', '', 'tools', 'Y', 29);
        }
        $db->Execute("INSERT IGNORE INTO " . DB_PREFIX . "admin_pages_to_profiles (profile_id, page_key) VALUES (1, 'zenxNews')");
        // sidebox layout entry (off by default; enable in Layout Boxes Controller)
        $chk = $db->Execute("SELECT layout_id FROM " . DB_PREFIX . "layout_boxes WHERE layout_box_name='zenx_news_sidebox.php' LIMIT 1");
        if ($chk->EOF) {
            $tpl = $db->Execute("SELECT layout_template FROM " . DB_PREFIX . "layout_boxes LIMIT 1");
            $template = $tpl->EOF ? 'template_default' : $tpl->fields['layout_template'];
            $db->Execute("INSERT INTO " . DB_PREFIX . "layout_boxes (layout_template,layout_box_name,layout_box_status,layout_box_location,layout_box_sort_order,layout_box_sort_order_single,layout_box_status_single) VALUES ('" . zen_db_input($template) . "','zenx_news_sidebox.php',0,0,29,29,0)");
        }
        parent::executeInstall();
    }
    protected function executeUpgrade($oldVersion = null) { $this->executeInstall(); parent::executeUpgrade($oldVersion); }
    protected function executeUninstall()
    {
        global $db;
        zen_deregister_admin_pages(['zenxNews', 'jnsNews']);
        $db->Execute("DELETE FROM " . DB_PREFIX . "admin_pages_to_profiles WHERE page_key IN ('zenxNews', 'jnsNews')");
        $db->Execute("DELETE FROM " . DB_PREFIX . "layout_boxes WHERE layout_box_name='zenx_news_sidebox.php'");
        // Tables retained intentionally; see README purge SQL.
        parent::executeUninstall();
    }
}
