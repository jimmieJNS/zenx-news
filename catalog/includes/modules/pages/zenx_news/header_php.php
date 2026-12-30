<?php
if (!defined('IS_ADMIN_FLAG') && PHP_SAPI !== 'cli') { die('Illegal Access'); }
require_once dirname(__DIR__,3) . '/classes/ZenxNewsManager.php';
$zenxNewsSettings = ZenxNewsManager::settings();
$zenxNewsId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$zenxNewsArticle = $zenxNewsId ? ZenxNewsManager::article($zenxNewsId) : null;
$zenxNewsArticles = $zenxNewsArticle ? [] : ZenxNewsManager::articles(50);
$breadcrumb->add($zenxNewsSettings['heading'] ?: 'Latest News');
if ($zenxNewsArticle) $breadcrumb->add($zenxNewsArticle['title']);
