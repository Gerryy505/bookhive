<?php
// admin/includes/admin_header.php
require_once dirname(__DIR__, 2) . '/includes/config.php';
requireAdmin();
$adminFlash = getFlash();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' — ' : '' ?>Admin | BookHive</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= ADMIN_URL ?>/assets/admin.css">
</head>
<body>
<div class="admin-layout">
    <aside class="adm-sidebar">
        <div class="adm-logo">
            <span class="adm-logo-icon">📖</span>
            <span class="adm-logo-text">BookHive</span>
            <span class="adm-logo-badge">ADMIN</span>
        </div>
        <nav class="adm-nav">
            <div class="adm-nav-section">Dashboard</div>
            <a href="<?= ADMIN_URL ?>/index.php" class="<?= $currentPage==='index.php'?'active':'' ?>">
                <span class="adm-nav-icon">📊</span> Dashboard
            </a>

            <div class="adm-nav-section">Konten</div>
            <a href="<?= ADMIN_URL ?>/pages/books.php" class="<?= $currentPage==='books.php'?'active':'' ?>">
                <span class="adm-nav-icon">📚</span> Kelola Buku
            </a>
            <a href="<?= ADMIN_URL ?>/pages/chapters.php" class="<?= $currentPage==='chapters.php'?'active':'' ?>">
                <span class="adm-nav-icon">📄</span> Kelola Chapter
            </a>
            <a href="<?= ADMIN_URL ?>/pages/categories.php" class="<?= $currentPage==='categories.php'?'active':'' ?>">
                <span class="adm-nav-icon">🏷️</span> Kategori
            </a>

            <div class="adm-nav-section">Pengguna</div>
            <a href="<?= ADMIN_URL ?>/pages/users.php" class="<?= $currentPage==='users.php'?'active':'' ?>">
                <span class="adm-nav-icon">👥</span> Users
            </a>

            <div class="adm-nav-section">Situs</div>
            <a href="<?= SITE_URL ?>/index.php" target="_blank">
                <span class="adm-nav-icon">🔗</span> Lihat Website
            </a>
        </nav>
        <div class="adm-bottom">
            <a href="<?= SITE_URL ?>/logout.php" class="btn btn-outline" style="width:100%;justify-content:center;">🚪 Logout</a>
        </div>
    </aside>

    <main class="adm-main">
        <div class="adm-topbar">
            <h1><?= isset($pageTitle) ? sanitize($pageTitle) : 'Dashboard' ?></h1>
            <div class="adm-topbar-right">
                <span style="font-size:0.85rem;color:var(--text-dim);">👤 <?= sanitize($_SESSION['user_name']) ?></span>
            </div>
        </div>
        <div class="adm-body">
        <?php if ($adminFlash): ?>
        <div class="adm-flash adm-flash-<?= $adminFlash['type'] ?>"><?= sanitize($adminFlash['msg']) ?></div>
        <?php endif; ?>
