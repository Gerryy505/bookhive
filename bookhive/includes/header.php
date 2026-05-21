<?php
// includes/header.php
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' — ' : '' ?><?= SITE_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="app-layout">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <span class="logo-icon">📖</span>
            <span class="logo-text">BookHive</span>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= SITE_URL ?>/index.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                <span class="nav-icon">🏠</span> Home
            </a>
            <a href="<?= SITE_URL ?>/library.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'library.php' ? 'active' : '' ?>">
                <span class="nav-icon">📚</span> Library
            </a>
            <a href="<?= SITE_URL ?>/favorites.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'favorites.php' ? 'active' : '' ?>">
                <span class="nav-icon">❤️</span> Favorites
            </a>
            <a href="<?= SITE_URL ?>/profile.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : '' ?>">
                <span class="nav-icon">👤</span> Profile
            </a>
            <?php if (isAdmin()): ?>
            <a href="<?= ADMIN_URL ?>/index.php" class="nav-item nav-admin">
                <span class="nav-icon">⚙️</span> Admin Panel
            </a>
            <?php endif; ?>
        </nav>
        <div class="sidebar-bottom">
            <?php if (isLoggedIn()): ?>
            <a href="<?= SITE_URL ?>/logout.php" class="nav-item nav-logout">
                <span class="nav-icon">🚪</span> Logout
            </a>
            <?php endif; ?>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Bar -->
        <header class="topbar">
            <div class="search-wrap">
                <form action="<?= SITE_URL ?>/library.php" method="GET">
                    <span class="search-icon">🔍</span>
                    <input type="text" name="q" placeholder="Cari buku, penulis, kategori..." value="<?= isset($_GET['q']) ? sanitize($_GET['q']) : '' ?>">
                </form>
            </div>
            <div class="topbar-right">
                <?php if (isLoggedIn()): ?>
                <span class="user-greeting">Hi, <?= sanitize($user['name']) ?> 👋</span>
                <?php else: ?>
                <a href="<?= SITE_URL ?>/login.php" class="btn-login-top">Login</a>
                <?php endif; ?>
            </div>
        </header>

        <!-- Flash Message -->
        <?php $flash = getFlash(); if ($flash): ?>
        <div class="flash flash-<?= $flash['type'] ?>">
            <?= sanitize($flash['msg']) ?>
        </div>
        <?php endif; ?>

        <div class="page-body">
