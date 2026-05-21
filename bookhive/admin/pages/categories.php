<?php
$pageTitle = 'Kategori';
require_once dirname(__DIR__) . '/includes/admin_header.php';
$db = getDB();

if (isset($_GET['delete'])) {
    $db->prepare("DELETE FROM categories WHERE id = ?")->execute([(int)$_GET['delete']]);
    flash('Kategori dihapus.');
    redirect(ADMIN_URL . '/pages/categories.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $color= trim($_POST['color'] ?? '#2d6a4f');
    $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $name));

    if (!$name) { flash('Nama kategori wajib diisi.', 'error'); }
    else {
        if ($id) {
            $db->prepare("UPDATE categories SET name=?,slug=?,description=?,color=? WHERE id=?")->execute([$name,$slug,$desc,$color,$id]);
            flash('Kategori diperbarui. ✅');
        } else {
            $db->prepare("INSERT INTO categories (name,slug,description,color) VALUES (?,?,?,?)")->execute([$name,$slug,$desc,$color]);
            flash('Kategori ditambahkan. ✅');
        }
        redirect(ADMIN_URL . '/pages/categories.php');
    }
}

$editing = null;
if (isset($_GET['edit'])) {
    $s = $db->prepare("SELECT * FROM categories WHERE id=?"); $s->execute([(int)$_GET['edit']]); $editing = $s->fetch();
}

$cats = $db->query("SELECT c.*, COUNT(b.id) as book_count FROM categories c LEFT JOIN books b ON b.category_id=c.id GROUP BY c.id ORDER BY c.name")->fetchAll();
?>

<div style="display:flex;gap:24px;align-items:flex-start;">
<div style="width:340px;flex-shrink:0;">
    <div class="adm-card">
        <div class="adm-card-header">
            <span class="adm-card-title"><?= $editing ? 'Edit Kategori' : '➕ Tambah Kategori' ?></span>
            <?php if ($editing): ?><a href="?" class="btn btn-sm btn-outline">+ Baru</a><?php endif; ?>
        </div>
        <div style="padding:20px;">
            <form method="POST">
                <?php if ($editing): ?><input type="hidden" name="id" value="<?= $editing['id'] ?>"><?php endif; ?>
                <div class="form-group"><label class="form-label">Nama Kategori *</label>
                    <input type="text" name="name" class="form-input" value="<?= sanitize($editing['name'] ?? '') ?>" required></div>
                <div class="form-group"><label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-textarea" style="min-height:80px;"><?= sanitize($editing['description'] ?? '') ?></textarea></div>
                <div class="form-group"><label class="form-label">Warna</label>
                    <input type="color" name="color" value="<?= $editing['color'] ?? '#2d6a4f' ?>" style="width:100%;height:40px;border-radius:8px;border:none;cursor:pointer;background:none;"></div>
                <button type="submit" class="btn btn-green" style="width:100%;"><?= $editing ? '💾 Simpan' : '➕ Tambah' ?></button>
            </form>
        </div>
    </div>
</div>
<div style="flex:1;">
    <div class="adm-card">
        <div class="adm-card-header"><span class="adm-card-title">🏷️ Semua Kategori</span></div>
        <table class="adm-table">
            <thead><tr><th>Nama</th><th>Slug</th><th>Buku</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($cats as $c): ?>
            <tr>
                <td><span class="badge" style="background:<?= $c['color'] ?>22;color:<?= $c['color'] ?>"><?= sanitize($c['name']) ?></span></td>
                <td style="color:var(--text-dim);font-size:0.8rem;"><?= sanitize($c['slug']) ?></td>
                <td><?= $c['book_count'] ?></td>
                <td>
                    <a href="?edit=<?= $c['id'] ?>" class="btn btn-sm btn-outline">✏️ Edit</a>
                    <a href="?delete=<?= $c['id'] ?>" class="btn btn-sm btn-red" data-confirm="Hapus kategori ini?">🗑️</a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</div>

<?php require_once dirname(__DIR__) . '/includes/admin_footer.php'; ?>
