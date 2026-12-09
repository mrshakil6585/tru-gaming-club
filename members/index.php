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

// icon + colour for each platform badge
$platform_style = [
    'PC'              => ['bi-pc-display',      'plat-pc'],
    'PlayStation'     => ['bi-playstation',     'plat-ps'],
    'Xbox'            => ['bi-xbox',            'plat-xbox'],
    'Nintendo Switch' => ['bi-nintendo-switch', 'plat-switch'],
    'Mobile'          => ['bi-phone',           'plat-mobile'],
    'Other'           => ['bi-controller',      'plat-other'],
];

// "Alex Morgan" -> "AM"
function initials($name)
{
    $letters = '';
    foreach (preg_split('/\s+/', trim($name)) as $word) {
        if ($word !== '') {
            $letters .= strtoupper($word[0]);
        }
    }
    return substr($letters, 0, 2);
}

$avatar_colours = ['#00b0b9', '#005f73', '#6f42c1', '#d63384', '#fd7e14', '#198754'];

$page_title = 'Members';
include '../includes/header.php';
?>

<!-- page header -->
<div class="card hero-card shadow-soft mb-4">
    <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1"><i class="bi bi-people me-2"></i>Club Members</h1>
            <p class="mb-0 opacity-75">
                <?= $members->num_rows ?> <?= $q === '' ? 'members' : 'results for "' . e($q) . '"' ?>
                &middot; manage profiles, roles and passwords
            </p>
        </div>
        <a href="create.php" class="btn btn-light fw-semibold"><i class="bi bi-person-plus me-1"></i>Add Member</a>
    </div>
</div>

<!-- search -->
<form method="get" class="mb-4" role="search">
    <div class="input-group input-group-lg shadow-soft rounded-3">
        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
        <input type="search" class="form-control border-start-0" name="q"
               placeholder="Search by name, gamertag, email or program..." value="<?= e($q) ?>">
        <button class="btn btn-tru px-4" type="submit">Search</button>
    </div>
</form>

<div class="card shadow-soft table-responsive">
    <table class="table table-hover align-middle mb-0 members-table">
        <thead>
            <tr>
                <th>Member</th>
                <th>Gamertag</th>
                <th>Program</th>
                <th>Favourite Game</th>
                <th>Platform</th>
                <th>Joined</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($members->num_rows === 0): ?>
            <tr><td colspan="7" class="text-center text-muted py-5">
                <i class="bi bi-person-x display-6 d-block mb-2"></i>No members found.
            </td></tr>
        <?php endif; ?>

        <?php while ($row = $members->fetch_assoc()):
            [$plat_icon, $plat_class] = $platform_style[$row['gaming_platform']] ?? ['bi-controller', 'plat-other'];
            $colour = $avatar_colours[crc32($row['real_name']) % count($avatar_colours)];
        ?>
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-3">
                        <span class="avatar" style="background: <?= $colour ?>;"><?= e(initials($row['real_name'])) ?></span>
                        <div>
                            <div class="fw-semibold">
                                <?= e($row['real_name']) ?>
                                <?php if ($row['role'] === 'admin'): ?>
                                    <span class="badge bg-warning text-dark ms-1">admin</span>
                                <?php endif; ?>
                            </div>
                            <div class="text-muted small">@<?= e($row['username']) ?> &middot; <?= e($row['email']) ?></div>
                        </div>
                    </div>
                </td>
                <td class="text-nowrap"><i class="bi bi-controller text-muted me-1"></i><?= e($row['gamertag']) ?></td>
                <td><?= e($row['program']) ?></td>
                <td><?= e($row['favorite_game']) ?></td>
                <td>
                    <span class="badge plat-badge <?= $plat_class ?>">
                        <i class="bi <?= $plat_icon ?> me-1"></i><?= e($row['gaming_platform']) ?>
                    </span>
                </td>
                <td class="text-nowrap text-muted"><?= date('M j, Y', strtotime($row['join_date'])) ?></td>
                <td class="text-end text-nowrap">
                    <a href="edit.php?id=<?= (int) $row['member_id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit member">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form method="post" action="delete.php" class="d-inline"
                          onsubmit="return confirm('Delete this member and their account?');">
                        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                        <input type="hidden" name="id" value="<?= (int) $row['member_id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete member"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>