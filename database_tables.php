<?php
if (!defined('IS_ADMIN_FLAG') && PHP_SAPI !== 'cli') { die('Illegal Access'); }
if (!defined('TABLE_ZENX_NEWS_ARTICLES')) define('TABLE_ZENX_NEWS_ARTICLES', DB_PREFIX . 'zenx_news_articles');
if (!defined('TABLE_ZENX_NEWS_SETTINGS')) define('TABLE_ZENX_NEWS_SETTINGS', DB_PREFIX . 'zenx_news_settings');
