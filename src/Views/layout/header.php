<?php 
$user=current_user(); 
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=e(APP_NAME)?></title>
<link rel="stylesheet" href="<?=e(BASE_URL)?>/assets/css/style.css">
</head>
<body>
<header class="topbar">
<a class="brand" href="<?=e(BASE_URL)?>/index.php">
<span class="brand-mark">★</span> SPORTSDAY</a><nav>
<?php if($user): ?>
<a href="<?=e(BASE_URL)?>/index.php?page=dashboard">Dashboard</a>
<a href="<?=e(BASE_URL)?>/index.php?page=events">Events</a>
<a href="<?=e(BASE_URL)?>/index.php?page=registrations">
<?= $user['role']==='admin'?'Registrations':'My applications' ?></a>
<a href="<?=e(BASE_URL)?>/index.php?page=schools">Schools</a>
<span class="user-pill"><?=e($user['username'])?> · <?=e(ucfirst($user['role']))?></span>
<form class="inline" method="post" action="<?=e(BASE_URL)?>/index.php?page=logout">
<input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
<button class="nav-button">Log out</button>
</form>
<?php else: ?>
<a href="<?=e(BASE_URL)?>/index.php?page=login">Login</a>
<a href="<?=e(BASE_URL)?>/index.php?page=register">Student sign up</a>
<?php endif; ?>
</nav>
</header>
<main class="wrap">
<?php if($m=flash('success')): ?><div class="notice success"><?=e($m)?></div><?php endif; ?>
<?php if($m=flash('error')): ?><div class="notice error"><?=e($m)?></div><?php endif; ?>
