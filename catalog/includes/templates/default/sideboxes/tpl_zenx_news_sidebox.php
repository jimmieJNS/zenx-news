<?php
if (!defined('IS_ADMIN_FLAG') && PHP_SAPI !== 'cli') { die('Illegal Access'); }
$content = '<div class="sideBoxContent zenx-news-sidebox"><ul>';
foreach ($zenxNewsSidebox as $a) {
    $content .= '<li><a href="' . ZenxNewsManager::url($a) . '">' . htmlspecialchars($a['title'], ENT_QUOTES, 'UTF-8') . '</a></li>';
}
$content .= '</ul><a href="' . zen_href_link('zenx_news') . '">View all news</a></div>';
require $template->get_template_dir('tpl_box_default_left.php', DIR_WS_TEMPLATE, $current_page_base, 'common') . '/tpl_box_default_left.php';
