<?php
$pageTitle = 'Kelola Buku';
require_once dirname(__DIR__) . '/includes/admin_header.php';
$db = getDB();
$cats = $db->query("SELECT * FROM categories ORDER BY name")->fetchAll();

// DELETE
if (isset($_GET['delete'])) {
    $db->prepare("DELETE FROM books WHERE id = ?")->execute([(int)$_GET['delete']]);
    flash('Buku berhasil dihapus.');
    redirect(ADMIN_URL . '/pages/books.php');
}

// SAVE (add/edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = (int)($_POST['id'] ?? 0);
    $title    = trim($_POST['title'] ?? '');
    $author   = trim($_POST['author'] ?? '');
    $catId    = (int)($_POST['category_id'] ?? 0) ?: null;
    $cover    = trim($_POST['cover_image'] ?? '');
    $desc     = trim($_POST['description'] ?? '');
    $year     = (int)($_POST['year'] ?? 0) ?: null;
    $pages    = (int)($_POST['pages'] ?? 0) ?: null;
    $rating   = (float)($_POST['rating'] ?? 0);
    $featured = isset($_POST['is_featured']) ? 1 : 0;

    if (!$title || !$author) {
        flash('Judul dan penulis wajib diisi.', 'error');
    } else {
        if ($id) {
            $db->prepare("UPDATE books SET title=?,author=?,category_id=?,cover_image=?,description=?,year=?,pages=?,rating=?,is_featured=? WHERE id=?")
               ->execute([$title,$author,$catId,$cover,$desc,$year,$pages,$rating,$featured,$id]);
            flash('Buku berhasil diperbarui. ✅');
        } else {
            $db->prepare("INSERT INTO books (title,author,category_id,cover_image,description,year,pages,rating,is_featured) VALUES (?,?,?,?,?,?,?,?,?)")
               ->execute([$title,$author,$catId,$cover,$desc,$year,$pages,$rating,$featured]);
            flash('Buku berhasil ditambahkan. ✅');
        }
        redirect(ADMIN_URL . '/pages/books.php');
    }
}

// Edit mode?
$editing = null;
if (isset($_GET['edit'])) {
    $s = $db->prepare("SELECT * FROM books WHERE id = ?");
    $s->execute([(int)$_GET['edit']]);
    $editing = $s->fetch();
}

$books = $db->query("SELECT b.*, c.name as cat_name, (SELECT COUNT(*) FROM chapters WHERE book_id=b.id) as chap_count FROM books b LEFT JOIN categories c ON c.id=b.category_id ORDER BY b.created_at DESC")->fetchAll();
?>

<div style="display:flex;gap:28px;align-items:flex-start;">

<!-- Form -->
<div style="width:380px;flex-shrink:0;">
    <div class="adm-card">
        <div class="adm-card-header">
            <span class="adm-card-title"><?= $editing ? '✏️ Edit Buku' : '➕ Tambah Buku' ?></span>
            <?php if ($editing): ?><a href="?" class="btn btn-sm btn-outline">+ Baru</a><?php endif; ?>
        </div>
        <div style="padding:20px;">
            <form method="POST">
                <?php if ($editing): ?><input type="hidden" name="id" value="<?= $editing['id'] ?>"><?php endif; ?>
                <div class="form-group">
                    <label class="form-label">Judul Buku *</label>
                    <input type="text" name="title" class="form-input" value="<?= sanitize($editing['title'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Penulis *</label>
                    <input type="text" name="author" class="form-input" value="<?= sanitize($editing['author'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($cats as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= ($editing['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= sanitize($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">URL Cover Image</label>
                    <input type="text" name="cover_image" class="form-input" placeholder="https://..." value="<?= sanitize($editing['cover_image'] ?? '') ?>">
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                    <div class="form-group">
                        <label class="form-label">Tahun</label>
                        <input type="number" name="year" class="form-input" value="<?= $editing['year'] ?? '' ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Halaman</label>
                        <input type="number" name="pages" class="form-input" value="<?= $editing['pages'] ?? '' ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Rating (0-5)</label>
                    <input type="number" name="rating" step="0.1" min="0" max="5" class="form-input" value="<?= $editing['rating'] ?? '0' ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-textarea"><?= sanitize($editing['description'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="checkbox" name="is_featured" <?= ($editing['is_featured'] ?? 0) ? 'checked' : '' ?>> Featured (tampil di home)
                    </label>
                </div>
                <button type="submit" class="btn btn-green" style="width:100%;"><?= $editing ? '💾 Simpan Perubahan' : '➕ Tambah Buku' ?></button>
            </form>
        </div>
    </div>
</div>

<!-- Table -->
<div style="flex:1;min-width:0;">
    <div class="adm-card">
        <div class="adm-card-header">
            <span class="adm-card-title">📚 Daftar Buku (<?= count($books) ?>)</span>
        </div>
        <table class="adm-table">
            <thead>
                <tr><th>Buku</th><th>Kategori</th><th>Chapter</th><th>Rating</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php foreach ($books as $b): ?>
            <tr>
                <td>
                    <div style="display:flex;align-items:center;gap:10px;">
                        <?php if ($b['cover_image']): ?>
                        <img src="<?= sanitize($b['cover_image']) ?>" class="book-thumb">
                        <?php else: ?>
                        <div class="book-thumb-ph">📖</div>
                        <?php endif; ?>
                        <div>
                            <div style="font-weight:600;"><?= sanitize($b['title']) ?></div>
                            <div style="color:var(--text-dim);font-size:0.78rem;"><?= sanitize($b['author']) ?></div>
                        </div>
                    </div>
                </td>
                <td><?php if ($b['cat_name']): ?><span class="badge badge-green"><?= sanitize($b['cat_name']) ?></span><?php endif; ?></td>
                <td><a href="<?= ADMIN_URL ?>/pages/chapters.php?book_id=<?= $b['id'] ?>" class="badge badge-gray"><?= $b['chap_count'] ?> ch</a></td>
                <td><?= $b['rating'] ? '⭐ '.number_format($b['rating'],1) : '—' ?></td>
                <td>
                    <div style="display:flex;gap:6px;">
                        <a href="?edit=<?= $b['id'] ?>" class="btn btn-sm btn-outline">✏️ Edit</a>
                        <a href="<?= ADMIN_URL ?>/pages/chapters.php?book_id=<?= $b['id'] ?>" class="btn btn-sm btn-outline">📄 Chapter</a>
                        <a href="?delete=<?= $b['id'] ?>" class="btn btn-sm btn-red" data-confirm="Hapus buku ini? Semua chapter akan ikut terhapus.">🗑️</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$books): ?>
            <tr><td colspan="5" style="text-align:center;padding:40px;color:var(--text-dim);">Belum ada buku. Tambahkan di form sebelah kiri.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</div>

<?php require_once dirname(__DIR__) . '/includes/admin_footer.php'; ?>
