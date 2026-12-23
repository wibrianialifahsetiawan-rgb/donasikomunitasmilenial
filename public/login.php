<?php
require_once __DIR__ . '/../config/app.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];
        header('Location: ' . ($user['role'] === 'admin' ? '/donasikomunitasmilenial/admin/index.php' : '/donasikomunitasmilenial/public/dashboard.php'));
        exit;
    }
    $error = 'Email atau password salah.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Masuk — MDD</title><link rel="stylesheet" href="/donasikomunitasmilenial/public/assets/style.css"></head>
<body class="auth-page">
<div class="auth-card">
  <a class="brand" href="/index.php"><span class="brand-mark">MD</span> MDD</a>
  <h1>Selamat datang kembali</h1><p>Masuk untuk mengelola poin dan transaksi komunitas.</p>
  <?php if (!empty($error)): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label>Email<input type="email" name="email" required autocomplete="email"></label>
    <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
    <button class="btn btn-primary btn-block">Masuk</button>
  </form>
  <p class="muted">Belum punya akun? <a href="/donasikomunitasmilenial/public/register.php">Daftar</a></p>
</div>
</body></html>
