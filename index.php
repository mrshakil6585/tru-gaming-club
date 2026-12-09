<?php
require_once 'includes/auth.php';

// already logged in? skip the login form
if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter your username and password.';
    } else {
        // prepared statement - the username is never put directly into the SQL
        $stmt = $conn->prepare(
            "SELECT u.user_id, u.username, u.password_hash, u.role, m.member_id
             FROM users u
             LEFT JOIN members m ON m.user_id = u.user_id
             WHERE u.username = ?"
        );
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password_hash'])) {
            // new session id after login to prevent session fixation
            session_regenerate_id(true);

            $_SESSION['user_id']   = $user['user_id'];
            $_SESSION['username']  = $user['username'];
            $_SESSION['role']      = $user['role'];
            $_SESSION['member_id'] = $user['member_id'];

            header('Location: dashboard.php');
            exit;
        }

        // same message for wrong username or wrong password
        $error = 'Invalid username or password.';
    }
}

$page_title = 'Login';
include 'includes/header.php';
?>

<div class="card auth-card shadow-soft mx-auto my-lg-4">
    <div class="row g-0">
        <!-- left side: club info (hidden on small screens) -->
        <div class="col-lg-6 auth-brand d-none d-lg-flex flex-column justify-content-center p-5">
            <i class="bi bi-controller display-4 mb-3"></i>
            <h1 class="h2 fw-bold">Welcome to the TRU Gaming Club</h1>
            <p class="opacity-75 mb-4">Tournaments, game nights and a community of players right here on campus.</p>
            <ul class="list-unstyled mb-0">
                <li><i class="bi bi-trophy-fill me-2"></i>Sign up for tournaments in one click</li>
                <li><i class="bi bi-people-fill me-2"></i>See who else is playing</li>
                <li><i class="bi bi-calendar-check-fill me-2"></i>Keep track of your upcoming events</li>
            </ul>
        </div>

        <!-- right side: login form -->
        <div class="col-lg-6 bg-white p-4 p-md-5">
            <h2 class="h3 fw-bold mb-1">Log in</h2>
            <p class="text-muted mb-4">Members and admins use the same login.</p>

            <?php if ($error): ?>
                <div class="alert alert-danger py-2"><i class="bi bi-exclamation-circle me-1"></i><?= e($error) ?></div>
            <?php endif; ?>

            <form method="post" novalidate>
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" id="username" name="username"
                               value="<?= e($username) ?>" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-tru w-100 py-2">Log In</button>
            </form>

            <p class="text-center mt-4 mb-0">
                New to the club? <a href="signup.php" class="fw-semibold">Create an account</a>
            </p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>