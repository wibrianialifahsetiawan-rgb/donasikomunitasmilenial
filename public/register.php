<?php
require_once __DIR__ . '/../config/app.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Nama, email, atau password belum memenuhi ketentuan.';
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO users (name,email,password_hash) VALUES (?,?,?)");
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
           redirect_with('/donasikomunitasmilenial/public/login.php', 'success', 'Akun berhasil dibuat. Silakan masuk.');
        } catch (PDOException $e) {
            $error = 'Email sudah terdaftar atau data tidak valid.';
        }
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Daftar — MDD</title><link rel="stylesheet" href="/donasikomunitasmilenial/public/assets/style.css"></head>

<body class="auth-page">
<div class="auth-card">
  <a class="brand" href="/donasikomunitasmilenial/index.php"><span class="brand-mark">MD</span> MDD</a>
  <h1>Buat akun komunitas</h1><p>Daftar sebagai anggota untuk mulai menggunakan poin.</p>
  <?php if (!empty($error)): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label>Nama lengkap<input name="name" required maxlength="120"></label>
    <label>Email<input type="email" name="email" required></label>
    <label>Password<input type="password" name="password" minlength="8" required></label>
    <button class="btn btn-primary btn-block">Daftar</button>
  </form>
  <p class="muted">Sudah punya akun? <a href="/donasikomunitasmilenial/public/login.php">Masuk</a></p>
</div>
</body></html>
