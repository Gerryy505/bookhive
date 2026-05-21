<?php
require_once __DIR__ . '/includes/config.php';
requireLogin();
$pageTitle = 'Profile';
$db = getDB();
$user = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $pass = $_POST['new_password'] ?? '';
    if (!$name) { flash('Nama tidak boleh kosong.', 'error'); }
    else {
        if ($pass) {
            $db->prepare("UPDATE users SET name=?,password=? WHERE id=?")->execute([$name, password_hash($pass, PASSWORD_DEFAULT), $user['id']]);
        } else {
            $db->prepare("UPDATE users SET name=? WHERE id=?")->execute([$name, $user['id']]);
        }
        $_SESSION['user_name'] = $name;
        flash('Profil berhasil diperbarui! ✅');
        redirect(SITE_URL . '/profile.php');
    }
}

$stats = [
    'reading' => $db->prepare("SELECT COUNT(*) FROM reading_progress WHERE user_id=? AND progress_percent>0"),
    'completed' => $db->prepare("SELECT COUNT(*) FROM reading_progress WHERE user_id=? AND progress_percent=100"),
    'favorites' => $db->prepare("SELECT COUNT(*) FROM favorites WHERE user_id=?"),
];
$counts = [];
foreach ($stats as $k => $s) { $s->execute([$user['id']]); $counts[$k] = $s->fetchColumn(); }

include __DIR__ . '/includes/header.php';
?>
<div class="page-title">My Profile</div>
<p class="page-sub">Kelola akun dan lihat statistik membaca kamu</p>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;max-width:800px;">
    <!-- Stats -->
    <div style="background:var(--white);border-radius:var(--radius);padding:24px;box-shadow:var(--shadow);">
        <h3 style="font-family:'Lora',serif;margin-bottom:20px;">📊 Statistik Membaca</h3>
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;">
            <div style="text-align:center;padding:16px;background:var(--cream);border-radius:10px;">
                <div style="font-size:1.6rem;font-weight:700;"><?= $counts['reading'] ?></div>
                <div style="font-size:0.75rem;color:var(--text-light);margin-top:3px;">Sedang Dibaca</div>
            </div>
            <div style="text-align:center;padding:16px;background:var(--cream);border-radius:10px;">
                <div style="font-size:1.6rem;font-weight:700;"><?= $counts['completed'] ?></div>
                <div style="font-size:0.75rem;color:var(--text-light);margin-top:3px;">Selesai</div>
            </div>
            <div style="text-align:center;padding:16px;background:var(--cream);border-radius:10px;">
                <div style="font-size:1.6rem;font-weight:700;"><?= $counts['favorites'] ?></div>
                <div style="font-size:0.75rem;color:var(--text-light);margin-top:3px;">Favorit</div>
            </div>
        </div>
    </div>

    <!-- Edit form -->
    <div style="background:var(--white);border-radius:var(--radius);padding:24px;box-shadow:var(--shadow);">
        <h3 style="font-family:'Lora',serif;margin-bottom:20px;">✏️ Edit Profil</h3>
        <form method="POST">
            <div class="form-group"><label>Nama</label>
                <input type="text" name="name" class="form-control" value="<?= sanitize($user['name']) ?>" required></div>
            <div class="form-group"><label>Email</label>
                <input type="email" class="form-control" value="<?= sanitize($user['email']) ?>" disabled style="opacity:0.6;"></div>
            <div class="form-group"><label>Password Baru <small style="color:var(--text-light)">(kosongkan jika tidak ingin ubah)</small></label>
                <input type="password" name="new_password" class="form-control" placeholder="Password baru..."></div>
            <button type="submit" class="btn-primary" style="width:100%;">💾 Simpan</button>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
