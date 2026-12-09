<?php
// shared form for create.php and edit.php
// expects: $m (field values), $is_new (bool), $errors (array)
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

<form method="post" class="card shadow-soft">
    <div class="card-body">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

        <h2 class="h5 mb-3">Account</h2>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label" for="username">Username</label>
                <input class="form-control" id="username" name="username" value="<?= e($m['username']) ?>"
                       required pattern="[A-Za-z0-9_]{3,30}" placeholder="e.g. jsmith">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="password">
                    Password <?= $is_new ? '' : '<span class="text-muted small">(leave blank to keep current)</span>' ?>
                </label>
                <input type="password" class="form-control" id="password" name="password"
                       minlength="8" <?= $is_new ? 'required' : '' ?> placeholder="At least 8 characters">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="role">Role</label>
                <select class="form-select" id="role" name="role">
                    <option value="member" <?= $m['role'] === 'member' ? 'selected' : '' ?>>Member</option>
                    <option value="admin"  <?= $m['role'] === 'admin'  ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>
        </div>

        <h2 class="h5 mb-3">Member Profile</h2>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="real_name">Real name</label>
                <input class="form-control" id="real_name" name="real_name" value="<?= e($m['real_name']) ?>"
                       required maxlength="100" placeholder="e.g. Jane Smith">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="gamertag">Gamertag</label>
                <input class="form-control" id="gamertag" name="gamertag" value="<?= e($m['gamertag']) ?>"
                       required maxlength="50" placeholder="e.g. ShadowSniper99">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= e($m['email']) ?>"
                       required maxlength="120" placeholder="e.g. jsmith@mytru.ca">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="program">Program</label>
                <input class="form-control" id="program" name="program" value="<?= e($m['program']) ?>"
                       required maxlength="100" placeholder="e.g. Computing Science">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="favorite_game">Favourite game</label>
                <input class="form-control" id="favorite_game" name="favorite_game" value="<?= e($m['favorite_game']) ?>"
                       required maxlength="30" placeholder="e.g. Valorant">
            </div>
            <div class="col-md-4">
                <label class="form-label" for="gaming_platform">Gaming platform</label>
                <select class="form-select" id="gaming_platform" name="gaming_platform">
                    <?php foreach (PLATFORMS as $p): ?>
                        <option value="<?= e($p) ?>" <?= $m['gaming_platform'] === $p ? 'selected' : '' ?>><?= e($p) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label" for="join_date">Join date</label>
                <input type="date" class="form-control" id="join_date" name="join_date" value="<?= e($m['join_date']) ?>" required>
            </div>
        </div>
    </div>
    <div class="card-footer d-flex gap-2">
        <button type="submit" class="btn btn-tru"><?= $is_new ? 'Add Member' : 'Save Changes' ?></button>
        <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>