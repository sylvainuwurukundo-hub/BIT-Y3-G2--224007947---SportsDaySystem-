<?php 
require __DIR__.'/../layout/header.php';
 ?>
<section class="hero">
<div>
<span class="eyebrow"><?= $user['role']==='admin'?'ADMINISTRATION':'STUDENT AREA' ?></span>
<h1>Welcome, <?=e($user['username'])?>!</h1>
<p><?= $user['role']==='admin'?'Manage schools, organise events and review student race applications.
':'Discover school sports events and apply for the races you want to participate in.' ?></p>
</div>
<div class="hero-ball">🏅</div>
</section>
<div class="stats">
<article class="stat">
<span>Schools</span>
<strong><?=$stats['schools']?></strong>
</article>
<article class="stat">
<span>Events</span>
<strong><?=$stats['events']?></strong>
</article>
<article class="stat">
<span><?= $user['role']==='admin'?'All registrations':'My applications' ?></span>
<strong><?=$stats['registrations']?></strong>
</article><?php if($user['role']==='admin'): ?>
<article class="stat">
<span>Pending review</span>
<strong><?=$stats['pending']?></strong>
</article>
<?php endif; ?>
</div>
<section class="panel">
<h2>Quick actions</h2>
<div class="actions">
<?php if($user['role']==='admin'): ?>
<a class="btn primary" href="<?=e(BASE_URL)?>/index.php?page=schools">Manage schools</a>
<a class="btn secondary" href="<?=e(BASE_URL)?>/index.php?page=events">Manage events</a>
<a class="btn secondary" href="<?=e(BASE_URL)?>/index.php?page=registrations">Review registrations</a>
<?php else: ?><a class="btn primary" href="<?=e(BASE_URL)?>/index.php?page=events">Browse events</a>
<a class="btn secondary" href="<?=e(BASE_URL)?>/index.php?page=registrations">Apply for a race / My applications</a>
<a class="btn secondary" href="<?=e(BASE_URL)?>/index.php?page=schools">View schools</a>
<?php endif; ?>
</div>
</section>
<?php require __DIR__.'/../layout/footer.php'; ?>
