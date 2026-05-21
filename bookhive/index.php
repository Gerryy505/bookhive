<?php
require_once __DIR__ . '/includes/config.php';
requireLogin();
$pageTitle = 'Home';
$db = getDB();
$user = currentUser();

// Continue reading
$reading = $db->prepare("
    SELECT b.*, rp.progress_percent, c.name as cat_name
    FROM reading_progress rp
    JOIN books b ON b.id = rp.book_id
    LEFT JOIN categories c ON c.id = b.category_id
    WHERE rp.user_id = ?
    ORDER BY rp.last_read DESC
    LIMIT 4
");
$reading->execute([$_SESSION['user_id']]);
$continueBooks = $reading->fetchAll();

// Recommended (all books not started)
$rec = $db->prepare("
    SELECT b.*, c.name as cat_name
    FROM books b
    LEFT JOIN categories c ON c.id = b.category_id
    LEFT JOIN reading_progress rp ON rp.book_id = b.id AND rp.user_id = ?
    WHERE rp.id IS NULL
    ORDER BY b.is_featured DESC, b.rating DESC
    LIMIT 4
");
$rec->execute([$_SESSION['user_id']]);
$recommended = $rec->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div class="page-title">Good morning, <?= sanitize($user['name']) ?> 👋</div>
<p class="page-sub">Ready for your next great read?</p>

<?php if ($continueBooks): ?>
<section style="margin-bottom:40px;">
    <div class="section-header">
        <h2 class="section-title">Continue Reading →</h2>
        <a href="<?= SITE_URL ?>/library.php" class="section-link">See all</a>
    </div>
    <div class="books-row">
        <?php foreach ($continueBooks as $book): ?>
        <a href="<?= SITE_URL ?>/book.php?id=<?= $book['id'] ?>" class="book-card">
            <?php if ($book['cover_image']): ?>
            <img src="<?= sanitize($book['cover_image']) ?>" alt="<?= sanitize($book['title']) ?>" class="book-cover">
            <?php else: ?>
            <div class="book-cover-placeholder">📖</div>
            <?php endif; ?>
            <div class="book-info">
                <div class="book-title"><?= sanitize($book['title']) ?></div>
                <div class="book-author"><?= sanitize($book['author']) ?></div>
                <div class="progress-bar-wrap"><div class="progress-bar" style="width:<?= $book['progress_percent'] ?>%"></div></div>
                <div class="progress-label"><?= $book['progress_percent'] ?>%</div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php if ($recommended): ?>
<section>
    <div class="section-header">
        <h2 class="section-title">Recommended for You →</h2>
        <a href="<?= SITE_URL ?>/library.php" class="section-link">See all</a>
    </div>
    <div class="books-row">
        <?php foreach ($recommended as $book): ?>
        <a href="<?= SITE_URL ?>/book.php?id=<?= $book['id'] ?>" class="book-card">
            <?php if ($book['cover_image']): ?>
            <img src="<?= sanitize($book['cover_image']) ?>" alt="<?= sanitize($book['title']) ?>" class="book-cover">
            <?php else: ?>
            <div class="book-cover-placeholder">📖</div>
            <?php endif; ?>
            <div class="book-info">
                <div class="book-title"><?= sanitize($book['title']) ?></div>
                <div class="book-author"><?= sanitize($book['author']) ?></div>
                <?php if ($book['rating']): ?>
                <div class="rating">⭐ <span class="rating-value"><?= number_format($book['rating'],1) ?></span></div>
                <?php endif; ?>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php if (!$continueBooks && !$recommended): ?>
<div class="empty-state">
    <div class="empty-icon">📚</div>
    <h3>Belum ada buku tersedia</h3>
    <p>Admin belum menambahkan buku. Cek lagi nanti!</p>
</div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
