<?php
require_once '../includes/auth.php';
require_once 'member_helpers.php';
require_admin();

$is_new = true;
$errors = [];

// default values for an empty form
$m = [
    'username' => '', 'password' => '', 'role' => 'member',
    'real_name' => '', 'gamertag' => '', 'email' => '', 'program' => '',
    'favorite_game' => '', 'gaming_platform' => 'PC', 'join_date' => date('Y-m-d'),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $m = member_input();
    $errors = validate_member($m, true);

    if (!$errors) {
        // the login account and the profile are saved together - both or neither
        $conn->begin_transaction();
        try {
            $hash = password_hash($m['password'], PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)");
            $stmt->bind_param('sss', $m['username'], $hash, $m['role']);
            $stmt->execute();
            $user_id = $conn->insert_id;

            $stmt = $conn->prepare(
                "INSERT INTO members (user_id, real_name, gamertag, email, program,
                                      favorite_game, gaming_platform, join_date)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param('isssssss', $user_id, $m['real_name'], $m['gamertag'], $m['email'],
                              $m['program'], $m['favorite_game'], $m['gaming_platform'], $m['join_date']);
            $stmt->execute();

            $conn->commit();
            set_flash('success', 'Member "' . $m['real_name'] . '" was added.');
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $conn->rollback();
            $errors[] = duplicate_message($e);
        }
    }
}

$page_title = 'Add Member';
include '../includes/header.php';
?>

<h1 class="h3 mb-3">Add Member</h1>
<?php include '_form.php'; ?>

<?php include '../includes/footer.php'; ?>