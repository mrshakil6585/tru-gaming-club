<?php
require_once 'includes/auth.php';
require_login();

// small stats for the cards at the top
$total_members = $conn->query("SELECT COUNT(*) FROM members")->fetch_row()[0];
$upcoming      = $conn->query("SELECT COUNT(*) FROM events WHERE event_date >= NOW()")->fetch_row()[0];

$stmt = $conn->prepare("SELECT COUNT(*) FROM registrations WHERE member_id = ?");
$stmt->bind_param('i', $_SESSION['member_id']);
$stmt->execute();
$my_regs = $stmt->get_result()->fetch_row()[0];

// next few events
$next_events = $conn->query(
    "SELECT event_name, game_title, event_date, location
     FROM events WHERE event_date >= NOW()
     ORDER BY event_date LIMIT 5"
);

$page_title = 'Dashboard';
include 'includes/header.php';
?>

<h1 class="h3 mb-4">Welcome back, <?= e($_SESSION['username']) ?>!</h1>

<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="card text-bg-primary h-100">
            <div class="card-body">
                <div class="display-6"><?= $total_members ?></div>
                <div>Club members</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card text-bg-success h-100">
            <div class="card-body">
                <div class="display-6"><?= $upcoming ?></div>
                <div>Upcoming events</div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="card text-bg-dark h-100">
            <div class="card-body">
                <div class="display-6"><?= $my_regs ?></div>
                <div>Events I'm registered for</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header fw-semibold">Coming up next</div>
    <ul class="list-group list-group-flush">
        <?php if ($next_events->num_rows === 0): ?>
            <li class="list-group-item text-muted">No upcoming events yet.</li>
        <?php endif; ?>
        <?php while ($ev = $next_events->fetch_assoc()): ?>
            <li class="list-group-item d-flex justify-content-between flex-wrap">
                <span><strong><?= e($ev['event_name']) ?></strong> &middot; <?= e($ev['game_title']) ?></span>
                <span class="text-muted small">
                    <?= date('M j, Y g:i A', strtotime($ev['event_date'])) ?> &middot; <?= e($ev['location']) ?>
                </span>
            </li>
        <?php endwhile; ?>
    </ul>
</div>

<?php include 'includes/footer.php'; ?>