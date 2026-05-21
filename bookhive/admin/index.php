<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/admin_header.php';
$db = getDB();

$totalBooks    = $db->query("SELECT COUNT(*) FROM books")->fetchColumn();
$totalChapters = $db->query("SELECT COUNT(*) FROM chapters")->fetchColumn();
$totalUsers    = $db->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn();
$totalCats     = $db->query("SELECT COUNT(*) FROM categories")->fetchColumn();

$recentBooks = $db->query("SELECT b.*, c.name as cat_name FROM books b LEFT JOIN categories c ON c.id=b.category_id ORDER BY b.created_at DESC LIMIT 5")->fetchAll();
$recentUsers = $db->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>

<div class="stat-grid">
    <div class="stat-card">
        <div class="stat-icon">📚</div>
        <div class="stat-value"><?= $totalBooks ?></div>
        <div class="stat-label">Total Buku</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">📄</div>
        <div class="stat-value"><?= $totalChapters ?></div>
        <div class="stat-label">Total Chapter</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-value"><?= $totalUsers ?></div>
        <div class="stat-label">Total Users</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🏷️</div>
        <div class="stat-value"><?= $totalCats ?></div>
        <div class="stat-label">Kategori</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">

<div class="adm-card">
    <div class="adm-card-header">
        <span class="adm-card-title">📚 Buku Terbaru</span>
        <a href="<?= ADMIN_URL ?>/pages/books.php" class="btn btn-sm btn-outline">Lihat semua</a>
    </div>
    <table class="adm-table">
        <thead><tr><th>Buku</th><th>Kategori</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($recentBooks as $b): ?>
        <tr>
            <td>
                <div style="display:flex;align-items:center;gap:10px;">
                    <?php if ($b['cover_image']): ?>
                    <img src="<?= sanitize($b['cover_image']) ?>" class="book-thumb">
                    <?php else: ?>
                    <div class="book-thumb-ph">📖</div>
                    <?php endif; ?>
                    <div>
                        <div style="font-weight:600;font-size:0.88rem;"><?= sanitize($b['title']) ?></div>
                        <div style="color:var(--text-dim);font-size:0.78rem;"><?= sanitize($b['author']) ?></div>
                    </div>
                </div>
            </td>
            <td><?php if ($b['cat_name']): ?><span class="badge badge-green"><?= sanitize($b['cat_name']) ?></span><?php endif; ?></td>
            <td><a href="<?= ADMIN_URL ?>/pages/books.php?edit=<?= $b['id'] ?>" class="btn btn-sm btn-outline">Edit</a></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="adm-card">
    <div class="adm-card-header">
        <span class="adm-card-title">👥 Users Terbaru</span>
        <a href="<?= ADMIN_URL ?>/pages/users.php" class="btn btn-sm btn-outline">Lihat semua</a>
    </div>
    <table class="adm-table">
        <thead><tr><th>Nama</th><th>Email</th><th>Role</th></tr></thead>
        <tbody>
        <?php foreach ($recentUsers as $u): ?>
        <tr>
            <td style="font-weight:600;"><?= sanitize($u['name']) ?></td>
            <td style="color:var(--text-dim);font-size:0.82rem;"><?= sanitize($u['email']) ?></td>
            <td><span class="badge <?= $u['role']==='admin'?'badge-accent':'badge-gray' ?>"><?= $u['role'] ?></span></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
