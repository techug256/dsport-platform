<?php
require_once __DIR__.'/includes/bootstrap.php';
$pageTitle='Membership | DSport';
$plans=[];
$pdo=db();
if($pdo){try{$plans=$pdo->query('SELECT id,name,description,price,currency,duration_days FROM subscription_plans WHERE is_active=1 ORDER BY duration_days')->fetchAll();}catch(Throwable $e){}}
require __DIR__.'/includes/header.php';
?>
<main class="page-main container"><span class="eyebrow">DSPORT MEMBERSHIP</span><h1 class="page-title">Choose how you watch</h1>
<p class="muted">Membership plans configured by DSport will appear here. Payments are not enabled yet, so this page does not collect money or activate subscriptions.</p>
<?php if($plans):?><div class="simple-grid"><?php foreach($plans as $p):?><article class="simple-card"><i class="fa-solid fa-tv"></i><h3><?=e($p['name'])?></h3><p><?=e($p['description']??'DSport membership access.')?></p><strong class="plan-price"><?=e($p['currency'])?> <?=number_format((float)$p['price'])?></strong><p class="muted"><?=number_format((int)$p['duration_days'])?> days</p><?php if(is_logged_in()):?><span class="pill">PAYMENT SETUP PENDING</span><?php else:?><a class="text-link" href="register.php">Create an account</a><?php endif;?></article><?php endforeach;?></div>
<?php else:?><div class="content-panel"><h3>Plans are being prepared</h3><p class="muted">The administrator will publish subscription options here after configuring the plan prices and payment provider.</p><a class="btn btn-primary" href="register.php">Create an account</a></div><?php endif;?>
</main><?php require __DIR__.'/includes/footer.php'; ?>