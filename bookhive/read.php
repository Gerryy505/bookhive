<?php
require_once __DIR__ . '/includes/config.php';
requireLogin();
$db = getDB();

$chapId = (int)($_GET['chapter'] ?? 0);
if (!$chapId) redirect(SITE_URL . '/library.php');

$stmt = $db->prepare("SELECT ch.*, b.id as book_id, b.title as book_title FROM chapters ch JOIN books b ON b.id = ch.book_id WHERE ch.id = ?");
$stmt->execute([$chapId]);
$chapter = $stmt->fetch();
if (!$chapter) redirect(SITE_URL . '/library.php');

$pageTitle = $chapter['title'];
$bookId    = $chapter['book_id'];
$userId    = $_SESSION['user_id'];

// Prev / Next
$prev = $db->prepare("SELECT id FROM chapters WHERE book_id = ? AND chapter_number < ? ORDER BY chapter_number DESC LIMIT 1");
$prev->execute([$bookId, $chapter['chapter_number']]);
$prevChap = $prev->fetch();

$next = $db->prepare("SELECT id FROM chapters WHERE book_id = ? AND chapter_number > ? ORDER BY chapter_number ASC LIMIT 1");
$next->execute([$bookId, $chapter['chapter_number']]);
$nextChap = $next->fetch();

// Total chapters for progress calc
$totalChaps = $db->prepare("SELECT COUNT(*) FROM chapters WHERE book_id = ?");
$totalChaps->execute([$bookId]);
$total = $totalChaps->fetchColumn();

$progress = $nextChap ? (int)(($chapter['chapter_number'] / $total) * 100) : 100;

// Save progress
$db->prepare("INSERT INTO reading_progress (user_id, book_id, chapter_id, progress_percent)
    VALUES (?,?,?,?)
    ON DUPLICATE KEY UPDATE chapter_id = VALUES(chapter_id), progress_percent = VALUES(progress_percent), last_read = NOW()")
   ->execute([$userId, $bookId, $chapId, $progress]);

include __DIR__ . '/includes/header.php';
?>

<div class="reader-wrap">
    <!-- Nav bar -->
    <div class="reader-nav">
        <a href="<?= SITE_URL ?>/book.php?id=<?= $bookId ?>" class="back-link" style="margin:0;">← <?= sanitize($chapter['book_title']) ?></a>
        <div class="reader-title">Chapter <?= $chapter['chapter_number'] ?>: <?= sanitize($chapter['title']) ?></div>
        <div style="font-size:0.8rem;color:var(--text-light);"><?= $progress ?>% selesai</div>
    </div>

    <!-- Progress bar -->
    <div class="progress-bar-wrap" style="margin-bottom:24px;height:6px;">
        <div class="progress-bar" style="width:<?= $progress ?>%"></div>
    </div>

    <!-- Content -->
    <div class="reader-content">
        <?php
        $content = $chapter['content'];
        $paragraphs = array_filter(explode("\n\n", $content));
        foreach ($paragraphs as $p):
            $p = trim($p);
            if ($p):
        ?>
        <p><?= nl2br(sanitize($p)) ?></p>
        <?php endif; endforeach; ?>
    </div>

    <!-- Chapter navigation -->
    <div class="chapter-nav">
        <?php if ($prevChap): ?>
        <a href="?chapter=<?= $prevChap['id'] ?>" class="btn-secondary">← Chapter Sebelumnya</a>
        <?php else: ?>
        <span></span>
        <?php endif; ?>

        <?php if ($nextChap): ?>
        <a href="?chapter=<?= $nextChap['id'] ?>" class="btn-primary">Chapter Berikutnya →</a>
        <?php else: ?>
        <a href="<?= SITE_URL ?>/book.php?id=<?= $bookId ?>" class="btn-primary">✅ Selesai! Kembali</a>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
