<?php
require_once '../includes/auth.php';
require_once 'event_helpers.php';
require_admin();

$event_id = (int) ($_GET['id'] ?? 0);

$stmt = $conn->prepare(
    "SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.event_id) AS registered
     FROM events e WHERE e.event_id = ?"
);
$stmt->bind_param('i', $event_id);
$stmt->execute();
$existing = $stmt->get_result()->fetch_assoc();

if (!$existing) {
    set_flash('warning', 'That event could not be found.');
    header('Location: index.php');
    exit;
}

$is_new = false;
$errors = [];
$ev = $existing;
$ev['event_date'] = to_form_datetime($existing['event_date']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $ev = event_input();
    $errors = validate_event($ev);

    // can't shrink the event below the number of people already signed up
    if (!$errors && (int) $ev['max_players'] < $existing['registered']) {
        $errors[] = 'Max players cannot be less than the ' . $existing['registered'] . ' players already registered.';
    }

    if (!$errors) {
        $date = to_mysql_datetime($ev['event_date']);
        $max  = (int) $ev['max_players'];

        $stmt = $conn->prepare(
            "UPDATE events SET event_name = ?, game_title = ?, event_date = ?, location = ?, max_players = ?
             WHERE event_id = ?"
        );
        $stmt->bind_param('ssssii', $ev['event_name'], $ev['game_title'], $date, $ev['location'], $max, $event_id);
        $stmt->execute();

        set_flash('success', 'Event "' . $ev['event_name'] . '" was updated.');
        header('Location: index.php');
        exit;
    }
}

$page_title = 'Edit Event';
include '../includes/header.php';
?>

<h1 class="h3 mb-3">Edit Event: <?= e($existing['event_name']) ?></h1>
<?php include '_form.php'; ?>

<?php include '../includes/footer.php'; ?>