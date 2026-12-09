<?php
// AJAX endpoint - called by fetch() on the events page while the user types
// sends back only the table rows (HTML), not a whole page
require_once '../includes/auth.php';
require_once 'event_helpers.php';

if (!is_logged_in()) {
    http_response_code(401);
    exit;
}

$q = trim($_GET['q'] ?? '');
$events = get_events($conn, $q, $_SESSION['member_id'] ?? 0);

include '_event_rows.php';