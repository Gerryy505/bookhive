<?php
require_once __DIR__ . '/includes/config.php';
requireLogin();
$pageTitle = 'Library';
$db = getDB();

$q    = trim($_GET['q'] ?? '');
$cat  = trim($_GET['cat'] ?? '');
$tab  = $_GET['tab'] ?? 'all';

// Get categories for filter
$cats = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();

// Build query
$where  = ["1=1"];
$params = [];

if ($q) {
    $where[]  = "(b.title LIKE ? OR b.author LIKE ?)";
    $params[] = "%$q%";
    $params[] = "%$q%";
}
if ($cat) {
    $where[]  = "c.slug = ?";
    $params[] = $cat;
}

$userId = $_SESSION['user_id'];

if ($tab === 'reading') {
    $where[]  = "rp.user_id = ? AND rp.progress_percent > 0 AND rp.progress_percent < 100";
    $params[] = $userId;
} elseif ($tab === 'completed') {
    $where[]  = "rp.user_id = ? AND rp.progress_percent = 100";
    $params[] = $userId;
} elseif ($tab === 'favorites') {
    $where[]  = "fav.user_id = ?";
    $params[] = $userId;
}

$sql = "
    SELECT b.*, c.name as cat_name, c.slug as cat_slug,
           COALESCE(rp.progress_percent, 0) as progress_percent
    FROM books b
    LEFT JOIN categories c ON c.id = b.category_id
    LEFT JOIN reading_progress rp ON rp.book_id = b.id AND rp.user_id = $userId
    LEFT JOIN favorites fav ON fav.book_id = b.id AND fav.user_id = $userId
    WHERE " . implode(' AND ', $where) . "
    ORDER BY b.title ASC
";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<div class="page-title">My Library</div>
<p class="page-sub"><?= count($books) ?> buku tersedia</p>

<!-- Filter Tabs -->
<div class="filter-tabs" style="margin-bottom:12px;">
    <a href="?tab=all<?= $q ? '&q='.urlencode($q) : '' ?><?= $cat ? '&cat='.urlencode($cat) : '' ?>" class="filter-tab <?= $tab==='all'?'active':'' ?>">All Books</a>
    <a href="?tab=reading<?= $q ? '&q='.urlencode($q) : '' ?>" class="filter-tab <?= $tab==='reading'?'active':'' ?>">Currently Reading</a>
    <a href="?tab=completed<?= $q ? '&q='.urlencode($q) : '' ?>" class="filter-tab <?= $tab==='completed'?'active':'' ?>">Completed</a>
    <a href="?tab=favorites<?= $q ? '&q='.urlencode($q) : '' ?>" class="filter-tab <?= $tab==='favorites'?'active':'' ?>">❤️ Favorites</a>
</div>

<!-- Category Filter -->
<div class="filter-tabs" style="margin-bottom:24px;">
    <a href="?tab=<?= $tab ?><?= $q ? '&q='.urlencode($q) : '' ?>" class="filter-tab <?= !$cat?'active':'' ?>">Semua Kategori</a>
    <?php foreach ($cats as $c): ?>
    <a href="?cat=<?= urlencode($c['slug']) ?>&tab=<?= $tab ?><?= $q ? '&q='.urlencode($q) : '' ?>" class="filter-tab <?= $cat===$c['slug']?'active':'' ?>"><?= sanitize($c['name']) ?></a>
    <?php endforeach; ?>
</div>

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
    <div class="empty-icon">🔍</div>
    <h3>Tidak ada buku ditemukan</h3>
    <p>Coba kata kunci atau filter yang berbeda.</p>
</div>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
