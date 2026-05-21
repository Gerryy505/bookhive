<?php
require_once __DIR__ . '/includes/config.php';
requireLogin();
$db = getDB();

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect(SITE_URL . '/library.php');

$stmt = $db->prepare("SELECT b.*, c.name as cat_name FROM books b LEFT JOIN categories c ON c.id = b.category_id WHERE b.id = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();
if (!$book) redirect(SITE_URL . '/library.php');

$pageTitle = $book['title'];
$userId = $_SESSION['user_id'];

// Chapters
$chaps = $db->prepare("SELECT * FROM chapters WHERE book_id = ? ORDER BY chapter_number ASC");
$chaps->execute([$id]);
$chapters = $chaps->fetchAll();

// Reading progress
$prog = $db->prepare("SELECT * FROM reading_progress WHERE user_id = ? AND book_id = ?");
$prog->execute([$userId, $id]);
$progress = $prog->fetch();

// Is favorite?
$favQ = $db->prepare("SELECT id FROM favorites WHERE user_id = ? AND book_id = ?");
$favQ->execute([$userId, $id]);
$isFav = (bool)$favQ->fetch();

// Toggle favorite
if (isset($_GET['fav'])) {
    if ($isFav) {
        $db->prepare("DELETE FROM favorites WHERE user_id = ? AND book_id = ?")->execute([$userId, $id]);
        flash('Dihapus dari favorit.');
    } else {
        $db->prepare("INSERT IGNORE INTO favorites (user_id, book_id) VALUES (?,?)")->execute([$userId, $id]);
        flash('Ditambahkan ke favorit! ❤️');
    }
    redirect(SITE_URL . "/book.php?id=$id");
}

// Find first unread chapter
$firstChap = $chapters[0]['id'] ?? null;
if ($progress && $progress['chapter_id']) {
    $firstChap = $progress['chapter_id'];
}

include __DIR__ . '/includes/header.php';
?>

<a href="<?= SITE_URL ?>/library.php" class="back-link">← Back to Library</a>

<div class="detail-layout">
    <div>
        <?php if ($book['cover_image']): ?>
        <img src="<?= sanitize($book['cover_image']) ?>" alt="<?= sanitize($book['title']) ?>" class="detail-cover">
        <?php else: ?>
        <div class="book-cover-placeholder" style="border-radius:14px;aspect-ratio:2/3;">📖</div>
        <?php endif; ?>
    </div>
    <div>
        <div class="detail-title"><?= sanitize($book['title']) ?></div>
        <div class="detail-author"><?= sanitize($book['author']) ?></div>

        <?php if ($book['rating']): ?>
        <div style="margin-bottom:16px;">
            <span class="rating">⭐ <span class="rating-value"><?= number_format($book['rating'],1) ?></span></span>
            <?php if ($book['rating_count']): ?>
            <span class="rating-count"> (<?= number_format($book['rating_count']) ?> ratings)</span>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <div class="detail-meta">
            <?php if ($book['year']): ?>
            <div class="detail-meta-item">
                <div class="detail-meta-value"><?= $book['year'] ?></div>
                <div class="detail-meta-label">Year</div>
            </div>
            <?php endif; ?>
            <?php if ($book['pages']): ?>
            <div class="detail-meta-item">
                <div class="detail-meta-value"><?= $book['pages'] ?></div>
                <div class="detail-meta-label">Pages</div>
            </div>
            <?php endif; ?>
            <?php if ($book['cat_name']): ?>
            <div class="detail-meta-item">
                <div class="detail-meta-value"><?= sanitize($book['cat_name']) ?></div>
                <div class="detail-meta-label">Genre</div>
            </div>
            <?php endif; ?>
            <?php if ($progress): ?>
            <div class="detail-meta-item">
                <div class="detail-meta-value"><?= $progress['progress_percent'] ?>%</div>
                <div class="detail-meta-label">Progress</div>
            </div>
            <?php endif; ?>
        </div>

        <?php if ($book['description']): ?>
        <div class="detail-desc"><?= nl2br(sanitize($book['description'])) ?></div>
        <?php endif; ?>

        <div class="btn-group">
            <?php if ($firstChap && $chapters): ?>
            <a href="<?= SITE_URL ?>/read.php?chapter=<?= $firstChap ?>" class="btn-primary">
                <?= $progress ? '▶ Continue Reading' : '📖 Start Reading' ?>
            </a>
            <?php else: ?>
            <span class="btn-primary" style="opacity:0.5;cursor:not-allowed;">📭 Belum ada chapter</span>
            <?php endif; ?>

            <a href="?id=<?= $id ?>&fav=1" class="fav-btn <?= $isFav ? 'active' : '' ?>">
                <?= $isFav ? '❤️ Favorit' : '🤍 Add to Favorites' ?>
            </a>
        </div>
    </div>
</div>

<!-- Chapters -->
<?php if ($chapters): ?>
<div class="chapters-list">
    <div class="section-header" style="margin-top:40px;">
        <h2 class="section-title">Daftar Chapter (<?= count($chapters) ?>)</h2>
    </div>
    <?php foreach ($chapters as $ch): ?>
    <a href="<?= SITE_URL ?>/read.php?chapter=<?= $ch['id'] ?>" class="chapter-item">
        <div>
            <div class="chapter-num">Chapter <?= $ch['chapter_number'] ?></div>
            <div class="chapter-name"><?= sanitize($ch['title']) ?></div>
        </div>
        <div class="chapter-words"><?= number_format($ch['word_count']) ?> kata →</div>
    </a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
