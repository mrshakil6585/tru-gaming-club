<?php
// expects $page_title to be set before this file is included
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title ?? 'TRU Gaming Club') ?> | TRU Gaming Club</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Bootstrap sizes everything in rem, so raising the base size scales the whole site */
        html { font-size: 18px; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/dashboard.php">🎮 TRU Gaming Club</a>

        <?php if (is_logged_in()): ?>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/events/index.php">Events</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/profile.php">My Profile</a></li>
                    <?php if (is_admin()): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>/members/index.php">Members</a></li>
                    <?php endif; ?>
                </ul>
                <span class="navbar-text me-3">
                    <?= e($_SESSION['username']) ?>
                    <span class="badge bg-<?= is_admin() ? 'warning text-dark' : 'secondary' ?>"><?= e($_SESSION['role']) ?></span>
                </span>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            </div>
        <?php endif; ?>
    </div>
</nav>

<main class="container">
    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="alert alert-<?= e($_SESSION['flash']['type']) ?> alert-dismissible fade show">
            <?= e($_SESSION['flash']['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>