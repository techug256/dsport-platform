<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'DSport | Live sports, your way';
$featured = [
 ['tag'=>'LIVE NOW','league'=>'PREMIER LEAGUE','match'=>'Manchester City vs Arsenal','time'=>'LIVE','score'=>'2 - 1','image'=>'https://images.unsplash.com/photo-1522778119026-d647f0596c20?auto=format&fit=crop&w=1400&q=85'],
 ['tag'=>'UPCOMING','league'=>'UEFA CHAMPIONS LEAGUE','match'=>'Real Madrid vs Bayern Munich','time'=>'20:00','score'=>'TODAY','image'=>'https://images.unsplash.com/photo-1518091043644-c1d4457512c6?auto=format&fit=crop&w=1400&q=85']
];
$channels = [
 ['name'=>'DSport Football','category'=>'FOOTBALL','description'=>'Top-flight football and analysis','image'=>'https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=700&q=80'],
 ['name'=>'DSport Arena','category'=>'MULTI-SPORT','description'=>'The biggest moments across sport','image'=>'https://images.unsplash.com/photo-1461896836934- n?auto=format&fit=crop&w=700&q=80'],
 ['name'=>'DSport Action','category'=>'ACTION','description'=>'Fast, intense, non-stop action','image'=>'https://images.unsplash.com/photo-1517649763962-0c623066013b?auto=format&fit=crop&w=700&q=80']
];
require __DIR__ . '/includes/header.php';
?>
<main>
<section class="hero">
 <div class="hero-shade"></div><div class="container hero-content">
  <span class="eyebrow"><i class="fa-solid fa-circle-play"></i> YOUR HOME FOR LIVE SPORT</span>
  <h1>Every game.<br><span>Every moment.</span></h1>
  <p>Live sports, big match moments and the stories behind the game. All in one place.</p>
  <div class="hero-actions"><a class="btn btn-primary" href="live-tv.php"><i class="fa-solid fa-play"></i> Explore channels</a><a class="btn btn-glass" href="matches.php">View fixtures <i class="fa-solid fa-arrow-right"></i></a></div>
  <div class="hero-note"><span class="live-dot"></span> YOUR SPORTS. YOUR SCREEN. YOUR DSport.</div>
 </div>
 <div class="hero-bottom container"><span>FOOTBALL</span><span>BASKETBALL</span><span>TENNIS</span><span>RUGBY</span><span>MORE SPORTS</span></div>
</section>
<section class="section container">
 <div class="section-heading"><div><span class="eyebrow">DON'T MISS A MOMENT</span><h2>Featured matches</h2></div><a class="text-link" href="matches.php">All matches <i class="fa-solid fa-arrow-right"></i></a></div>
 <div class="match-grid">
 <?php foreach($featured as $m): ?><article class="match-card" style="background-image:linear-gradient(90deg,rgba(5,10,22,.96),rgba(5,10,22,.35)),url('<?= e($m['image']) ?>')"><div class="match-top"><span class="pill"><?= e($m['league']) ?></span><span class="<?= $m['tag']==='LIVE NOW'?'live-label':'upcoming-label' ?>"><?= e($m['tag']) ?></span></div><div class="match-info"><h3><?= e($m['match']) ?></h3><div class="match-score"><?= e($m['score']) ?></div><span class="muted"><?= e($m['time']) ?></span></div></article><?php endforeach; ?>
 </div>
</section>
<section class="section section-dark"><div class="container">
 <div class="section-heading"><div><span class="eyebrow">TUNE IN</span><h2>Explore live channels</h2><p class="muted">Find your sport and settle in.</p></div><a class="text-link" href="live-tv.php">Browse all channels <i class="fa-solid fa-arrow-right"></i></a></div>
 <div class="channel-grid"><?php foreach($channels as $c): ?><a class="channel-card" href="live-tv.php"><img src="<?= e($c['image']) ?>" alt="" loading="lazy"><div class="channel-overlay"><span class="eyebrow"><?= e($c['category']) ?></span><h3><?= e($c['name']) ?></h3><p><?= e($c['description']) ?></p><span class="channel-play"><i class="fa-solid fa-play"></i></span></div></a><?php endforeach; ?></div>
</div></section>
<section class="section container promo"><div><span class="eyebrow">ONE MEMBERSHIP. MORE SPORT.</span><h2>Make every match<br>your moment.</h2><p>Choose a DSport plan to unlock your sports experience. Plans and availability will be configured by the administrator.</p><a class="btn btn-primary" href="subscription.php">Explore membership <i class="fa-solid fa-arrow-right"></i></a></div><div class="promo-art"><i class="fa-solid fa-trophy"></i><span>DS</span></div></section>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
