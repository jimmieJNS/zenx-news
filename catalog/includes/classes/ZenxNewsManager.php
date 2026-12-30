<?php
if (!defined('IS_ADMIN_FLAG') && PHP_SAPI !== 'cli') { die('Illegal Access'); }
class ZenxNewsManager
{
    public static function settings(): array
    {
        global $db;
        $out = ['enabled'=>'1','heading'=>'Latest News','homepage_count'=>'3','sidebox_count'=>'5','show_homepage'=>'1'];
        try {
            $r = $db->Execute("SELECT setting_key, setting_value FROM " . TABLE_ZENX_NEWS_SETTINGS);
            while (!$r->EOF) { $out[$r->fields['setting_key']] = $r->fields['setting_value']; $r->MoveNext(); }
        } catch (Throwable $e) {}
        return $out;
    }
    public static function articles(int $limit = 10): array
    {
        global $db; $out = [];
        try {
            $r = $db->Execute("SELECT * FROM " . TABLE_ZENX_NEWS_ARTICLES . " WHERE status=1 AND (start_date IS NULL OR start_date<=CURDATE()) AND (end_date IS NULL OR end_date>=CURDATE()) ORDER BY sort_order ASC, start_date DESC, article_id DESC LIMIT " . max(1,$limit));
            while (!$r->EOF) { $out[] = $r->fields; $r->MoveNext(); }
        } catch (Throwable $e) {}
        return $out;
    }
    public static function article(int $id): ?array
    {
        global $db;
        try {
            $r = $db->Execute("SELECT * FROM " . TABLE_ZENX_NEWS_ARTICLES . " WHERE article_id=" . (int)$id . " AND status=1 AND (start_date IS NULL OR start_date<=CURDATE()) AND (end_date IS NULL OR end_date>=CURDATE()) LIMIT 1");
            return $r->EOF ? null : $r->fields;
        } catch (Throwable $e) { return null; }
    }
    public static function excerpt(array $a, int $len = 160): string
    {
        $t = trim((string)($a['excerpt'] ?? ''));
        if ($t === '') $t = trim(strip_tags((string)($a['content'] ?? '')));
        return mb_strlen($t) > $len ? mb_substr($t,0,$len) . '…' : $t;
    }
    public static function url(array $a): string
    {
        return zen_href_link('zenx_news', 'id=' . (int)$a['article_id']);
    }
    public static function renderCards(array $articles, string $heading): string
    {
        if (!$articles) return '';
        $h = '<section class="zenx-news"><h2>' . htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') . '</h2><div class="zenx-news-grid">';
        foreach ($articles as $a) {
            $h .= '<article class="zenx-news-card">';
            if (!empty($a['image'])) $h .= '<a href="' . self::url($a) . '"><img src="' . htmlspecialchars(DIR_WS_IMAGES . $a['image'], ENT_QUOTES, 'UTF-8') . '" alt=""></a>';
            $h .= '<h3><a href="' . self::url($a) . '">' . htmlspecialchars($a['title'], ENT_QUOTES, 'UTF-8') . '</a></h3>';
            if (!empty($a['start_date'])) $h .= '<div class="zenx-news-date">' . htmlspecialchars(date('M j, Y', strtotime($a['start_date'])), ENT_QUOTES, 'UTF-8') . '</div>';
            $h .= '<p>' . htmlspecialchars(self::excerpt($a), ENT_QUOTES, 'UTF-8') . '</p><a class="zenx-news-more" href="' . self::url($a) . '">Read more</a></article>';
        }
        return $h . '</div></section>';
    }
}

// Legacy class alias for cross-plugin/template references (dual-read).
if (!class_exists('JnsNewsManager', false)) class_alias('ZenxNewsManager', 'JnsNewsManager');
