<?php
$pageTitle = 'Kelola Chapter';
require_once dirname(__DIR__) . '/includes/admin_header.php';
$db = getDB();

// Get all books for dropdown
$allBooks = $db->query("SELECT id, title, author FROM books ORDER BY title")->fetchAll();

$bookId = (int)($_GET['book_id'] ?? 0);

// DELETE
if (isset($_GET['delete'])) {
    $db->prepare("DELETE FROM chapters WHERE id = ?")->execute([(int)$_GET['delete']]);
    flash('Chapter berhasil dihapus.');
    redirect(ADMIN_URL . '/pages/chapters.php' . ($bookId ? "?book_id=$bookId" : ''));
}

// SAVE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = (int)($_POST['id'] ?? 0);
    $bId      = (int)($_POST['book_id'] ?? 0);
    $chapNum  = (int)($_POST['chapter_number'] ?? 1);
    $title    = trim($_POST['title'] ?? '');
    $content  = trim($_POST['content'] ?? '');
    $words    = str_word_count(strip_tags($content));

    if (!$bId || !$title || !$content) {
        flash('Buku, judul, dan konten wajib diisi.', 'error');
    } else {
        if ($id) {
            $db->prepare("UPDATE chapters SET book_id=?,chapter_number=?,title=?,content=?,word_count=? WHERE id=?")
               ->execute([$bId, $chapNum, $title, $content, $words, $id]);
            flash('Chapter berhasil diperbarui. ✅');
        } else {
            $db->prepare("INSERT INTO chapters (book_id, chapter_number, title, content, word_count) VALUES (?,?,?,?,?)")
               ->execute([$bId, $chapNum, $title, $content, $words]);
            flash('Chapter berhasil ditambahkan. ✅');
        }
        redirect(ADMIN_URL . '/pages/chapters.php?book_id=' . $bId);
    }
}

// Edit mode?
$editing = null;
if (isset($_GET['edit'])) {
    $s = $db->prepare("SELECT * FROM chapters WHERE id = ?");
    $s->execute([(int)$_GET['edit']]);
    $editing = $s->fetch();
    if ($editing && !$bookId) $bookId = $editing['book_id'];
}

// Get chapters for selected book
$chapters = [];
$selectedBook = null;
if ($bookId) {
    $chapters = $db->prepare("SELECT * FROM chapters WHERE book_id = ? ORDER BY chapter_number ASC");
    $chapters->execute([$bookId]);
    $chapters = $chapters->fetchAll();

    $sb = $db->prepare("SELECT * FROM books WHERE id = ?");
    $sb->execute([$bookId]);
    $selectedBook = $sb->fetch();
}

// Next chapter number suggestion
$nextNum = 1;
if ($bookId && !$editing) {
    $maxNum = $db->prepare("SELECT MAX(chapter_number) FROM chapters WHERE book_id = ?");
    $maxNum->execute([$bookId]);
    $nextNum = ((int)$maxNum->fetchColumn()) + 1;
}
?>

<div class="adm-page-sub">
    <?php if ($selectedBook): ?>
    Mengelola chapter untuk: <strong style="color:var(--green);"><?= sanitize($selectedBook['title']) ?></strong>
    <a href="?" style="margin-left:8px;color:var(--text-dim);font-size:0.82rem;">Ganti buku</a>
    <?php else: ?>
    Pilih buku untuk mengelola chapter-nya
    <?php endif; ?>
</div>

<!-- Book selector (if no book selected) -->
<?php if (!$bookId): ?>
<div class="adm-card" style="max-width:480px;margin-bottom:24px;">
    <div class="adm-card-header"><span class="adm-card-title">Pilih Buku</span></div>
    <div style="padding:20px;">
        <form method="GET">
            <div class="form-group">
                <label class="form-label">Pilih Buku</label>
                <select name="book_id" class="form-select" required>
                    <option value="">-- Pilih Buku --</option>
                    <?php foreach ($allBooks as $b): ?>
                    <option value="<?= $b['id'] ?>"><?= sanitize($b['title']) ?> — <?= sanitize($b['author']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-green">Pilih Buku</button>
        </form>
    </div>
</div>
<?php endif; ?>

<?php if ($bookId): ?>
<div style="display:flex;gap:24px;align-items:flex-start;">

<!-- Form -->
<div style="width:420px;flex-shrink:0;">
    <div class="adm-card">
        <div class="adm-card-header">
            <span class="adm-card-title"><?= $editing ? '✏️ Edit Chapter' : '➕ Tambah Chapter' ?></span>
            <?php if ($editing): ?><a href="?book_id=<?= $bookId ?>" class="btn btn-sm btn-outline">+ Baru</a><?php endif; ?>
        </div>
        <div style="padding:20px;">
            <form method="POST">
                <?php if ($editing): ?><input type="hidden" name="id" value="<?= $editing['id'] ?>"><?php endif; ?>
                <input type="hidden" name="book_id" value="<?= $bookId ?>">

                <div style="display:grid;grid-template-columns:100px 1fr;gap:12px;">
                    <div class="form-group">
                        <label class="form-label">No. Chapter</label>
                        <input type="number" name="chapter_number" class="form-input" value="<?= $editing['chapter_number'] ?? $nextNum ?>" min="1" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Judul Chapter *</label>
                        <input type="text" name="title" class="form-input" value="<?= sanitize($editing['title'] ?? '') ?>" required placeholder="Judul chapter...">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Isi Chapter * <span style="color:var(--text-dim);font-size:0.78rem;text-transform:none;letter-spacing:0">(Pisahkan paragraf dengan baris kosong)</span></label>
                    <textarea name="content" class="form-textarea" style="min-height:320px;" required placeholder="Tulis isi chapter di sini...

Gunakan baris kosong untuk membuat paragraf baru.

Contoh paragraf ketiga..."><?= htmlspecialchars($editing['content'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-green" style="flex:1;"><?= $editing ? '💾 Simpan Perubahan' : '➕ Tambah Chapter' ?></button>
                    <?php if ($editing): ?>
                    <a href="?book_id=<?= $bookId ?>" class="btn btn-outline">Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Chapters Table -->
<div style="flex:1;min-width:0;">
    <div class="adm-card">
        <div class="adm-card-header">
            <span class="adm-card-title">📄 Daftar Chapter (<?= count($chapters) ?>)</span>
        </div>
        <?php if ($chapters): ?>
        <table class="adm-table">
            <thead><tr><th>#</th><th>Judul</th><th>Kata</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($chapters as $ch): ?>
            <tr>
                <td><span class="badge badge-gray">Ch.<?= $ch['chapter_number'] ?></span></td>
                <td style="font-weight:600;"><?= sanitize($ch['title']) ?></td>
                <td style="color:var(--text-dim);font-size:0.82rem;"><?= number_format($ch['word_count']) ?> kata</td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="?book_id=<?= $bookId ?>&edit=<?= $ch['id'] ?>" class="btn btn-sm btn-outline">✏️ Edit</a>
                        <a href="<?= SITE_URL ?>/read.php?chapter=<?= $ch['id'] ?>" target="_blank" class="btn btn-sm btn-outline">👁️</a>
                        <a href="?book_id=<?= $bookId ?>&delete=<?= $ch['id'] ?>" class="btn btn-sm btn-red" data-confirm="Hapus chapter ini?">🗑️</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div style="padding:40px;text-align:center;color:var(--text-dim);">
            Belum ada chapter. Tambahkan di form sebelah kiri.
        </div>
        <?php endif; ?>
    </div>
</div>

</div>
<?php endif; ?>

<?php require_once dirname(__DIR__) . '/includes/admin_footer.php'; ?>
