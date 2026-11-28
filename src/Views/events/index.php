<?php 
require __DIR__.'/../layout/header.php';
 ?>
<div class="page-head">
<div>
<span class="eyebrow">COMPETITIONS</span>
<h1>Sports events</h1>
<p class="muted">Discover and organise upcoming school events.</p>
</div>
</div>
<form class="search" method="get">
<input type="hidden" name="page" value="events">
<input id="event-search" name="q" value="<?=e($_GET['q']??'')?>" placeholder="Search events or schools...">
<button class="btn secondary">Search</button>
</form>
<?php if(current_user()['role']==='admin'): ?>
<section class="panel">
<h2>Create / edit event</h2>
<form method="post" action="<?=e(BASE_URL)?>/index.php?page=event-save" class="form-grid">
<input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
<input type="hidden" name="id" id="event-id">
<label>Event title
<input name="title" id="event-title" required>
</label>
<label>School
<select name="school_id" id="event-school" required>
<option value="">Choose school</option>
<?php foreach($schools as $s): ?>
<option value="<?=$s['school_id']?>">
<?=e($s['name'])?>
</option>
<?php endforeach; ?>
</select>
</label>
<label>Date
<input type="date" name="event_date" id="event-date" required>
</label>
<label>Venue
<input name="venue" id="event-venue" required>
</label>
<button class="btn primary">Save event</button>
</form>
</section>
<?php endif; ?>
<section class="panel"><div class="table-wrap">
<table>
<thead>
<tr>
<th>Event</th>
<th>School</th>
<th>Date</th>
<th>Venue</th>
<th>Registrations</th>
<?php if(current_user()['role']==='admin'): ?>
<th>Actions</th>
<?php endif; ?>
</tr>
</thead>
<tbody>
<?php foreach($events as $event): ?>
<tr>
<td><?=e($event['title'])?></td>
<td><?=e($event['school_name'])?></td>
<td><?=e($event['event_date'])?></td>
<td><?=e($event['venue'])?></td>
<td><?=$event['registration_count']?></td>
<?php if(current_user()['role']==='admin'): ?>
<td>
<button type="button" class="text-btn" 
onclick='editEvent(<?=json_encode($event,JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)?>)'>Edit</button>
<form class="inline" method="post" action="<?=e(BASE_URL)?>/index.php?page=event-delete" 
onsubmit="return confirm('Delete this event?')">
<input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
<input type="hidden" name="id" value="<?=$event['event_id']?>">
<button class="text-btn danger">Delete</button>
</form>
</td>
<?php endif; ?>
</tr>
<?php endforeach; ?><?php if(!$events): ?>
<tr><td colspan="6">No events found.</td>
</tr>
<?php endif; ?>
</tbody>
</table>
</div>
<p class="small muted"></p>
</section>
<?php require __DIR__.'/../layout/footer.php'; ?>