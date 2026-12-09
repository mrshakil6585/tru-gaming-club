<?php
// shared setup for every page: session, db connection and helper functions

if (session_status() === PHP_SESSION_NONE) {
    // cookie can't be read by JavaScript and isn't sent on cross-site requests
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

require_once __DIR__ . '/../config/db.php';

// folder name inside htdocs - used to build links from any subfolder
define('BASE_URL', '/tru-gaming-club');

// escape output before printing it in HTML (stops XSS)
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

function is_admin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// send guests back to the login page
function require_login()
{
    if (!is_logged_in()) {
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}

// members who try to open an admin page get sent to the dashboard
function require_admin()
{
    require_login();
    if (!is_admin()) {
        set_flash('danger', 'You do not have permission to view that page.');
        header('Location: ' . BASE_URL . '/dashboard.php');
        exit;
    }
}

// one-time messages shown after a redirect (e.g. "Member added")
function set_flash($type, $message)
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

// CSRF token - every form sends this back so other sites can't submit forms for us
function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function check_csrf()
{
    $sent = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $sent)) {
        http_response_code(400);
        die('Invalid form submission. Please go back and try again.');
    }
}