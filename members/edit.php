<?php
require_once '../includes/auth.php';
require_once 'member_helpers.php';
require_admin();

$member_id = (int) ($_GET['id'] ?? 0);

// load the member together with their login account
$stmt = $conn->prepare(
    "SELECT m.*, u.username, u.role
     FROM members m JOIN users u ON u.user_id = m.user_id
     WHERE m.member_id = ?"
);
$stmt->bind_param('i', $member_id);
$stmt->execute();
$existing = $stmt->get_result()->fetch_assoc();

if (!$existing) {
    set_flash('warning', 'That member could not be found.');
    header('Location: index.php');
    exit;
}

$is_new = false;
$errors = [];
$m = $existing;
$m['password'] = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $m = member_input();
    $errors = validate_member($m, false);

    // stop an admin from locking themselves out
    if ($existing['user_id'] == $_SESSION['user_id'] && $m['role'] !== 'admin') {
        $errors[] = 'You cannot remove your own admin role.';
    }

    if (!$errors) {
        $conn->begin_transaction();
        try {
            if ($m['password'] !== '') {
                // only change the password if a new one was typed
                $hash = password_hash($m['password'], PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET username = ?, role = ?, password_hash = ? WHERE user_id = ?");
                $stmt->bind_param('sssi', $m['username'], $m['role'], $hash, $existing['user_id']);
            } else {
                $stmt = $conn->prepare("UPDATE users SET username = ?, role = ? WHERE user_id = ?");
                $stmt->bind_param('ssi', $m['username'], $m['role'], $existing['user_id']);
            }
            $stmt->execute();

            $stmt = $conn->prepare(
                "UPDATE members SET real_name = ?, gamertag = ?, email = ?, program = ?,
                                    favorite_game = ?, gaming_platform = ?, join_date = ?
                 WHERE member_id = ?"
            );
            $stmt->bind_param('sssssssi', $m['real_name'], $m['gamertag'], $m['email'], $m['program'],
                              $m['favorite_game'], $m['gaming_platform'], $m['join_date'], $member_id);
            $stmt->execute();

            $conn->commit();

            // keep the navbar correct if admin renamed their own account
            if ($existing['user_id'] == $_SESSION['user_id']) {
                $_SESSION['username'] = $m['username'];
            }

            set_flash('success', 'Member "' . $m['real_name'] . '" was updated.');
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $conn->rollback();
            $errors[] = duplicate_message($e);
        }
    }
}

$page_title = 'Edit Member';
include '../includes/header.php';
?>

<h1 class="h3 mb-3">Edit Member: <?= e($existing['real_name']) ?></h1>
<?php include '_form.php'; ?>

<?php include '../includes/footer.php'; ?>