<?php
if (!defined('IS_ADMIN_FLAG') && !is_file('includes/application_top.php')) { die('Illegal Access'); }
require 'includes/application_top.php';
function zn_e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function zn_settings($db){$o=['enabled'=>'1','heading'=>'Latest News','homepage_count'=>'3','sidebox_count'=>'5','show_homepage'=>'1'];$r=$db->Execute("SELECT * FROM ".TABLE_ZENX_NEWS_SETTINGS);while(!$r->EOF){$o[$r->fields['setting_key']]=$r->fields['setting_value'];$r->MoveNext();}return $o;}
$action=$_GET['action']??''; $id=(int)($_GET['id']??$_POST['id']??0);
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(empty($_POST['securityToken'])||$_POST['securityToken']!==$_SESSION['securityToken']){$messageStack->add_session('Security token mismatch','error');zen_redirect(zen_href_link(FILENAME_ZENX_NEWS));}
  if($action==='settings'){
    foreach(['enabled','show_homepage'] as $k){$v=isset($_POST[$k])?'1':'0';$db->Execute("INSERT INTO ".TABLE_ZENX_NEWS_SETTINGS." VALUES ('$k','$v') ON DUPLICATE KEY UPDATE setting_value='$v'");}
    foreach(['heading','homepage_count','sidebox_count'] as $k){$v=zen_db_prepare_input($_POST[$k]??'');$db->Execute("INSERT INTO ".TABLE_ZENX_NEWS_SETTINGS." VALUES ('$k','".zen_db_input($v)."') ON DUPLICATE KEY UPDATE setting_value='".zen_db_input($v)."'");}
    $messageStack->add_session('zenX News settings saved','success');
  } elseif($action==='save'){
    $title=zen_db_prepare_input($_POST['title']??'');$excerpt=zen_db_prepare_input($_POST['excerpt']??'');$content=$_POST['content']??'';
    $status=isset($_POST['status'])?1:0;$start=zen_db_prepare_input($_POST['start_date']??'');$end=zen_db_prepare_input($_POST['end_date']??'');
    $sort=(int)($_POST['sort_order']??0);$image=zen_db_prepare_input($_POST['image_existing']??'');
    if(!empty($_FILES['image']['name'])){
      $dir=DIR_FS_CATALOG_IMAGES.'news/'; if(!is_dir($dir)) mkdir($dir,0755,true);
      $fn=preg_replace('/[^A-Za-z0-9._-]/','_',basename($_FILES['image']['name']));
      if(preg_match('/\.(jpg|jpeg|png|gif|webp)$/i',$fn)&&move_uploaded_file($_FILES['image']['tmp_name'],$dir.$fn)) $image='news/'.$fn;
    }
    $sd=$start?"'".zen_db_input($start)."'":'NULL';$ed=$end?"'".zen_db_input($end)."'":'NULL';
    if($id>0){$db->Execute("UPDATE ".TABLE_ZENX_NEWS_ARTICLES." SET title='".zen_db_input($title)."',excerpt='".zen_db_input($excerpt)."',content='".zen_db_input($content)."',image='".zen_db_input($image)."',status=$status,start_date=$sd,end_date=$ed,sort_order=$sort,last_modified=NOW() WHERE article_id=$id");}
    else{$db->Execute("INSERT INTO ".TABLE_ZENX_NEWS_ARTICLES." (title,excerpt,content,image,status,start_date,end_date,sort_order,date_added,last_modified) VALUES ('".zen_db_input($title)."','".zen_db_input($excerpt)."','".zen_db_input($content)."','".zen_db_input($image)."',$status,$sd,$ed,$sort,NOW(),NOW())");}
    $messageStack->add_session('Article saved','success');
  } elseif($action==='delete'&&$id>0){$db->Execute("DELETE FROM ".TABLE_ZENX_NEWS_ARTICLES." WHERE article_id=$id");$messageStack->add_session('Article deleted','success');}
  elseif($action==='toggle'&&$id>0){$db->Execute("UPDATE ".TABLE_ZENX_NEWS_ARTICLES." SET status=1-status WHERE article_id=$id");}
  zen_redirect(zen_href_link(FILENAME_ZENX_NEWS));
}
$settings=zn_settings($db);$edit=null;
if($action==='edit'&&$id>0){$r=$db->Execute("SELECT * FROM ".TABLE_ZENX_NEWS_ARTICLES." WHERE article_id=$id");if(!$r->EOF)$edit=$r->fields;}
$rows=[];$r=$db->Execute("SELECT * FROM ".TABLE_ZENX_NEWS_ARTICLES." ORDER BY sort_order ASC,start_date DESC,article_id DESC");while(!$r->EOF){$rows[]=$r->fields;$r->MoveNext();}
?>
<!doctype html>
<html <?php echo HTML_PARAMS; ?>>
<head>
<?php require DIR_WS_INCLUDES . 'admin_html_head.php'; ?>
<style>
.zenx-news-admin{padding:18px 22px 28px}.zenx-news-admin h1{color:var(--zenx-primary,#1b3a5c);font-weight:700}
body.zenx-admin-skin.zenx-dark .zenx-news-admin h1{color:#fff}
.zenx-news-admin .card{background:#fff;border:1px solid #e1e8f0;border-radius:10px;padding:16px;margin:14px 0;box-shadow:0 1px 4px rgba(0,0,0,.06)}
body.zenx-admin-skin.zenx-dark .zenx-news-admin .card{background:#1e242e;border-color:#333c48;color:#dde3ea}
.zenx-news-admin .table>tbody>tr>td{vertical-align:middle;padding:8px 12px}
.zenx-news-admin .thumb{width:92px}.zenx-news-admin .thumb img{width:84px;height:48px;object-fit:cover;border-radius:6px;display:block}
.zenx-news-admin .actions{white-space:nowrap;text-align:right}.zenx-news-admin .actions .btn{min-height:34px;padding:6px 12px;margin-left:4px}
.zenx-news-admin label{display:block;margin:10px 0 4px;font-weight:600}.zenx-news-admin .form-control{width:100%}
body.zenx-admin-skin.zenx-dark .zenx-news-admin .form-control{background:#232b36;color:#dde3ea;border-color:#3a4452}
.zenx-news-admin .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px}
.zxmg-help{border:1px solid #dbe3ec;border-radius:12px;background:#fff;color:#1c2733;padding:12px 16px;margin:14px 0}
.zxmg-help>summary{cursor:pointer;font-weight:700;font-size:16px;list-style:none}
.zxmg-help>summary::-webkit-details-marker{display:none}
.zxmg-help>summary:before{content:"\25B8 ";color:#2b6cb0}
.zxmg-help[open]>summary:before{content:"\25BE "}
.zxmg-help div{margin-top:8px}
.zxmg-badge{display:inline-block;padding:3px 10px;border-radius:999px;background:#e8eef5;color:#1b3a5c;font-size:12px;font-weight:700;white-space:nowrap}
.zxmg-badge.good{background:#dff2e2;color:#14532d}
.zxmg-badge.warn{background:#fdf0d3;color:#713f12}
.zxmg-badge.bad{background:#fbe0e0;color:#7f1d1d}
.zxmg-badge.muted{background:#e5e7eb;color:#374151}
.zxmg-savebar{position:sticky;bottom:0;z-index:25;display:flex;gap:14px;align-items:center;flex-wrap:wrap;background:#fff;border:1px solid #dbe3ec;border-radius:12px;padding:13px 16px;margin-top:16px;box-shadow:0 -2px 10px rgba(0,0,0,.08);color:#1c2733}
.zxmg-unsaved{display:none;font-weight:700;color:#92400e;background:#fef3c7;border-radius:999px;padding:5px 13px}
.zxmg-unsaved.on{display:inline-block}
body.zenx-admin-skin.zenx-dark .zxmg-help{background:#1e242e;border-color:#39434f;color:#e2e8f0}
body.zenx-admin-skin.zenx-dark .zxmg-badge{background:#31435a;color:#d6e7f8}
body.zenx-admin-skin.zenx-dark .zxmg-badge.good{background:#1d4028;color:#b7e4c7}
body.zenx-admin-skin.zenx-dark .zxmg-badge.warn{background:#4a3a17;color:#f5dfae}
body.zenx-admin-skin.zenx-dark .zxmg-badge.bad{background:#4a2222;color:#f3c2c2}
body.zenx-admin-skin.zenx-dark .zxmg-badge.muted{background:#374151;color:#e5e7eb}
body.zenx-admin-skin.zenx-dark .zxmg-savebar{background:#232b36;border-color:#39434f;color:#e2e8f0}
body.zenx-admin-skin.zenx-dark .zxmg-unsaved{color:#fde68a;background:#4a3a17}
</style>
</head>
<body>
<?php require DIR_WS_INCLUDES . 'header.php'; ?>
<div class="container-fluid zenx-news-admin">
<h1>zenX News Manager</h1>
<p>Publish store news. Storefront page: <a href="<?php echo zen_catalog_href_link('zenx_news'); ?>" target="_blank">index.php?main_page=zenx_news</a>. Homepage block and sidebox show only enabled, in-date articles.</p>
<details class="zxmg-help"><summary>How It Works</summary><div>
<p>Add a title, excerpt, content, optional image, start/end dates, sort order and Enabled, then Save article. Only enabled, in-date articles display &mdash; on the homepage block (Settings below), the news page, and the optional sidebox (enable it in Layout Boxes Controller).</p>
<p>Use the start/end dates to schedule an article ahead or take it down automatically; disable it here to hide it right away without deleting it.</p>
</div></details>

<div class="card"><h3>Settings</h3>
<?php echo zen_draw_form('zn_settings',FILENAME_ZENX_NEWS,'action=settings','post','data-zxmg-dirty="1"'); echo zen_draw_hidden_field('securityToken',$_SESSION['securityToken']); ?>
<div class="grid">
<label><input type="checkbox" name="enabled" value="1" <?php echo $settings['enabled']==='1'?'checked':''; ?>> Enabled</label>
<label><input type="checkbox" name="show_homepage" value="1" <?php echo $settings['show_homepage']==='1'?'checked':''; ?>> Show on homepage</label>
<div><label>Heading</label><input class="form-control" name="heading" value="<?php echo zn_e($settings['heading']); ?>"></div>
<div><label>Homepage count</label><input class="form-control" type="number" min="1" max="12" name="homepage_count" value="<?php echo zn_e($settings['homepage_count']); ?>"></div>
<div><label>Sidebox count</label><input class="form-control" type="number" min="1" max="20" name="sidebox_count" value="<?php echo zn_e($settings['sidebox_count']); ?>"></div>
</div><div class="zxmg-savebar"><button class="btn btn-primary" type="submit">Save settings</button><span class="zxmg-unsaved">Unsaved changes</span></div></form></div>

<div class="card"><h3><?php echo $edit?'Edit article':'New article'; ?></h3>
<?php echo zen_draw_form('zn_save',FILENAME_ZENX_NEWS,'action=save','post','enctype="multipart/form-data" data-zxmg-dirty="1"'); echo zen_draw_hidden_field('securityToken',$_SESSION['securityToken']); if($edit)echo zen_draw_hidden_field('id',$edit['article_id']); echo zen_draw_hidden_field('image_existing',$edit['image']??''); ?>
<label>Title</label><input class="form-control" name="title" required value="<?php echo zn_e($edit['title']??''); ?>">
<label>Excerpt</label><textarea class="form-control" name="excerpt" rows="2"><?php echo zn_e($edit['excerpt']??''); ?></textarea>
<label>Content (HTML allowed)</label><textarea class="form-control" name="content" rows="8"><?php echo zn_e($edit['content']??''); ?></textarea>
<div class="grid">
<div><label>Image upload</label><input class="form-control" type="file" name="image" accept="image/*"><?php if(!empty($edit['image']))echo '<div>'.zn_e($edit['image']).'</div>'; ?></div>
<div><label>Start date</label><input class="form-control" type="date" name="start_date" value="<?php echo zn_e($edit['start_date']??date('Y-m-d')); ?>"></div>
<div><label>End date</label><input class="form-control" type="date" name="end_date" value="<?php echo zn_e($edit['end_date']??''); ?>"></div>
<div><label>Sort order</label><input class="form-control" type="number" name="sort_order" value="<?php echo zn_e($edit['sort_order']??0); ?>"></div>
<label><input type="checkbox" name="status" value="1" <?php echo (!$edit||$edit['status']==1)?'checked':''; ?>> Enabled</label>
</div>
<div class="zxmg-savebar"><button class="btn btn-primary" type="submit">Save article</button><span class="zxmg-unsaved">Unsaved changes</span> <?php if($edit){ ?><a class="btn btn-default" href="<?php echo zen_href_link(FILENAME_ZENX_NEWS); ?>">Cancel</a><?php } ?></div>
</form></div>

<div class="card"><h3>Articles (<?php echo count($rows); ?>)</h3>
<?php if(!$rows){ ?><p>No articles yet. Add a real article above — dummy/template articles are not migrated.</p><?php } else { ?>
<table class="table table-striped table-hover"><thead><tr><th>ID</th><th>Title</th><th>Image</th><th>Start</th><th>End</th><th>Status</th><th class="text-right">Action</th></tr></thead><tbody>
<?php foreach($rows as $a){ ?>
<tr><td><?php echo (int)$a['article_id']; ?></td><td><?php echo zn_e($a['title']); ?></td>
<td class="thumb"><?php if($a['image'])echo zen_image(DIR_WS_CATALOG_IMAGES.$a['image'],'',84,48); ?></td>
<td><?php echo zn_e($a['start_date']); ?></td><td><?php echo zn_e($a['end_date']?:'—'); ?></td><td><span class="zxmg-badge <?php echo $a['status']?'good':'muted'; ?>"><?php echo $a['status']?'Enabled':'Disabled'; ?></span><?php $znToday=date('Y-m-d'); if($a['status'] && $a['start_date'] && $a['start_date']>$znToday) echo ' <span class="zxmg-badge warn">Scheduled</span>'; elseif($a['status'] && $a['end_date'] && $a['end_date']<$znToday) echo ' <span class="zxmg-badge bad">Ended</span>'; elseif($a['status']) echo ' <span class="zxmg-badge">Live</span>'; ?></td>
<td class="actions">
<a class="btn btn-default" href="<?php echo zen_href_link(FILENAME_ZENX_NEWS,'action=edit&id='.(int)$a['article_id']); ?>">Edit</a>
<a class="btn btn-default" href="<?php echo zen_catalog_href_link('zenx_news','id='.(int)$a['article_id']); ?>" target="_blank">View</a>
<?php echo zen_draw_form('zn_toggle',FILENAME_ZENX_NEWS,'action=toggle&id='.(int)$a['article_id'],'post','style="display:inline"'); echo zen_draw_hidden_field('securityToken',$_SESSION['securityToken']); ?><button class="btn btn-default" type="submit"><?php echo $a['status']?'Disable':'Enable'; ?></button></form>
<?php echo zen_draw_form('zn_delete',FILENAME_ZENX_NEWS,'action=delete&id='.(int)$a['article_id'],'post','style="display:inline" onsubmit="return confirm(\'Delete this article?\')"'); echo zen_draw_hidden_field('securityToken',$_SESSION['securityToken']); ?><button class="btn btn-danger" type="submit">Delete</button></form>
</td></tr>
<?php } ?></tbody></table><?php } ?></div>
</div>
<script>
(function(){var dirty=false;
document.querySelectorAll('form[data-zxmg-dirty]').forEach(function(f){
  function mark(){dirty=true;var u=f.querySelector('.zxmg-unsaved');if(u)u.classList.add('on');}
  f.addEventListener('input',mark);f.addEventListener('change',mark);
  f.addEventListener('submit',function(){dirty=false;});
});
window.addEventListener('beforeunload',function(e){if(dirty){e.preventDefault();e.returnValue='';}});
})();
</script>
<?php require DIR_WS_INCLUDES . 'footer.php'; ?>
<?php require DIR_WS_INCLUDES . 'application_bottom.php'; ?>
</body>
</html>
