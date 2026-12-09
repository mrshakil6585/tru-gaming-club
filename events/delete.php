<?php
require_once '../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
check_csrf();

$event_id = (int) ($_POST['id'] ?? 0);

$conn->begin_transaction();
try {
    // registrations first, then the event itself
    $stmt = $conn->prepare("DELETE FROM registrations WHERE event_id = ?");
    $stmt->bind_param('i', $event_id);
    $stmt->execute();

    $stmt = $conn->prepare("DELETE FROM events WHERE event_id = ?");
    $stmt->bind_param('i', $event_id);
    $stmt->execute();

    if ($stmt->affected_rows === 1) {
        set_flash('success', 'Event deleted.');
    } else {
        set_flash('warning', 'That event could not be found.');
    }
    $conn->commit();
} catch (mysqli_sql_exception $e) {
    $conn->rollback();
    set_flash('danger', 'Could not delete that event. Please try again.');
}

header('Location: index.php');
exit;