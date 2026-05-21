<?php
$pageTitle = 'Users';
require_once dirname(__DIR__) . '/includes/admin_header.php';
$db = getDB();

// Toggle role
if (isset($_GET['toggle_role'])) {
    $uid = (int)$_GET['toggle_role'];
    $cur = $db->prepare("SELECT role FROM users WHERE id=?"); $cur->execute([$uid]); $cur = $cur->fetchColumn();
    $newRole = $cur === 'admin' ? 'user' : 'admin';
    $db->prepare("UPDATE users SET role=? WHERE id=?")->execute([$newRole, $uid]);
    flash("Role user diubah menjadi $newRole.");
    redirect(ADMIN_URL . '/pages/users.php');
}

// Delete
if (isset($_GET['delete'])) {
    $uid = (int)$_GET['delete'];
    if ($uid == $_SESSION['user_id']) { flash('Tidak bisa menghapus diri sendiri.', 'error'); }
    else { $db->prepare("DELETE FROM users WHERE id=?")->execute([$uid]); flash('User dihapus.'); }
    redirect(ADMIN_URL . '/pages/users.php');
}

$users = $db->query("SELECT u.*, (SELECT COUNT(*) FROM reading_progress WHERE user_id=u.id) as books_read, (SELECT COUNT(*) FROM favorites WHERE user_id=u.id) as fav_count FROM users u ORDER BY u.created_at DESC")->fetchAll();
?>

<div class="adm-card">
    <div class="adm-card-header">
        <span class="adm-card-title">👥 Semua Users (<?= count($users) ?>)</span>
    </div>
    <table class="adm-table">
        <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Buku Dibaca</th><th>Favorit</th><th>Bergabung</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
        <tr>
            <td style="font-weight:600;"><?= sanitize($u['name']) ?></td>
            <td style="color:var(--text-dim);font-size:0.85rem;"><?= sanitize($u['email']) ?></td>
            <td><span class="badge <?= $u['role']==='admin'?'badge-accent':'badge-gray' ?>"><?= $u['role'] ?></span></td>
            <td><?= $u['books_read'] ?></td>
            <td><?= $u['fav_count'] ?></td>
            <td style="color:var(--text-dim);font-size:0.8rem;"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
            <td>
                <a href="?toggle_role=<?= $u['id'] ?>" class="btn btn-sm btn-outline" data-confirm="Ubah role user ini?">
                    <?= $u['role']==='admin' ? '⬇️ Jadikan User' : '⬆️ Jadikan Admin' ?>
                </a>
                <?php if ($u['id'] != $_SESSION['user_id']): ?>
                <a href="?delete=<?= $u['id'] ?>" class="btn btn-sm btn-red" data-confirm="Hapus user ini?">🗑️</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once dirname(__DIR__) . '/includes/admin_footer.php'; ?>
