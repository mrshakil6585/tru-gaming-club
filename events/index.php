<?php
require_once '../includes/auth.php';
require_once 'event_helpers.php';
require_login();   // every logged-in user can see events

$q = trim($_GET['q'] ?? '');
$events = get_events($conn, $q, $_SESSION['member_id'] ?? 0);

$page_title = 'Events';
include '../includes/header.php';
?>

<!-- page header -->
<div class="card hero-card shadow-soft mb-4">
    <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><i class="bi bi-calendar-event me-2"></i>Gaming Events</h1>
            <p class="mb-0 opacity-75">Tournaments and game nights run by the TRU Gaming Club.</p>
        </div>
        <?php if (is_admin()): ?>
            <a href="create.php" class="btn btn-light fw-semibold"><i class="bi bi-plus-lg me-1"></i>Add Event</a>
        <?php endif; ?>
    </div>
</div>

<!-- search (works without JavaScript too - the button submits the form) -->
<form method="get" class="mb-4" role="search">
    <div class="input-group input-group-lg shadow-soft rounded-3">
        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
        <input type="search" class="form-control border-start-0" name="q" id="eventSearch"
               placeholder="Search by event, game or location..." value="<?= e($q) ?>" autocomplete="off">
        <button class="btn btn-tru px-4" type="submit">Search</button>
    </div>
</form>

<div class="row g-3" id="eventRows">
    <?php include '_event_rows.php'; ?>
</div>

<script>
// live search (AJAX): ask search.php for matching events while the user types,
// then swap them into the page without reloading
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