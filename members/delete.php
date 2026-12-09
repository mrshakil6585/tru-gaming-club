<?php
require_once '../includes/auth.php';
require_admin();

// deleting only works through the POST form (not by visiting a link)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
check_csrf();

$member_id = (int) ($_POST['id'] ?? 0);

$stmt = $conn->prepare("SELECT user_id, real_name FROM members WHERE member_id = ?");
$stmt->bind_param('i', $member_id);
$stmt->execute();
$member = $stmt->get_result()->fetch_assoc();

if (!$member) {
    set_flash('warning', 'That member could not be found.');
} elseif ($member['user_id'] == $_SESSION['user_id']) {
    set_flash('danger', 'You cannot delete your own account while logged in.');
} else {
    // remove registrations, profile and login account together
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare("DELETE FROM registrations WHERE member_id = ?");
        $stmt->bind_param('i', $member_id);
        $stmt->execute();

        $stmt = $conn->prepare("DELETE FROM members WHERE member_id = ?");
        $stmt->bind_param('i', $member_id);
        $stmt->execute();

        $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
        $stmt->bind_param('i', $member['user_id']);
        $stmt->execute();

        $conn->commit();
        set_flash('success', 'Member "' . $member['real_name'] . '" was deleted.');
    } catch (mysqli_sql_exception $e) {
        $conn->rollback();
        set_flash('danger', 'Could not delete that member. Please try again.');
    }
}

header('Location: index.php');
exit;