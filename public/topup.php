<?php
require_once __DIR__ . '/../config/app.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf'] ?? '');
    $amount = (int)($_POST['amount'] ?? 0);
    if ($amount < 1000 || $amount > 100000000) {
        $error = 'Nominal top-up harus antara Rp1.000 dan Rp100.000.000.';
    } else {
        $proof = null;
        if (!empty($_FILES['proof']['name']) && $_FILES['proof']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['proof']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp','pdf'];
            if (!in_array($ext, $allowed, true) || $_FILES['proof']['size'] > 3*1024*1024) {
                $error = 'Bukti harus JPG/PNG/WEBP/PDF dan maksimal 3 MB.';
            } else {
                $dir = __DIR__ . '/uploads';
                if (!is_dir($dir)) mkdir($dir, 0755, true);
                $proof = 'uploads/' . bin2hex(random_bytes(16)) . '.' . $ext;
                move_uploaded_file($_FILES['proof']['tmp_name'], __DIR__ . '/' . $proof);
            }
        }
        if (empty($error)) {
            $stmt = $pdo->prepare("INSERT INTO topups(user_id,amount,proof_file) VALUES(?,?,?)");
            $stmt->execute([$_SESSION['user_id'], $amount, $proof]);
            redirect_with('/donasikomunitasmilenial/public/dashboard.php', 'success', 'Pengajuan top-up dikirim. Menunggu verifikasi bendahara.');
        }
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Top-Up — MDD</title><link rel="stylesheet" href="/donasikomunitasmilenial/public/assets/style.css"></head>
<body><header class="navbar"><a class="brand" href="/dashboard.php"><span class="brand-mark">MD</span> MDD</a><nav><a href="/dashboard.php">Dashboard</a></nav></header>
<main class="container narrow"><div class="panel">
<span class="eyebrow">Langkah 1–2</span><h1>Ajukan Top-Up</h1><p>Transfer ke rekening resmi bendahara komunitas, lalu kirim nominal dan bukti transfer.</p>
<div class="bank-card"><span>REKENING DEMO</span><strong>1234 5678 9012</strong><b>Bank Komunitas Digital</b><small>Atas nama: Milenial Digital Donasi</small></div>
<?php if (!empty($error)): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>Nominal transfer<input type="number" name="amount" min="1000" step="1000" placeholder="100000" required></label>
<label>Bukti transfer<input type="file" name="proof" accept=".jpg,.jpeg,.png,.webp,.pdf"></label>
<button class="btn btn-primary btn-block">Kirim Pengajuan</button>
</form></div></main></body></html>
