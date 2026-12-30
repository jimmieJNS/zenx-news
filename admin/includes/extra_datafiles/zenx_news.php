<?php
if (!defined('IS_ADMIN_FLAG') && PHP_SAPI !== 'cli') { die('Illegal Access'); }
if (!defined('FILENAME_ZENX_NEWS')) define('FILENAME_ZENX_NEWS', 'zenx_news');
if (!defined('TABLE_ZENX_NEWS_ARTICLES')) define('TABLE_ZENX_NEWS_ARTICLES', DB_PREFIX . 'zenx_news_articles');
if (!defined('TABLE_ZENX_NEWS_SETTINGS')) define('TABLE_ZENX_NEWS_SETTINGS', DB_PREFIX . 'zenx_news_settings');
// Legacy alias for cross-plugin/template references (dual-read).
if (!defined('FILENAME_JNS_NEWS')) define('FILENAME_JNS_NEWS', 'zenx_news');
