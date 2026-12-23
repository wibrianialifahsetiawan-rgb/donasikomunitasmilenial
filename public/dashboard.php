<?php
require_once __DIR__ . '/../config/app.php';
require_login();

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$tx = $pdo->prepare("SELECT t.*, m.name merchant_name FROM transactions t JOIN merchants m ON m.id=t.merchant_id WHERE t.user_id=? ORDER BY t.created_at DESC LIMIT 8");
$tx->execute([$user['id']]);
$transactions = $tx->fetchAll();

$top = $pdo->prepare("SELECT * FROM topups WHERE user_id=? ORDER BY created_at DESC LIMIT 5");
$top->execute([$user['id']]);
$topups = $top->fetchAll();

$wallet = $pdo->query("SELECT balance FROM donation_wallet WHERE id=1")->fetchColumn();
$flash = flash();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard — MDD</title><link rel="stylesheet" href="/donasikomunitasmilenial/public/assets/style.css"></head>
<body>
<header class="navbar"><a class="brand" href="/donasikomunitasmilenial/public/index.php"><span class="brand-mark">MD</span> MDD</a><nav><span>Halo, <?= e($user['name']) ?></span><a href="/donasikomunitasmilenial/public/logout.php">Keluar</a></nav></header>
<main class="container dashboard">
<?php if ($flash): ?><div class="alert <?= e($flash[0]) ?>"><?= e($flash[1]) ?></div><?php endif; ?>
<div class="dash-head"><div><span class="eyebrow">Member Dashboard</span><h1>Dompet komunitas</h1></div><a class="btn btn-primary" href="/donasikomunitasmilenial/public/topup.php">+ Top-Up</a></div>
<div class="stats">
  <div class="stat"><span>Poin tersedia</span><strong><?= number_format((int)$user['points'],0,',','.') ?></strong><small>1 poin = Rp1</small></div>
  <div class="stat"><span>Dompet donasi komunitas</span><strong>Rp <?= number_format((int)$wallet,0,',','.') ?></strong><small>Akumulasi 2% transaksi</small></div>
  <div class="stat"><span>Merchant aktif</span><strong><?= (int)$pdo->query("SELECT COUNT(*) FROM merchants WHERE is_active=1")->fetchColumn() ?></strong><small>Bisa digunakan untuk transaksi</small></div>
</div>
<div class="grid-2">
<section class="panel"><div class="panel-head"><h2>Bayar merchant</h2><a href="/donasikomunitasmilenial/public/pay.php">Buka</a></div><p>Masukkan kode merchant untuk simulasi pembayaran poin.</p><a class="btn btn-primary" href="/donasikomunitasmilenial/public/pay.php">Mulai Pembayaran</a></section>
<section class="panel"><div class="panel-head"><h2>Top-up poin</h2><a href="/donasikomunitasmilenial/public/topup.php">Top-up</a></div><p>Kirim transfer ke rekening resmi lalu unggah bukti untuk diverifikasi bendahara.</p></section>
</div>
<section class="panel"><div class="panel-head"><h2>Transaksi terbaru</h2></div>
<div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Merchant</th><th>Total</th><th>Cashback</th><th>Donasi</th></tr></thead><tbody>
<?php foreach ($transactions as $row): ?><tr><td><?= e($row['created_at']) ?></td><td><?= e($row['merchant_name']) ?></td><td>Rp <?= number_format($row['amount'],0,',','.') ?></td><td>+<?= number_format($row['cashback_amount'],0,',','.') ?></td><td><?= number_format($row['donation_amount'],0,',','.') ?></td></tr>
<?php endforeach; if (!$transactions): ?><tr><td colspan="5" class="muted">Belum ada transaksi.</td></tr><?php endif; ?></tbody></table></div></section>
</main>
<script src="/donasikomunitasmilenial/public/assets/app.js"></script>
</body></html>
