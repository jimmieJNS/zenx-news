<?php
if (!defined('IS_ADMIN_FLAG') && PHP_SAPI !== 'cli') { die('Illegal Access'); }
class zcObserverZenxNews extends base
{
    public function __construct() { $this->attach($this, ['NOTIFY_FOOTER_END']); }
    public function update(&$class, $eventID, $paramsArray = [])
    {
        global $current_page_base;
        if ($current_page_base !== 'index' || !empty($_GET['cPath']) || !empty($_GET['manufacturers_id'])) return;
        if (!class_exists('ZenxNewsManager')) require_once __DIR__ . '/../ZenxNewsManager.php';
        $s = ZenxNewsManager::settings();
        if (($s['enabled'] ?? '1') !== '1' || ($s['show_homepage'] ?? '1') !== '1') return;
        echo ZenxNewsManager::renderCards(ZenxNewsManager::articles((int)($s['homepage_count'] ?? 3)), $s['heading'] ?: 'Latest News');
    }
}
