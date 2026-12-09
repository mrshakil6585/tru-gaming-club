<?php
// shared form for create.php and edit.php
// expects: $ev (field values), $is_new (bool), $errors (array)
?>
<?php if ($errors): ?>
    <div class="alert alert-danger">
        <strong>Please fix the following:</strong>
        <ul class="mb-0">
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" class="card shadow-sm">
    <div class="card-body">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="event_name">Event name</label>
                <input class="form-control" id="event_name" name="event_name" value="<?= e($ev['event_name']) ?>"
                       required maxlength="100" placeholder="e.g. Winter Valorant Cup">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="game_title">Game</label>
                <input class="form-control" id="game_title" name="game_title" value="<?= e($ev['game_title']) ?>"
                       required maxlength="30"  placeholder="e.g. Valorant">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="event_date">Date &amp; time</label>
                <input type="datetime-local" class="form-control" id="event_date" name="event_date"
                       value="<?= e($ev['event_date']) ?>" required>
            </div>
            <div class="col-md-5">
                <label class="form-label" for="location">Location</label>
                <input class="form-control" id="location" name="location" value="<?= e($ev['location']) ?>"
                       required maxlength="100" placeholder="e.g. Campus Activity Centre">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="max_players">Max players</label>
                <input type="number" class="form-control" id="max_players" name="max_players"
                       value="<?= e($ev['max_players']) ?>" required min="2" max="500">
            </div>
        </div>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-tru"><?= $is_new ? 'Create Event' : 'Save Changes' ?></button>
        <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>