<?php
require_once '../includes/auth.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
check_csrf();

$event_id  = (int) ($_POST['event_id'] ?? 0);
$member_id = (int) ($_SESSION['member_id'] ?? 0);   // always the logged-in member, never from the form

if (!$member_id) {
    set_flash('warning', 'Your account has no member profile, so you cannot register.');
    header('Location: index.php');
    exit;
}

// check the event exists, is in the future, and has space left
$stmt = $conn->prepare(
    "SELECT e.event_name, e.event_date, e.max_players,
            (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.event_id) AS registered
     FROM events e WHERE e.event_id = ?"
);
$stmt->bind_param('i', $event_id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();

if (!$event) {
    set_flash('warning', 'That event could not be found.');
} elseif (strtotime($event['event_date']) < time()) {
    set_flash('warning', 'Registration is closed - that event has already happened.');
} elseif ($event['registered'] >= $event['max_players']) {
    set_flash('warning', 'Sorry, "' . $event['event_name'] . '" is full.');
} else {
    try {
        $stmt = $conn->prepare("INSERT INTO registrations (member_id, event_id) VALUES (?, ?)");
        $stmt->bind_param('ii', $member_id, $event_id);
        $stmt->execute();
        set_flash('success', 'You are registered for "' . $event['event_name'] . '". Good luck!');
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() == 1062) {   // UNIQUE(member_id, event_id) stopped a double sign-up
            set_flash('info', 'You are already registered for that event.');
        } else {
            throw $e;
        }
    }
}

header('Location: index.php');
exit;