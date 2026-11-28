<?php 
require __DIR__.'/../layout/header.php';
 ?>
<section class="auth-card">
<span class="eyebrow">INITIAL ADMIN SETUP</span>
<h1>Create administrator</h1>
<p class="muted">This one-time setup is available only until the first administrator account exists.
Student registration cannot create admin accounts.</p>
<form method="post">
<input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
<label>Username
<input name="username" required maxlength="100">
</label>
<label>Email
<input type="email" name="email" required>
</label>
<label>Password (at least 8 characters)
<input type="password" name="password" minlength="8" required>
</label>
<button class="btn primary full">Create administrator</button>
</form>
</section>
<?php require __DIR__.'/../layout/footer.php'; ?>
