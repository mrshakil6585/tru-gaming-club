<?php
require_once 'includes/auth.php';
require_once 'members/member_helpers.php';
require_login();

$member_id = (int) ($_SESSION['member_id'] ?? 0);
if (!$member_id) {
    set_flash('warning', 'Your account does not have a member profile to edit.');
    header('Location: profile.php');
    exit;
}

// always the logged-in user's own profile - never an id from the URL
$stmt = $conn->prepare(
    "SELECT m.*, u.username, u.role, u.password_hash
     FROM members m JOIN users u ON u.user_id = m.user_id
     WHERE m.member_id = ?"
);
$stmt->bind_param('i', $member_id);
$stmt->execute();
$existing = $stmt->get_result()->fetch_assoc();

$errors = [];
$m = $existing;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    // members may change their profile details, but not their username, role or join date
    $m = array_merge($existing, [
        'real_name'       => trim($_POST['real_name'] ?? ''),
        'gamertag'        => trim($_POST['gamertag'] ?? ''),
        'email'           => trim($_POST['email'] ?? ''),
        'program'         => trim($_POST['program'] ?? ''),
        'favorite_game'   => trim($_POST['favorite_game'] ?? ''),
        'gaming_platform' => $_POST['gaming_platform'] ?? '',
        'password'        => '',
    ]);
    $errors = validate_member($m, false);

    // optional password change - must know the current password first
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $change_password = ($new !== '');

    if ($change_password) {
        if (!password_verify($current, $existing['password_hash'])) {
            $errors[] = 'Your current password is incorrect.';
        }
        if (strlen($new) < 8) {
            $errors[] = 'New password must be at least 8 characters.';
        }
        if ($new !== $confirm) {
            $errors[] = 'New passwords do not match.';
        }
    }

    if (!$errors) {
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare(
                "UPDATE members SET real_name = ?, gamertag = ?, email = ?, program = ?,
                                    favorite_game = ?, gaming_platform = ?
                 WHERE member_id = ?"
            );
            $stmt->bind_param('ssssssi', $m['real_name'], $m['gamertag'], $m['email'], $m['program'],
                              $m['favorite_game'], $m['gaming_platform'], $member_id);
            $stmt->execute();

            if ($change_password) {
                $hash = password_hash($new, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE user_id = ?");
                $stmt->bind_param('si', $hash, $existing['user_id']);
                $stmt->execute();
            }

            $conn->commit();
            set_flash('success', $change_password ? 'Profile and password updated.' : 'Profile updated.');
            header('Location: profile.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $conn->rollback();
            $errors[] = duplicate_message($e);
        }
    }
}

$page_title = 'Edit Profile';
include 'includes/header.php';
?>

<h1 class="h3 mb-3"><i class="bi bi-pencil-square me-2"></i>Edit My Profile</h1>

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

<form method="post">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-soft">
                <div class="card-header bg-white fw-semibold">Profile Details</div>
                <div class="card-body row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="real_name">Full name</label>
                        <input class="form-control" id="real_name" name="real_name" value="<?= e($m['real_name']) ?>" required maxlength="100">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="gamertag">Gamertag</label>
                        <input class="form-control" id="gamertag" name="gamertag" value="<?= e($m['gamertag']) ?>" required maxlength="50">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= e($m['email']) ?>" required maxlength="120">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="program">Program</label>
                        <input class="form-control" id="program" name="program" value="<?= e($m['program']) ?>" required maxlength="100">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="favorite_game">Favourite game</label>
                        <input class="form-control" id="favorite_game" name="favorite_game" value="<?= e($m['favorite_game']) ?>" required maxlength="30">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="gaming_platform">Main platform</label>
                        <select class="form-select" id="gaming_platform" name="gaming_platform">
                            <?php foreach (PLATFORMS as $p): ?>
                                <option value="<?= e($p) ?>" <?= $m['gaming_platform'] === $p ? 'selected' : '' ?>><?= e($p) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 text-muted small">
                        Username (<strong><?= e($existing['username']) ?></strong>) and role can only be changed by an admin.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-soft">
                <div class="card-header bg-white fw-semibold">Change Password <span class="text-muted small fw-normal">(optional)</span></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" for="current_password">Current password</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" autocomplete="current-password">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="new_password">New password</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" minlength="8" autocomplete="new-password">
                    </div>
                    <div>
                        <label class="form-label" for="confirm_password">Confirm new password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" minlength="8" autocomplete="new-password">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-tru px-4">Save Changes</button>
        <a href="profile.php" class="btn btn-outline-secondary">Cancel</a>
    </div>
</form>

<?php include 'includes/footer.php'; ?>