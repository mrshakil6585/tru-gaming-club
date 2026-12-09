<?php
require_once 'includes/auth.php';
require_login();

$member_id = (int) ($_SESSION['member_id'] ?? 0);

// display name for the welcome banner
$stmt = $conn->prepare("SELECT real_name, gamertag FROM members WHERE member_id = ?");
$stmt->bind_param('i', $member_id);
$stmt->execute();
$me = $stmt->get_result()->fetch_assoc();
$display_name = $me['real_name'] ?? $_SESSION['username'];

// numbers for the stat cards
$total_members = $conn->query("SELECT COUNT(*) FROM members")->fetch_row()[0];
$upcoming      = $conn->query("SELECT COUNT(*) FROM events WHERE event_date >= NOW()")->fetch_row()[0];
$total_regs    = $conn->query("SELECT COUNT(*) FROM registrations")->fetch_row()[0];

$stmt = $conn->prepare(
    "SELECT COUNT(*) FROM registrations r JOIN events e ON e.event_id = r.event_id
     WHERE r.member_id = ? AND e.event_date >= NOW()"
);
$stmt->bind_param('i', $member_id);
$stmt->execute();
$my_upcoming = $stmt->get_result()->fetch_row()[0];

// next events, with spots left and whether I'm signed up
$stmt = $conn->prepare(
    "SELECT e.event_id, e.event_name, e.game_title, e.event_date, e.location, e.max_players,
            COUNT(r.registration_id) AS registered,
            COALESCE(SUM(r.member_id = ?), 0) AS is_mine
     FROM events e
     LEFT JOIN registrations r ON r.event_id = e.event_id
     WHERE e.event_date >= NOW()
     GROUP BY e.event_id
     ORDER BY e.event_date
     LIMIT 5"
);
$stmt->bind_param('i', $member_id);
$stmt->execute();
$next_events = $stmt->get_result();

$page_title = 'Dashboard';
include 'includes/header.php';
?>

<!-- welcome banner -->
<div class="card hero-card shadow-soft mb-4">
    <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Welcome back, <?= e($display_name) ?>!</h1>
            <p class="mb-0 opacity-75">
                <?php if (!empty($me['gamertag'])): ?><i class="bi bi-controller me-1"></i><?= e($me['gamertag']) ?> &middot; <?php endif; ?>
                You have <?= $my_upcoming ?> upcoming event<?= $my_upcoming == 1 ? '' : 's' ?>.
            </p>
        </div>
        <a href="events/index.php" class="btn btn-light fw-semibold"><i class="bi bi-calendar-plus me-1"></i>Browse Events</a>
    </div>
</div>

<!-- stat cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card shadow-soft h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-people-fill"></i></span>
                <div><div class="h3 fw-bold mb-0"><?= $total_members ?></div><div class="text-muted">Club members</div></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card shadow-soft h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="stat-icon bg-success-subtle text-success"><i class="bi bi-calendar-event-fill"></i></span>
                <div><div class="h3 fw-bold mb-0"><?= $upcoming ?></div><div class="text-muted">Upcoming events</div></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card shadow-soft h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="stat-icon bg-info-subtle text-info"><i class="bi bi-ticket-perforated-fill"></i></span>
                <div><div class="h3 fw-bold mb-0"><?= $my_upcoming ?></div><div class="text-muted">My registrations</div></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card shadow-soft h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <span class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-trophy-fill"></i></span>
                <div><div class="h3 fw-bold mb-0"><?= $total_regs ?></div><div class="text-muted">Total sign-ups</div></div>
            </div>
        </div>
    </div>
</div>

<?php if (is_admin()): ?>
    <div class="card shadow-soft border-start border-warning border-4 mb-4">
        <div class="card-body">
            <h2 class="h5 mb-3"><i class="bi bi-shield-lock me-2 text-warning"></i>Admin Tools</h2>
            <div class="d-flex flex-wrap gap-2">
                <a href="members/index.php" class="btn btn-outline-dark"><i class="bi bi-people me-1"></i>Manage Members &amp; Users</a>
                <a href="members/create.php" class="btn btn-outline-dark"><i class="bi bi-person-plus me-1"></i>Add Member</a>
                <a href="events/index.php" class="btn btn-outline-dark"><i class="bi bi-calendar-week me-1"></i>Manage Events</a>
                <a href="events/create.php" class="btn btn-outline-dark"><i class="bi bi-calendar-plus me-1"></i>Add Event</a>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- upcoming events -->
<!-- upcoming events -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h5 mb-0"><i class="bi bi-lightning-charge-fill text-warning me-1"></i>Coming Up Next</h2>
    <a href="events/index.php" class="btn btn-sm btn-outline-secondary">View all events</a>
</div>

<?php if ($next_events->num_rows === 0): ?>
    <div class="card shadow-soft"><div class="card-body text-muted">No upcoming events yet.</div></div>
<?php endif; ?>

<div class="row g-3">
    <?php while ($ev = $next_events->fetch_assoc()):
        $time    = strtotime($ev['event_date']);
        $spots   = $ev['max_players'] - $ev['registered'];
        $percent = round($ev['registered'] / max(1, $ev['max_players']) * 100);

        // colour of the progress bar: teal, then orange when nearly full, red when full
        $bar = $spots <= 0 ? 'bg-danger' : ($percent >= 75 ? 'bg-warning' : 'bg-tru');

        if ($spots <= 0) {
            $spots_text = 'Full';
        } elseif ($spots == 1) {
            $spots_text = '1 spot left';
        } else {
            $spots_text = $spots . ' spots left';
        }
    ?>
        <div class="col-md-6 col-xl-4">
            <div class="card event-card shadow-soft h-100">
                <div class="card-body d-flex gap-3">
                    <!-- calendar style date -->
                    <div class="date-tile">
                        <span class="month"><?= date('M', $time) ?></span>
                        <span class="day"><?= date('j', $time) ?></span>
                    </div>

                    <div class="min-w-0">
                        <a href="events/view.php?id=<?= (int) $ev['event_id'] ?>" class="event-title"><?= e($ev['event_name']) ?></a>
                        <div class="mt-1">
                            <span class="badge game-badge"><i class="bi bi-joystick me-1"></i><?= e($ev['game_title']) ?></span>
                            <?php if ($ev['is_mine']): ?>
                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Registered</span>
                            <?php endif; ?>
                        </div>
                        <div class="text-muted small mt-2"><i class="bi bi-clock me-1"></i><?= date('l, g:i A', $time) ?></div>
                        <div class="text-muted small"><i class="bi bi-geo-alt me-1"></i><?= e($ev['location']) ?></div>
                    </div>
                </div>

                <!-- how full the event is -->
                <div class="card-footer bg-transparent border-0 pt-0 pb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted"><?= (int) $ev['registered'] ?> / <?= (int) $ev['max_players'] ?> players</span>
                        <span class="fw-semibold <?= $spots <= 0 ? 'text-danger' : '' ?>"><?= $spots_text ?></span>
                    </div>
                    <div class="progress" style="height: 6px;">
                        <div class="progress-bar <?= $bar ?>" style="width: <?= $percent ?>%"></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php include 'includes/footer.php'; ?>