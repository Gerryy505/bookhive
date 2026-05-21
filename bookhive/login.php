<?php
require_once __DIR__ . '/includes/config.php';

if (isLoggedIn()) redirect(SITE_URL . '/index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if (!$email || !$pass) {
        $error = 'Email dan password wajib diisi.';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($pass, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            flash('Selamat datang kembali, ' . $user['name'] . '!');
            redirect(SITE_URL . '/index.php');
        } else {
            $error = 'Email atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — BookHive</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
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
            <h1>Welcome back</h1>
            <p>Login to continue your reading journey</p>

            <?php if ($error): ?>
            <div class="flash flash-error" style="margin-bottom:20px;"><?= sanitize($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Email anda" value="<?= sanitize($_POST['email'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Password anda" required>
                </div>
                <div class="form-row">
                    <label><input type="checkbox" name="remember"> Remember me</label>
                    <a href="#">Forgot password?</a>
                </div>
                <button type="submit" class="btn-block">Login</button>
            </form>

            <div class="auth-footer">
                Belum punya akun? <a href="<?= SITE_URL ?>/register.php">Sign up</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
