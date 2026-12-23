<?php
require_once __DIR__.'/../includes/admin.php';
$pdo=db(); if(!$pdo){http_response_code(503);exit('Database not configured.');}
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!verify_csrf()){admin_flash('Session check failed.','error');}
 else{$action=$_POST['action']??'';$id=(int)($_POST['id']??0);
  if($action==='delete'){$q=$pdo->prepare('DELETE FROM channels WHERE id=?');$q->execute([$id]);admin_flash('Channel deleted.');}
  elseif($action==='save'){$name=trim($_POST['name']??'');$cat=trim($_POST['category']??'');$desc=trim($_POST['description']??'');$logo=trim($_POST['logo_url']??'');$active=isset($_POST['is_active'])?1:0;
   if($name===''||$cat===''){admin_flash('Name and category are required.','error');}
   elseif($id){$q=$pdo->prepare('UPDATE channels SET name=?,category=?,description=?,logo_url=?,is_active=? WHERE id=?');$q->execute([$name,$cat,$desc,$logo,$active,$id]);admin_flash('Channel updated.');}
   else{$q=$pdo->prepare('INSERT INTO channels(name,category,description,logo_url,is_active) VALUES(?,?,?,?,?)');$q->execute([$name,$cat,$desc,$logo,$active]);admin_flash('Channel added.');}
  }
 }
 header('Location: channels.php');exit;
}
$edit=null;if(isset($_GET['edit'])){$q=$pdo->prepare('SELECT * FROM channels WHERE id=?');$q->execute([(int)$_GET['edit']]);$edit=$q->fetch()?:null;}
$channels=$pdo->query('SELECT id,name,category,description,logo_url,is_active FROM channels ORDER BY name')->fetchAll();$flash=admin_take_flash();$pageTitle='Manage channels | DSport';require __DIR__.'/../includes/header.php';
?>
<main class="page-main container"><a class="text-link" href="index.php">← Admin control centre</a><h1 class="page-title">Manage channels</h1><?php if($flash):?><div class="notice"><?=e($flash['message'])?></div><?php endif;?>
<div class="content-panel admin-form"><h3><?=$edit?'Edit channel':'Add a channel'?></h3><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?=e((string)($edit['id']??''))?>"><div class="form-field"><label>Channel name</label><input name="name" required value="<?=e($edit['name']??'')?>"></div><div class="form-field"><label>Category</label><input name="category" required value="<?=e($edit['category']??'')?>"></div><div class="form-field"><label>Description</label><input name="description" value="<?=e($edit['description']??'')?>"></div><div class="form-field"><label>Logo URL</label><input type="url" name="logo_url" value="<?=e($edit['logo_url']??'')?>"></div><label class="check-line"><input type="checkbox" name="is_active" <?=$edit&&$edit['is_active']?'checked':''?>> Active</label><button class="btn btn-primary">Save channel</button></form><p class="muted">Private licensed stream URLs are deliberately not stored through this form.</p></div>
<div class="content-panel table-wrap"><h3>Channel catalogue</h3><table class="admin-table"><thead><tr><th>Channel</th><th>Category</th><th>Status</th><th>Actions</th></tr></thead><tbody><?php foreach($channels as $c):?><tr><td><?=e($c['name'])?></td><td><?=e($c['category'])?></td><td><?=$c['is_active']?'Active':'Hidden'?></td><td><a class="text-link" href="?edit=<?=$c['id']?>">Edit</a> <form class="inline-form" method="post" onsubmit="return confirm('Delete channel?')"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$c['id']?>"><button class="link-danger">Delete</button></form></td></tr><?php endforeach;?><?php if(!$channels):?><tr><td colspan="4" class="muted">No channels yet.</td></tr><?php endif;?></tbody></table></div></main><?php require __DIR__.'/../includes/footer.php'; ?>