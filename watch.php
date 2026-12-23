<?php
require_once __DIR__.'/includes/bootstrap.php';
require_login();
$pdo=db();if(!$pdo){http_response_code(503);exit('Database not configured.');}
if(!has_active_subscription((int)current_user()['id'])){header('Location: subscription.php?required=1');exit;}
$q=$pdo->prepare('SELECT id,name,category,description FROM channels WHERE id=? AND is_active=1 LIMIT 1');$q->execute([(int)($_GET['channel']??0)]);$channel=$q->fetch();
if(!$channel){http_response_code(404);exit('Channel not found.');}
$pageTitle=$channel['name'].' | DSport';require __DIR__.'/includes/header.php';
?>
<main class="page-main container"><span class="eyebrow">SUBSCRIBER CHANNEL</span><h1 class="page-title"><?=e($channel['name'])?></h1><div class="content-panel"><div class="player-placeholder"><i class="fa-solid fa-circle-play"></i><h2>Stream player setup pending</h2><p class="muted">Your account has passed the subscription check. DSport still needs to connect its licensed streaming provider before video can play.</p></div></div><p class="muted"><?=e($channel['category'])?> · <?=e($channel['description']??'')?></p></main>
<?php require __DIR__.'/includes/footer.php'; ?>