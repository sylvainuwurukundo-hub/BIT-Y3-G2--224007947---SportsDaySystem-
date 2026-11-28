<?php 
require __DIR__.'/../layout/header.php'; 
?>
<section class="auth-card">
<span class="eyebrow">STUDENT ACCOUNT</span>
<h1>Create your account</h1>
<p class="muted">Register as a student to apply for school sports events.</p>
<form method="post">
<input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
<label>Username
<input name="username" maxlength="100" required autocomplete="username">
</label>
<label>Email
<input type="email" name="email" maxlength="150" required autocomplete="email">
</label>
<label>Password (at least 8 characters)
<input type="password" name="password" minlength="8" required autocomplete="new-password">
</label>
<label>Confirm password
<input type="password" name="confirm_password" minlength="8" required autocomplete="new-password">
</label>
<button class="btn primary full">Create student account</button>
</form>
<p class="muted small">Already registered? <a href="<?=e(BASE_URL)?>/index.php?page=login">Sign in</a>.</p>
</section>
<?php require __DIR__.'/../layout/footer.php'; ?>
