<?php
require_once '../includes/auth.php';
require_admin();

// optional search term from the search box (?q=...)
$q = trim($_GET['q'] ?? '');
$like = '%' . $q . '%';

$stmt = $conn->prepare(
    "SELECT m.member_id, m.real_name, m.gamertag, m.email, m.program,
            m.favorite_game, m.gaming_platform, m.join_date, u.username, u.role
     FROM members m
     JOIN users u ON u.user_id = m.user_id
     WHERE m.real_name LIKE ? OR m.gamertag LIKE ? OR m.email LIKE ? OR m.program LIKE ?
     ORDER BY m.real_name"
);
$stmt->bind_param('ssss', $like, $like, $like, $like);
$stmt->execute();
$members = $stmt->get_result();

$page_title = 'Members';
include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h1 class="h3 mb-0">Club Members</h1>
    <a href="create.php" class="btn btn-primary">+ Add Member</a>
</div>

<form method="get" class="mb-3" role="search">
    <div class="input-group">
        <input type="search" class="form-control" name="q" id="memberSearch"
               placeholder="Search by name, gamertag, email or program" value="<?= e($q) ?>">
        <button class="btn btn-outline-secondary" type="submit">Search</button>
    </div>
</form>

<div class="table-responsive card shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Gamertag</th>
                <th>Email</th>
                <th>Program</th>
                <th>Favourite Game</th>
                <th>Platform</th>
                <th>Joined</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($members->num_rows === 0): ?>
            <tr><td colspan="8" class="text-center text-muted py-4">No members found.</td></tr>
        <?php endif; ?>

        <?php while ($row = $members->fetch_assoc()): ?>
            <tr>
                <td>
                    <?= e($row['real_name']) ?>
                    <?php if ($row['role'] === 'admin'): ?>
                        <span class="badge bg-warning text-dark">admin</span>
                    <?php endif; ?>
                    <div class="text-muted small">@<?= e($row['username']) ?></div>
                </td>
                <td><?= e($row['gamertag']) ?></td>
                <td><?= e($row['email']) ?></td>
                <td><?= e($row['program']) ?></td>
                <td><?= e($row['favorite_game']) ?></td>
                <td><?= e($row['gaming_platform']) ?></td>
                <td><?= e($row['join_date']) ?></td>
                <td class="text-end text-nowrap">
                    <a href="edit.php?id=<?= (int) $row['member_id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                    <form method="post" action="delete.php" class="d-inline"
                          onsubmit="return confirm('Delete this member and their account?');">
                        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                        <input type="hidden" name="id" value="<?= (int) $row['member_id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>