<?php
require_once __DIR__ . '/../config/app.php';
require_admin();

$pending = $pdo->query("SELECT t.*, u.name, u.email FROM topups t JOIN users u ON u.id=t.user_id WHERE t.status='pending' ORDER BY t.created_at ASC")->fetchAll();
$wallet = $pdo->query("SELECT balance FROM donation_wallet WHERE id=1")->fetchColumn();
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin — MDD</title><link rel="stylesheet" href="/donasikomunitasmilenial/public/assets/style.css"></head>
<body><header class="navbar"><a class="brand" href="/donasikomunitasmilenial/index.php"><span class="brand-mark">MD</span> MDD Admin</a><nav><a href="/donasikomunitasmilenial/public/dashboard.php">Member</a><a href="/donasikomunitasmilenial/public/logout.php">Keluar</a></nav></header>
<main class="container dashboard"><div class="dash-head"><div><span class="eyebrow">Bendahara</span><h1>Verifikasi Top-Up</h1></div><div class="admin-balance">Dompet donasi <strong>Rp <?= number_format($wallet,0,',','.') ?></strong></div></div>
<section class="panel"><div class="panel-head"><h2>Menunggu verifikasi</h2><span class="badge"><?= count($pending) ?></span></div>
<div class="table-wrap"><table><thead><tr><th>Anggota</th><th>Nominal</th><th>Bukti</th><th>Tanggal</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($pending as $p): ?><tr>
<td><strong><?= e($p['name']) ?></strong><br><small><?= e($p['email']) ?></small></td>
<td>Rp <?= number_format($p['amount'],0,',','.') ?></td>
<td><?php if($p['proof_file']): ?><a href="/<?= e($p['proof_file']) ?>" target="_blank">Lihat</a><?php else: ?>Tidak ada<?php endif; ?></td>
<td><?= e($p['created_at']) ?></td>
<td class="actions"><form method="post" action="/donasikomunitasmilenial/admin/verify.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button name="action" value="approve" class="btn btn-sm btn-primary">Setujui</button><button name="action" value="reject" class="btn btn-sm btn-danger">Tolak</button></form></td>
</tr><?php endforeach; if(!$pending): ?><tr><td colspan="5" class="muted">Tidak ada pengajuan pending.</td></tr><?php endif; ?></tbody></table></div></section>
</main></body></html>
