<?php
require_once 'includes/auth.php';
require_login();

// the logged-in user's own profile - the id comes from the session, not the URL
$stmt = $conn->prepare(
    "SELECT u.username, u.role, u.created_at, m.*
     FROM users u
     LEFT JOIN members m ON m.user_id = u.user_id
     WHERE u.user_id = ?"
);
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$me = $stmt->get_result()->fetch_assoc();

// events this member has signed up for
$stmt = $conn->prepare(
    "SELECT e.event_id, e.event_name, e.game_title, e.event_date, e.location
     FROM registrations r
     JOIN events e ON e.event_id = r.event_id
     WHERE r.member_id = ?
     ORDER BY e.event_date"
);
$member_id = (int) ($_SESSION['member_id'] ?? 0);
$stmt->bind_param('i', $member_id);
$stmt->execute();
$my_events = $stmt->get_result();

$page_title = 'My Profile';
include 'includes/header.php';
?>

<div class="card hero-card shadow-soft mb-4">
    <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><i class="bi bi-person-circle me-2"></i>My Profile</h1>
            <p class="mb-0 opacity-75">Your club details and the events you've signed up for.</p>
        </div>
        <a href="profile_edit.php" class="btn btn-light fw-semibold"><i class="bi bi-pencil-square me-1"></i>Edit Profile</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h4 mb-0"><?= e($me['real_name'] ?? $me['username']) ?></h2>
                <?php if (!empty($me['gamertag'])): ?>
                    <p class="text-muted mb-3">🎮 <?= e($me['gamertag']) ?></p>
                <?php endif; ?>

                <dl class="row mb-0">
                    <dt class="col-5">Username</dt>   <dd class="col-7"><?= e($me['username']) ?></dd>
                    <dt class="col-5">Role</dt>       <dd class="col-7"><?= e(ucfirst($me['role'])) ?></dd>
                    <?php if (!empty($me['member_id'])): ?>
                        <dt class="col-5">Email</dt>          <dd class="col-7"><?= e($me['email']) ?></dd>
                        <dt class="col-5">Program</dt>        <dd class="col-7"><?= e($me['program']) ?></dd>
                        <dt class="col-5">Favourite game</dt> <dd class="col-7"><?= e($me['favorite_game']) ?></dd>
                        <dt class="col-5">Platform</dt>       <dd class="col-7"><?= e($me['gaming_platform']) ?></dd>
                        <dt class="col-5">Member since</dt>   <dd class="col-7"><?= date('M j, Y', strtotime($me['join_date'])) ?></dd>
                    <?php endif; ?>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header fw-semibold">My Event Registrations</div>
            <ul class="list-group list-group-flush">
                <?php if ($my_events->num_rows === 0): ?>
                    <li class="list-group-item text-muted">
                        You haven't registered for any events yet.
                        <a href="events/index.php">Browse events</a>
                    </li>
                <?php endif; ?>
                <?php while ($ev = $my_events->fetch_assoc()): ?>
                    <li class="list-group-item">
                        <a href="events/view.php?id=<?= (int) $ev['event_id'] ?>" class="fw-semibold text-decoration-none">
                            <?= e($ev['event_name']) ?>
                        </a>
                        <?php if (strtotime($ev['event_date']) < time()): ?>
                            <span class="badge bg-secondary">Past</span>
                        <?php endif; ?>
                        <div class="text-muted small">
                            <?= e($ev['game_title']) ?> &middot;
                            <?= date('M j, Y g:i A', strtotime($ev['event_date'])) ?> &middot;
                            <?= e($ev['location']) ?>
                        </div>
                    </li>
                <?php endwhile; ?>
            </ul>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>