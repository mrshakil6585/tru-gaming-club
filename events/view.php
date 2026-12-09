<?php
require_once '../includes/auth.php';
require_login();

$event_id = (int) ($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->bind_param('i', $event_id);
$stmt->execute();
$event = $stmt->get_result()->fetch_assoc();

if (!$event) {
    set_flash('warning', 'That event could not be found.');
    header('Location: index.php');
    exit;
}

// who has signed up
$stmt = $conn->prepare(
    "SELECT m.real_name, m.gamertag, m.gaming_platform, m.email
     FROM registrations r
     JOIN members m ON m.member_id = r.member_id
     WHERE r.event_id = ?
     ORDER BY m.gamertag"
);
$stmt->bind_param('i', $event_id);
$stmt->execute();
$players = $stmt->get_result();

$page_title = $event['event_name'];
include '../includes/header.php';
?>

<a href="index.php" class="btn btn-link px-0 mb-2">&larr; Back to events</a>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h1 class="h3"><?= e($event['event_name']) ?></h1>
        <p class="mb-1"><strong>Game:</strong> <?= e($event['game_title']) ?></p>
        <p class="mb-1"><strong>When:</strong> <?= date('l, M j, Y \a\t g:i A', strtotime($event['event_date'])) ?></p>
        <p class="mb-1"><strong>Where:</strong> <?= e($event['location']) ?></p>
        <p class="mb-0"><strong>Players:</strong> <?= $players->num_rows ?> / <?= (int) $event['max_players'] ?></p>
    </div>
</div>

<h2 class="h5">Registered Players</h2>
<div class="card shadow-sm">
    <ul class="list-group list-group-flush">
        <?php if ($players->num_rows === 0): ?>
            <li class="list-group-item text-muted">Nobody has registered yet.</li>
        <?php endif; ?>
        <?php while ($p = $players->fetch_assoc()): ?>
            <li class="list-group-item d-flex justify-content-between flex-wrap">
                <span>
                    <strong><?= e($p['gamertag']) ?></strong>
                    <?php if (is_admin()): ?>
                        <span class="text-muted">&middot; <?= e($p['real_name']) ?> &middot; <?= e($p['email']) ?></span>
                    <?php endif; ?>
                </span>
                <span class="badge bg-secondary align-self-center"><?= e($p['gaming_platform']) ?></span>
            </li>
        <?php endwhile; ?>
    </ul>
</div>

<?php include '../includes/footer.php'; ?>