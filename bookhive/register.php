<?php
require_once __DIR__ . '/includes/config.php';
if (isLoggedIn()) redirect(SITE_URL . '/index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';

    if (!$name || !$email || !$pass) {
        $error = 'Semua field wajib diisi.';
    } elseif ($pass !== $pass2) {
        $error = 'Password tidak cocok.';
    } elseif (strlen($pass) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email sudah terdaftar.';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $db->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)")
               ->execute([$name, $email, $hash]);
            $id = $db->lastInsertId();
            $_SESSION['user_id']   = $id;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_role'] = 'user';
            flash('Akun berhasil dibuat. Selamat membaca!');
            redirect(SITE_URL . '/index.php');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — BookHive</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>
<div class="auth-page">
    <div class="auth-left">
        <div class="auth-brand-icon">📖</div>
        <div class="auth-brand-name">BookHive</div>
        <div class="auth-tagline">Discover · Read · Grow</div>
    </div>
    <div class="auth-right">
        <div class="auth-box">
            <h1>Buat Akun</h1>
            <p>Mulai perjalanan membaca anda</p>
            <?php if ($error): ?><div class="flash flash-error" style="margin-bottom:20px;"><?= sanitize($error) ?></div><?php endif; ?>
            <form method="POST">
                <div class="form-group"><label>Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" placeholder="Nama anda" value="<?= sanitize($_POST['name'] ?? '') ?>" required></div>
                <div class="form-group"><label>Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Email anda" value="<?= sanitize($_POST['email'] ?? '') ?>" required></div>
                <div class="form-group"><label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required></div>
                <div class="form-group"><label>Konfirmasi Password</label>
                    <input type="password" name="password2" class="form-control" placeholder="Ulangi password" required></div>
                <button type="submit" class="btn-block">Daftar Sekarang</button>
            </form>
            <div class="auth-footer">Sudah punya akun? <a href="<?= SITE_URL ?>/login.php">Login</a></div>
        </div>
    </div>
</div>
</body>
</html>
