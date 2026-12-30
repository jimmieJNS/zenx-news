<?php 
if (!defined('IS_ADMIN_FLAG') && PHP_SAPI !== 'cli') { die('Illegal Access'); }
if (!empty($zenxNewsArticle)) { $a=$zenxNewsArticle; ?>
<div class="centerColumn zenx-news-page">
 <h1><?php echo htmlspecialchars($a['title'],ENT_QUOTES,'UTF-8'); ?></h1>
 <?php if(!empty($a['start_date'])){ ?><div class="zenx-news-date"><?php echo htmlspecialchars(date('F j, Y',strtotime($a['start_date'])),ENT_QUOTES,'UTF-8'); ?></div><?php } ?>
 <?php if(!empty($a['image'])){ ?><p><img class="zenx-news-hero" src="<?php echo htmlspecialchars(DIR_WS_IMAGES.$a['image'],ENT_QUOTES,'UTF-8'); ?>" alt=""></p><?php } ?>
 <div class="zenx-news-content"><?php echo $a['content']; ?></div>
 <p><a href="<?php echo zen_href_link('zenx_news'); ?>">&laquo; All news</a></p>
</div>
<?php } else { ?>
<div class="centerColumn zenx-news-page">
 <h1><?php echo htmlspecialchars($zenxNewsSettings['heading'] ?: 'Latest News',ENT_QUOTES,'UTF-8'); ?></h1>
 <?php if(empty($zenxNewsArticles)){ ?><p>No news articles yet.</p><?php } else { echo ZenxNewsManager::renderCards($zenxNewsArticles, ''); } ?>
</div>
<?php } ?>
