<?php
require_once __DIR__ . '/../config/app.php';
require_login();

$userStmt = $pdo->prepare("SELECT points FROM users WHERE id=?");
$userStmt->execute([$_SESSION['user_id']]);
$points = (int)$userStmt->fetchColumn();

$merchants = $pdo->query("SELECT * FROM merchants WHERE is_active=1 ORDER BY name")->fetchAll();
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf($_POST['csrf'] ?? '');
    $merchantCode = trim($_POST['merchant_code'] ?? '');
    $amount = (int)($_POST['amount'] ?? 0);

    $stmt = $pdo->prepare("SELECT * FROM merchants WHERE code=? AND is_active=1");
    $stmt->execute([$merchantCode]);
    $merchant = $stmt->fetch();

    if (!$merchant) $error = 'Kode merchant tidak ditemukan.';
    elseif ($amount < 1000) $error = 'Minimal transaksi Rp1.000.';
    elseif ($amount > $points) $error = 'Poin tidak mencukupi.';
    else {
        $seller = (int)floor($amount * 0.97);
        $cashback = (int)floor($amount * 0.01);
        $donation = $amount - $seller - $cashback;

        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("UPDATE users SET points = points - ? + ? WHERE id=? AND points >= ?");
            $stmt->execute([$amount, $cashback, $_SESSION['user_id'], $amount]);
            if ($stmt->rowCount() !== 1) throw new RuntimeException('Saldo berubah. Coba lagi.');

            $stmt = $pdo->prepare("INSERT INTO transactions(user_id,merchant_id,amount,seller_amount,cashback_amount,donation_amount) VALUES(?,?,?,?,?,?)");
            $stmt->execute([$_SESSION['user_id'], $merchant['id'], $amount, $seller, $cashback, $donation]);

            $stmt = $pdo->prepare("UPDATE donation_wallet SET balance=balance+? WHERE id=1");
            $stmt->execute([$donation]);

            $pdo->commit();
            redirect_with('/donasikomunitasmilenial/public/dashboard.php', 'success', 'Pembayaran berhasil. Cashback dan donasi otomatis dicatat.');
        } catch (Throwable $e) {
            $pdo->rollBack();
            $error = 'Transaksi gagal diproses.';
        }
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Bayar Merchant — MDD</title><link rel="stylesheet" href="/donasikomunitasmilenial/public/assets/style.css"></head>
<body><header class="navbar"><a class="brand" href="/donasikomunitasmilenial/public/dashboard.php"><span class="brand-mark">MD</span> MDD</a><nav><a href="/donasikomunitasmilenial/public/dashboard.php">Dashboard</a></nav></header>
<main class="container narrow"><div class="panel">
<span class="eyebrow">Langkah 3–4</span><h1>Bayar Merchant</h1><div class="balance">Saldo: <strong><?= number_format($points,0,',','.') ?> poin</strong></div>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" id="paymentForm">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>Kode merchant
<select name="merchant_code" required><option value="">Pilih merchant</option><?php foreach($merchants as $m): ?><option value="<?= e($m['code']) ?>"><?= e($m['name']) ?> — <?= e($m['code']) ?></option><?php endforeach; ?></select></label>
<label>Nominal<input id="amount" type="number" name="amount" min="1000" step="1000" required></label>
<div class="split-preview"><div><b>97%</b><span>Penjual</span></div><div><b>1%</b><span>Cashback</span></div><div><b>2%</b><span>Donasi</span></div></div>
<button class="btn btn-primary btn-block">Konfirmasi Pembayaran</button>
</form>
<p class="muted">Untuk produksi, bagian ini sebaiknya diganti dengan QRIS/payment gateway resmi dan webhook server-side.</p>
</div></main>
<script src="/assets/app.js"></script></body></html>
