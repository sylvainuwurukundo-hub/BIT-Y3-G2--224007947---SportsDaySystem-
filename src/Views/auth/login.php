<?php 
require __DIR__.'/../layout/header.php';
 ?>
<section class="auth-card">
<span class="eyebrow">WELCOME BACK</span>
<h1>Sign in to SportsDay</h1>
<p class="muted">Students and administrators use the same secure login.</p>
<form method="post">
<input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
<label>Username or email
<input name="login" required autocomplete="username">
</label>
<label>Password
<input type="password" name="password" required autocomplete="current-password">
</label>
<button class="btn primary full">Sign in</button>
</form>
<p class="muted small">Are you a student?
<a href="<?=e(BASE_URL)?>/index.php?page=register">Create a student account</a>.</p>
<p class="muted small">Administrator setup:
<a href="<?=e(BASE_URL)?>/index.php?page=setup">Create the initial administrator</a>
(available only once).</p>
</section>
<?php require __DIR__.'/../layout/footer.php'; ?>
