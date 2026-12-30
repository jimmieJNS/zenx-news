<?php
if (!defined('IS_ADMIN_FLAG') && PHP_SAPI !== 'cli') { die('Illegal Access'); }
if (!defined('FILENAME_ZENX_NEWS')) define('FILENAME_ZENX_NEWS', 'zenx_news');
// Legacy alias for cross-plugin/template references (dual-read).
if (!defined('FILENAME_JNS_NEWS')) define('FILENAME_JNS_NEWS', 'zenx_news');
