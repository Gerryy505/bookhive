<?php
require_once __DIR__ . '/includes/config.php';
requireLogin();
$pageTitle = 'Favorites';
$db = getDB();
$userId = $_SESSION['user_id'];

$stmt = $db->prepare("
    SELECT b.*, c.name as cat_name, COALESCE(rp.progress_percent,0) as progress_percent
    FROM favorites fav
    JOIN books b ON b.id = fav.book_id
    LEFT JOIN categories c ON c.id = b.category_id
    LEFT JOIN reading_progress rp ON rp.book_id = b.id AND rp.user_id = ?
    WHERE fav.user_id = ?
    ORDER BY fav.created_at DESC
");
$stmt->execute([$userId, $userId]);
$books = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div class="page-title">My Favorites ❤️</div>
<p class="page-sub"><?= count($books) ?> buku favorit</p>

<?php if ($books): ?>
<div class="books-grid">
    <?php foreach ($books as $book): ?>
    <a href="<?= SITE_URL ?>/book.php?id=<?= $book['id'] ?>" class="book-card">
        <?php if ($book['cover_image']): ?>
        <img src="<?= sanitize($book['cover_image']) ?>" alt="<?= sanitize($book['title']) ?>" class="book-cover">
        <?php else: ?>
        <div class="book-cover-placeholder">📖</div>
        <?php endif; ?>
        <div class="book-info">
            <div class="book-title"><?= sanitize($book['title']) ?></div>
            <div class="book-author"><?= sanitize($book['author']) ?></div>
            <?php if ($book['progress_percent'] > 0): ?>
            <div class="progress-bar-wrap"><div class="progress-bar" style="width:<?= $book['progress_percent'] ?>%"></div></div>
            <div class="progress-label"><?= $book['progress_percent'] ?>%</div>
            <?php endif; ?>
        </div>
    </a>
    <?php endforeach; ?>
</div>
<?php else: ?>
<div class="empty-state">
    <div class="empty-icon">🤍</div>
    <h3>Belum ada favorit</h3>
    <p>Tambahkan buku ke favorit dari halaman detail buku.</p>
    <a href="<?= SITE_URL ?>/library.php" class="btn-primary" style="margin-top:16px;display:inline-flex;">Jelajahi Buku</a>
</div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
