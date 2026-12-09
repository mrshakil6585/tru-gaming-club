<?php
require_once '../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
check_csrf();

$event_id  = (int) ($_POST['event_id'] ?? 0);
$member_id = (int) ($_SESSION['member_id'] ?? 0);

// members can only remove their own registration
$stmt = $conn->prepare("DELETE FROM registrations WHERE member_id = ? AND event_id = ?");
$stmt->bind_param('ii', $member_id, $event_id);
$stmt->execute();

if ($stmt->affected_rows === 1) {
    set_flash('success', 'Your registration was cancelled.');
} else {
    set_flash('warning', 'You were not registered for that event.');
}

header('Location: index.php');
exit;