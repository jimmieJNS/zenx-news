<?php
use Zencart\PluginSupport\ScriptedInstaller as ScriptedInstallBase;
class ScriptedInstaller extends ScriptedInstallBase
{
    protected function executeInstall()
    {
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
        if (!zen_page_key_exists('jnsNews')) {
            zen_register_admin_page('jnsNews', 'BOX_JNS_NEWS', 'FILENAME_JNS_NEWS', '', 'tools', 'Y', 29);
        }
        // sidebox layout entry (off by default; enable in Layout Boxes Controller)
        $chk = $db->Execute("SELECT layout_box_id FROM " . DB_PREFIX . "layout_boxes WHERE layout_box_name='zenx_news_sidebox.php' LIMIT 1");
        if ($chk->EOF) {
            $tpl = $db->Execute("SELECT layout_template FROM " . DB_PREFIX . "layout_boxes LIMIT 1");
            $template = $tpl->EOF ? 'template_default' : $tpl->fields['layout_template'];
            $db->Execute("INSERT INTO " . DB_PREFIX . "layout_boxes (layout_template,layout_box_name,layout_box_status,layout_box_location,layout_box_sort_order,layout_box_sort_order_single,layout_box_status_single) VALUES ('" . zen_db_input($template) . "','zenx_news_sidebox.php',0,0,29,29,0)");
        }
        parent::executeInstall();
    }
    protected function executeUpgrade($oldVersion) { $this->executeInstall(); }
    protected function executeUninstall()
    {
        global $db;
        zen_deregister_admin_pages(['jnsNews']);
        $db->Execute("DELETE FROM " . DB_PREFIX . "layout_boxes WHERE layout_box_name='zenx_news_sidebox.php'");
        // Tables retained intentionally; see README purge SQL.
        parent::executeUninstall();
    }
}
