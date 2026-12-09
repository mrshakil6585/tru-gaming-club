<?php
require_once '../includes/auth.php';
require_once 'event_helpers.php';
require_login();   // every logged-in user can see events

$q = trim($_GET['q'] ?? '');
$events = get_events($conn, $q, $_SESSION['member_id'] ?? 0);

$page_title = 'Events';
include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="h3 mb-0">Gaming Events</h1>
    <?php if (is_admin()): ?>
        <a href="create.php" class="btn btn-primary">+ Add Event</a>
    <?php endif; ?>
</div>

<form method="get" class="mb-3" role="search">
    <div class="input-group">
        <input type="search" class="form-control" name="q" id="eventSearch"
               placeholder="Search by event, game or location" value="<?= e($q) ?>">
        <button class="btn btn-outline-secondary" type="submit">Search</button>
    </div>
</form>

<div class="table-responsive card shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-dark">
            <tr>
                <th>Event</th>
                <th>Game</th>
                <th>Date</th>
                <th>Location</th>
                <th>Players</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody id="eventRows">
            <?php include '_event_rows.php'; ?>
        </tbody>
    </table>
</div>

<script>
// live search (AJAX): ask search.php for matching rows while the user types,
// then swap them into the table without reloading the page
const searchBox = document.getElementById('eventSearch');
const eventRows = document.getElementById('eventRows');
let searchTimer;

searchBox.addEventListener('input', () => {
    clearTimeout(searchTimer);
    // wait until the user stops typing for 300ms so we don't send a request on every key
    searchTimer = setTimeout(async () => {
        try {
            const response = await fetch('search.php?q=' + encodeURIComponent(searchBox.value));
            if (!response.ok) {
                throw new Error('Server returned ' + response.status);
            }
            eventRows.innerHTML = await response.text();
        } catch (err) {
            console.error('Live search failed:', err);
        }
    }, 300);
});
</script>

<?php include '../includes/footer.php'; ?>