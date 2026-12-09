<?php
// shared code for the event pages

// collect the submitted form fields into one array
function event_input()
{
    return [
        'event_name'  => trim($_POST['event_name'] ?? ''),
        'game_title'  => trim($_POST['game_title'] ?? ''),
        'event_date'  => $_POST['event_date'] ?? '',   // from <input type="datetime-local">, e.g. 2026-12-12T17:00
        'location'    => trim($_POST['location'] ?? ''),
        'max_players' => trim($_POST['max_players'] ?? ''),
    ];
}

// server-side validation - returns a list of error messages (empty = valid)
function validate_event($ev)
{
    $errors = [];

    if ($ev['event_name'] === '' || strlen($ev['event_name']) > 100) {
        $errors[] = 'Event name is required (max 100 characters).';
    }
    if ($ev['game_title'] === '' || strlen($ev['game_title']) > 30) {
        $errors[] = 'Game title is required (max 30 characters).';
    }
    if (!to_mysql_datetime($ev['event_date'])) {
        $errors[] = 'Please pick a valid date and time.';
    }
    if ($ev['location'] === '' || strlen($ev['location']) > 100) {
        $errors[] = 'Location is required (max 100 characters).';
    }
    if (!ctype_digit($ev['max_players']) || (int) $ev['max_players'] < 2 || (int) $ev['max_players'] > 500) {
        $errors[] = 'Max players must be a whole number between 2 and 500.';
    }

    return $errors;
}

// "2026-12-12T17:00" (form) -> "2026-12-12 17:00:00" (MySQL), or false if invalid
function to_mysql_datetime($value)
{
    $d = DateTime::createFromFormat('Y-m-d\TH:i', $value);
    return ($d && $d->format('Y-m-d\TH:i') === $value) ? $d->format('Y-m-d H:i:s') : false;
}

// "2026-12-12 17:00:00" (MySQL) -> "2026-12-12T17:00" (form)
function to_form_datetime($value)
{
    return date('Y-m-d\TH:i', strtotime($value));
}

// list of events with how many players registered and whether the current member is one of them
// used by events/index.php and by the AJAX search
function get_events($conn, $q, $member_id)
{
    $like = '%' . $q . '%';
    $member_id = (int) $member_id;

    $stmt = $conn->prepare(
        "SELECT e.event_id, e.event_name, e.game_title, e.event_date, e.location, e.max_players,
                COUNT(r.registration_id) AS registered,
                COALESCE(SUM(r.member_id = ?), 0) AS is_mine
         FROM events e
         LEFT JOIN registrations r ON r.event_id = e.event_id
         WHERE e.event_name LIKE ? OR e.game_title LIKE ? OR e.location LIKE ?
         GROUP BY e.event_id
         ORDER BY e.event_date >= NOW() DESC, e.event_date"
    );
    $stmt->bind_param('isss', $member_id, $like, $like, $like);
    $stmt->execute();
    return $stmt->get_result();
}