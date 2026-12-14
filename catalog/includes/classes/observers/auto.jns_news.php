<?php
class zcObserverJnsNews extends base
{
    public function __construct() { $this->attach($this, ['NOTIFY_FOOTER_END']); }
    public function update(&$class, $eventID, $paramsArray = [])
    {
        global $current_page_base;
        if ($current_page_base !== 'index' || !empty($_GET['cPath']) || !empty($_GET['manufacturers_id'])) return;
        if (!class_exists('JnsNewsManager')) require_once __DIR__ . '/../JnsNewsManager.php';
        $s = JnsNewsManager::settings();
        if (($s['enabled'] ?? '1') !== '1' || ($s['show_homepage'] ?? '1') !== '1') return;
        echo JnsNewsManager::renderCards(JnsNewsManager::articles((int)($s['homepage_count'] ?? 3)), $s['heading'] ?: 'Latest News');
    }
}
