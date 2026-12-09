<?php
require_once '../includes/auth.php';
require_once 'event_helpers.php';
require_admin();

$is_new = true;
$errors = [];
$ev = ['event_name' => '', 'game_title' => '', 'event_date' => '', 'location' => '', 'max_players' => '16'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $ev = event_input();
    $errors = validate_event($ev);

    if (!$errors) {
        $date = to_mysql_datetime($ev['event_date']);
        $max  = (int) $ev['max_players'];

        $stmt = $conn->prepare(
            "INSERT INTO events (event_name, game_title, event_date, location, max_players)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('ssssi', $ev['event_name'], $ev['game_title'], $date, $ev['location'], $max);
        $stmt->execute();

        set_flash('success', 'Event "' . $ev['event_name'] . '" was created.');
        header('Location: index.php');
        exit;
    }
}

$page_title = 'Add Event';
include '../includes/header.php';
?>

<h1 class="h3 mb-3">Add Event</h1>
<?php include '_form.php'; ?>

<?php include '../includes/footer.php'; ?>