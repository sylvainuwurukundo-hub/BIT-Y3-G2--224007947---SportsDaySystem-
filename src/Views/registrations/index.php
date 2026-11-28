
<?php 
require __DIR__.'/../layout/header.php'; 
?>

<div class="page-head">
    <div>
        <span class="eyebrow">PARTICIPATION</span>
        <h1>Registrations</h1>
        <p class="muted">Register students and review race entries.</p>
    </div>
</div>

<?php if(current_user()['role']==='student'): ?>
<section class="panel">
    <h2>Apply for a race</h2>
    <p class="muted small">
        Your account username is used as your student name for this application.
    </p>

    <form method="post"
          action="<?=e(BASE_URL)?>/index.php?page=registration-save"
          class="form-grid">

        <input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">

        <label>Sports event
            <select name="event_id" required>
                <option value="">Choose event</option>
                <?php foreach($events as $event): ?>
                    <option value="<?=$event['event_id']?>">
                        <?=e($event['title'].' — '.$event['school_name'])?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Class
            <input name="class_name" required>
        </label>

        <label>Race category
            <select name="race_category" required>
                <option value="">Choose race</option>
                <?php foreach([
                    '100 Metres',
                    '200 Metres',
                    '400 Metres',
                    '800 Metres',
                    '1500 Metres',
                    'Relay',
                    'Long Jump',
                    'High Jump',
                    'Other'
                ] as $race): ?>
                    <option><?=e($race)?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <button class="btn primary">Submit registration</button>
    </form>
</section>
<?php endif; ?>

<section class="panel">
    <h2>
        <?=current_user()['role']==='admin'
            ? 'All registrations'
            : 'My race applications'?>
    </h2>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Class</th>
                    <th>Race</th>
                    <th>Event</th>
                    <th>Date</th>
                    <th>Status</th>

                    <?php if(current_user()['role']==='admin'): ?>
                        <th>Actions</th>
                    <?php endif; ?>
                </tr>
            </thead>

            <tbody>
                <?php foreach($registrations as $r): ?>
                    <tr>
                        <td><?=e($r['student_name'])?></td>
                        <td><?=e($r['class_name'])?></td>
                        <td><?=e($r['race_category'])?></td>
                        <td><?=e($r['event_title'])?></td>
                        <td><?=e($r['event_date'])?></td>

                        <td>
                            <span class="status <?=e($r['status'])?>">
                                <?=e(ucfirst($r['status']))?>
                            </span>
                        </td>

                        <?php if(current_user()['role']==='admin'): ?>
                            <td>
                                <form class="inline"
                                      method="post"
                                      action="<?=e(BASE_URL)?>/index.php?page=registration-status">

                                    <input type="hidden" name="_csrf"
                                           value="<?=e(csrf_token())?>">

                                    <input type="hidden" name="id"
                                           value="<?=$r['reg_id']?>">

                                    <select name="status">
                                        <option <?= $r['status']==='pending'?'selected':'' ?>>
                                            pending
                                        </option>
                                        <option <?= $r['status']==='approved'?'selected':'' ?>>
                                            approved
                                        </option>
                                        <option <?= $r['status']==='rejected'?'selected':'' ?>>
                                            rejected
                                        </option>
                                    </select>

                                    <button class="text-btn">Update</button>
                                </form>

                                <form class="inline"
                                      method="post"
                                      action="<?=e(BASE_URL)?>/index.php?page=registration-delete"
                                      onsubmit="return confirm('Delete registration?')">

                                    <input type="hidden" name="_csrf"
                                           value="<?=e(csrf_token())?>">

                                    <input type="hidden" name="id"
                                           value="<?=$r['reg_id']?>">

                                    <button class="text-btn danger">Delete</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>

                <?php if(!$registrations): ?>
                    <tr>
                        <td colspan="7">No registrations yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__.'/../layout/footer.php'; ?>
