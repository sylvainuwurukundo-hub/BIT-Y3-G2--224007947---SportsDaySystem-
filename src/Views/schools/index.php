<?php 
require __DIR__.'/../layout/header.php'; 
?>
<div class="page-head">
<div>
<span class="eyebrow">DIRECTORY</span>
<h1>Schools</h1>
<p class="muted">Manage participating schools.</p>
</div>
</div>
<form class="search" method="get">
<input type="hidden" name="page" value="schools">
<input name="q" value="<?=e($_GET['q']??'')?>" placeholder="Search schools...">
<button class="btn secondary">Search</button>
</form>
<?php if(current_user()['role']==='admin'): ?>
<section class="panel">
<h2>Add / edit school</h2>
<form method="post" action="<?=e(BASE_URL)?>/index.php?page=school-save" class="form-grid">
<input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
<input type="hidden" name="id" id="school-id">
<label>School name
<input name="name" id="school-name" required>
</label>
<label>Location
<input name="location" id="school-location" required>
</label>
<label>Contact email
<input type="email" name="contact_email" id="school-email" required>
</label>
<button class="btn primary">Save school</button>
</form>
</section>
<?php endif; ?>
<section class="panel">
<div class="table-wrap">
<table>
<thead>
<tr>
<th>School</th>
<th>Location</th>
<th>Email</th>
<?php if(current_user()['role']==='admin'): ?>
<th>Actions</th>
<?php endif; ?></tr>
</thead>
<tbody><?php foreach($schools as $s): ?>
<tr>
<td><?=e($s['name'])?></td>
<td><?=e($s['location'])?></td>
<td><?=e($s['contact_email'])?></td>
<?php if(current_user()['role']==='admin'): ?>
<td>
<button type="button" class="text-btn" 
onclick='editSchool(<?=json_encode($s,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)?>)'>Edit</button>
<form class="inline" method="post" action="<?=e(BASE_URL)?>/index.php?page=school-delete" 
onsubmit="return confirm('Delete this school?')">
<input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
<input type="hidden" name="id" value="<?=$s['school_id']?>">
<button class="text-btn danger">Delete</button>
</form>
</td>
<?php endif; ?>
</tr>
<?php endforeach; ?><?php if(!$schools): ?>
<tr>
<td colspan="4">No schools found.</td>
</tr><?php endif; ?>
</tbody>
</table>
</div>
</section>
<?php require __DIR__.'/../layout/footer.php'; ?>