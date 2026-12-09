<?php
require_once 'includes/auth.php';
require_once 'members/member_helpers.php';   // reuse PLATFORMS + validation

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$m = [
    'username' => '', 'password' => '', 'role' => 'member',
    'real_name' => '', 'gamertag' => '', 'email' => '', 'program' => '',
    'favorite_game' => '', 'gaming_platform' => 'PC', 'join_date' => date('Y-m-d'),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $m = member_input();

    // people signing up are always members - only an admin can create another admin
    $m['role'] = 'member';
    $m['join_date'] = date('Y-m-d');

    $errors = validate_member($m, true);
    if (($_POST['confirm_password'] ?? '') !== $m['password']) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        $conn->begin_transaction();
        try {
            $hash = password_hash($m['password'], PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, 'member')");
            $stmt->bind_param('ss', $m['username'], $hash);
            $stmt->execute();
            $user_id = $conn->insert_id;

            $stmt = $conn->prepare(
                "INSERT INTO members (user_id, real_name, gamertag, email, program,
                                      favorite_game, gaming_platform, join_date)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param('isssssss', $user_id, $m['real_name'], $m['gamertag'], $m['email'],
                              $m['program'], $m['favorite_game'], $m['gaming_platform'], $m['join_date']);
            $stmt->execute();
            $member_id = $conn->insert_id;

            $conn->commit();

            // log the new member straight in
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user_id;
            $_SESSION['username']  = $m['username'];
            $_SESSION['role']      = 'member';
            $_SESSION['member_id'] = $member_id;

            set_flash('success', 'Welcome to the club, ' . $m['gamertag'] . '! Your account is ready.');
            header('Location: dashboard.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $conn->rollback();
            $errors[] = duplicate_message($e);
        }
    }
}

$page_title = 'Join the Club';
include 'includes/header.php';
?>

<div class="card auth-card shadow-soft mx-auto my-lg-3">
    <div class="auth-brand p-4 px-md-5">
        <h1 class="h3 fw-bold mb-1"><i class="bi bi-person-plus me-2"></i>Join the TRU Gaming Club</h1>
        <p class="mb-0 opacity-75">Create your member account to start signing up for events.</p>
    </div>

    <div class="bg-white p-4 p-md-5">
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

            <h2 class="h5 mb-3">Account</h2>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label" for="username">Username</label>
                    <input class="form-control" id="username" name="username" value="<?= e($m['username']) ?>"
                           required pattern="[A-Za-z0-9_]{3,30}" title="3-30 letters, numbers or underscores">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required minlength="8">
                    <div class="form-text">At least 8 characters.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="confirm_password">Confirm password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required minlength="8">
                </div>
            </div>

            <h2 class="h5 mb-3">About You</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="real_name">Full name</label>
                    <input class="form-control" id="real_name" name="real_name" value="<?= e($m['real_name']) ?>" required maxlength="100">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="gamertag">Gamertag</label>
                    <input class="form-control" id="gamertag" name="gamertag" value="<?= e($m['gamertag']) ?>" required maxlength="50" placeholder="e.g. ShadowSniper99">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= e($m['email']) ?>"
                           required maxlength="120" placeholder="you@mytru.ca">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="program">Program</label>
                    <input class="form-control" id="program" name="program" value="<?= e($m['program']) ?>"
                           required maxlength="100" placeholder="e.g. Computing Science">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="favorite_game">Favourite game</label>
                    <input class="form-control" id="favorite_game" name="favorite_game" value="<?= e($m['favorite_game']) ?>"
                           required maxlength="30">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="gaming_platform">Main platform</label>
                    <select class="form-select" id="gaming_platform" name="gaming_platform">
                        <?php foreach (PLATFORMS as $p): ?>
                            <option value="<?= e($p) ?>" <?= $m['gaming_platform'] === $p ? 'selected' : '' ?>><?= e($p) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-tru w-100 py-2 mt-4">Create Account</button>
            <p class="text-center mt-3 mb-0">Already a member? <a href="index.php" class="fw-semibold">Log in</a></p>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>