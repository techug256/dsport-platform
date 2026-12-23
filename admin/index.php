<?php
require_once __DIR__.'/../includes/admin.php';
$pageTitle='Admin control centre | DSport';
$pdo=db();
$counts=['users'=>0,'channels'=>0,'matches'=>0,'subscriptions'=>0];
if($pdo){foreach(array_keys($counts) as $table){try{$counts[$table]=(int)$pdo->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();}catch(Throwable $e){}}}
require __DIR__.'/../includes/header.php';
?>
<main class="page-main container">
 <span class="eyebrow">DSPORT MANAGEMENT</span><h1 class="page-title">Admin control centre</h1>
 <?php if(!$pdo):?><div class="notice">Database is not connected. Configure config/database.local.php and import database/dsport.sql.</div><?php endif;?>
 <div class="admin-stats"><?php foreach($counts as $label=>$count):?><div class="admin-stat"><span><?=e(ucfirst($label))?></span><strong><?=number_format($count)?></strong></div><?php endforeach;?></div>
 <div class="admin-links">
 <a class="simple-card" href="channels.php"><i class="fa-solid fa-tower-broadcast"></i><h3>Manage channels</h3><p>Add, edit, activate or remove channel listings.</p></a>
 <a class="simple-card" href="matches.php"><i class="fa-solid fa-calendar-days"></i><h3>Manage matches</h3><p>Create and update fixtures, scores and match status.</p></a>
 <a class="simple-card" href="users.php"><i class="fa-solid fa-users"></i><h3>Manage members</h3><p>Review accounts and change member/admin roles.</p></a>
 <a class="simple-card" href="../subscription.php"><i class="fa-solid fa-credit-card"></i><h3>Plans & subscriptions</h3><p>View membership plans. Payment processing is not enabled yet.</p></a>
 </div>
</main>
<?php require __DIR__.'/../includes/footer.php'; ?>