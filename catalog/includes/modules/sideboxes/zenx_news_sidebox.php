<?php
if (!defined('IS_ADMIN_FLAG') && PHP_SAPI !== 'cli') { die('Illegal Access'); }
require_once dirname(__DIR__,2) . '/classes/ZenxNewsManager.php';
$zenxNewsSettings = ZenxNewsManager::settings();
if (($zenxNewsSettings['enabled'] ?? '1') === '1') {
    $zenxNewsSidebox = ZenxNewsManager::articles((int)($zenxNewsSettings['sidebox_count'] ?? 5));
    if ($zenxNewsSidebox) {
        $title = htmlspecialchars($zenxNewsSettings['heading'] ?: 'Latest News', ENT_QUOTES, 'UTF-8');
        $title_link = zen_href_link('zenx_news');
        require $template->get_template_dir('tpl_zenx_news_sidebox.php', DIR_WS_TEMPLATE, $current_page_base, 'sideboxes') . '/tpl_zenx_news_sidebox.php';
    }
}
