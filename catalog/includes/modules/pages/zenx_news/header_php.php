<?php
require_once dirname(__DIR__,3) . '/classes/JnsNewsManager.php';
$zenxNewsSettings = JnsNewsManager::settings();
$zenxNewsId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$zenxNewsArticle = $zenxNewsId ? JnsNewsManager::article($zenxNewsId) : null;
$zenxNewsArticles = $zenxNewsArticle ? [] : JnsNewsManager::articles(50);
$breadcrumb->add($zenxNewsSettings['heading'] ?: 'Latest News');
if ($zenxNewsArticle) $breadcrumb->add($zenxNewsArticle['title']);
