<?php
require_once __DIR__.'/includes/bootstrap.php';
$pageTitle='Discover';
$q=trim($_GET['q']??'');
$sql='SELECT * FROM songs WHERE is_published=1';
$params=[];
if($q!==''){ $sql.=' AND (title LIKE ? OR artist LIKE ? OR album LIKE ?)'; $like='%'.$q.'%'; $params=[$like,$like,$like]; }
$sql.=' ORDER BY created_at DESC LIMIT 100';
$stmt=db()->prepare($sql); $stmt->execute($params); $songs=$stmt->fetchAll();
require __DIR__.'/includes/header.php';
?>
<section class="hero">
 <div class="hero-copy"><span class="eyebrow">YOUR SOUND. YOUR NEPAL.</span><h1>Every beat has<br><em>a home.</em></h1><p>Discover Nepali songs, build your playlists and take your favourite music wherever you go.</p>
 <div class="hero-actions"><a class="btn btn-primary" href="#songs">Explore music</a><a class="btn btn-ghost" href="<?= BASE_URL ?>/premium.php">Go Premium · Rs. 300/mo</a></div></div>
 <div class="hero-art"><div class="vinyl"><div class="vinyl-center">♫</div></div><div class="floating-note">♪</div><div class="art-caption">NEPALI MUSIC, ALWAYS</div></div>
</section>
<?php if(logged_in()): $u=user(); ?>
<div class="notice"><?= premium_active($u)?'Premium is active — enjoy ad-free listening and downloads.':(trial_active($u)?'Your 7-day free trial is active. Enjoy online listening!':'Your trial has ended. Upgrade to Premium to continue listening.') ?></div>
<?php endif; ?>
<section id="songs" class="section-head"><div><span class="eyebrow">FIND YOUR RHYTHM</span><h2><?= $q!==''?'Search results':'Recently added' ?></h2></div>
<form class="search" method="get"><input name="q" value="<?= e($q) ?>" placeholder="Search songs or artists…"><button aria-label="Search">⌕</button></form></section>
<?php if($songs): ?><div class="song-grid"><?php foreach($songs as $s): ?>
<article class="song-card">
 <div class="cover" style="--cover:<?= (int)$s['id']%5 ?>"><span>♫</span><small><?= e(strtoupper($s['genre']?:'NEPALI')) ?></small></div>
 <div class="song-meta"><strong><?= e($s['title']) ?></strong><span><?= e($s['artist']) ?></span></div>
 <button class="play-btn" data-song="<?= (int)$s['id'] ?>" data-title="<?= e($s['title']) ?>" data-artist="<?= e($s['artist']) ?>">▶</button>
</article><?php endforeach; ?></div><?php else: ?><div class="empty"><div>♫</div><h3>No songs found yet</h3><p>Try another search, or sign in as an admin to add licensed music.</p></div><?php endif; ?>
<?php if(!logged_in()): ?><section class="promo"><div><span class="eyebrow">START LISTENING</span><h2>Your 7-day trial starts with you.</h2><p>Create an account and explore the library. Trial listening is online only.</p></div><a class="btn btn-primary" href="<?= BASE_URL ?>/register.php">Create free account</a></section><?php endif; ?>
<div class="player" id="player"><div class="player-track"><div class="mini-cover">♫</div><div><strong id="now-title">Choose a song</strong><small id="now-artist">Your music starts here</small></div></div><div class="player-controls"><button id="prev">|◀</button><button id="toggle-play" class="main-play">▶</button><button id="next">▶|</button></div><div class="player-progress"><span id="current-time">0:00</span><input type="range" id="seek" min="0" max="100" value="0"><span id="duration">0:00</span></div><audio id="audio"></audio></div>
<?php require __DIR__.'/includes/footer.php'; ?>
