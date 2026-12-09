<?php
// shared code for the member pages (used by create.php and edit.php)

// must match the ENUM values of members.gaming_platform in the database
const PLATFORMS = ['PC', 'PlayStation', 'Xbox', 'Nintendo Switch', 'Mobile', 'Other'];

// collect the submitted form fields into one array
function member_input()
{
    return [
        'username'        => trim($_POST['username'] ?? ''),
        'password'        => $_POST['password'] ?? '',
        'role'            => $_POST['role'] ?? 'member',
        'real_name'       => trim($_POST['real_name'] ?? ''),
        'gamertag'        => trim($_POST['gamertag'] ?? ''),
        'email'           => trim($_POST['email'] ?? ''),
        'program'         => trim($_POST['program'] ?? ''),
        'favorite_game'   => trim($_POST['favorite_game'] ?? ''),
        'gaming_platform' => $_POST['gaming_platform'] ?? '',
        'join_date'       => $_POST['join_date'] ?? '',
    ];
}

// server-side validation - returns a list of error messages (empty = valid)
// $is_new: password is required when creating, optional when editing
function validate_member($m, $is_new)
{
    $errors = [];

    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $m['username'])) {
        $errors[] = 'Username must be 3-30 characters (letters, numbers or underscore).';
    }
    if ($is_new || $m['password'] !== '') {
        if (strlen($m['password']) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }
    }
    if (!in_array($m['role'], ['admin', 'member'], true)) {
        $errors[] = 'Please choose a valid role.';
    }
    if ($m['real_name'] === '') {
        $errors[] = 'Real name is required.';
    }
    if ($m['gamertag'] === '') {
        $errors[] = 'Gamertag is required.';
    }
    if (!filter_var($m['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($m['program'] === '') {
        $errors[] = 'Program is required.';
    }
    if ($m['favorite_game'] === '' || strlen($m['favorite_game']) > 30) {
        $errors[] = 'Favourite game is required (max 30 characters).';
    }
    if (!in_array($m['gaming_platform'], PLATFORMS, true)) {
        $errors[] = 'Please choose a gaming platform.';
    }
    $date = DateTime::createFromFormat('Y-m-d', $m['join_date']);
    if (!$date || $date->format('Y-m-d') !== $m['join_date']) {
        $errors[] = 'Please pick a valid join date.';
    }

    return $errors;
}

// turn MySQL "duplicate entry" errors into a message the user understands
function duplicate_message(mysqli_sql_exception $e)
{
    if ($e->getCode() != 1062) {
        throw $e; // some other database problem
    }
    $msg = $e->getMessage();
    if (stripos($msg, 'username') !== false) {
        return 'That username is already taken.';
    }
    if (stripos($msg, 'email') !== false) {
        return 'That email is already used by another member.';
    }
    if (stripos($msg, 'gamertag') !== false) {
        return 'That gamertag is already taken.';
    }
    return 'A member with those details already exists.';
}