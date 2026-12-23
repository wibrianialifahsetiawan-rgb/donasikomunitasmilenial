<?php
require_once __DIR__ . '/../config/app.php';
$flash = flash();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Milenial Digital Donasi</title>
  <link rel="stylesheet" href="/donasikomunitasmilenial/public/assets/style.css">
</head>
<body>
<header class="navbar">
  <a class="brand" href="/donasikomunitasmilenial/index.php"><span class="brand-mark">MD</span> Milenial Digital Donasi</a>
  <nav>
    <a href="#cara-kerja">Cara Kerja</a>
    <a href="#transparansi">Transparansi</a>
    <?php if (!empty($_SESSION['user_id'])): ?>
      <a class="btn btn-primary" href="/donasikomunitasmilenial/public/dashboard.php">Dashboard</a>
    <?php else: ?>
      <a href="/login.php">Masuk</a>
      <a class="btn btn-primary" href="/donasikomunitasmilenial/public/register.php">Daftar</a>
    <?php endif; ?>
  </nav>
</header>

<?php if ($flash): ?>
<div class="container"><div class="alert <?= e($flash[0]) ?>"><?= e($flash[1]) ?></div></div>
<?php endif; ?>

<main>
<section class="hero">
  <div class="hero-copy">
    <span class="eyebrow">Sistem poin komunitas • Transparan • Real-time</span>
    <h1>Belanja sekaligus <span>berbagi</span> untuk komunitas.</h1>
    <p>Milenial Digital Donasi menghubungkan anggota komunitas, merchant mitra, dan dompet donasi melalui sistem poin yang mudah dipantau.</p>
    <div class="hero-actions">
      <a class="btn btn-primary btn-lg" href="/register.php">Mulai Sekarang</a>
      <a class="btn btn-outline btn-lg" href="#cara-kerja">Pelajari Cara Kerja</a>
    </div>
    <div class="trust-row">
      <span>✓ Berbasis komunitas</span>
      <span>✓ Pencatatan transaksi</span>
      <span>✓ Laporan terbuka</span>
    </div>
  </div>
  <div class="hero-card">
    <div class="mini-label">Dompet Donasi</div>
    <div class="big-number">2%</div>
    <p>Dari setiap transaksi masuk ke dompet donasi komunitas.</p>
    <div class="progress"><span style="width:72%"></span></div>
    <small>Contoh visual — saldo aktual tersedia di dashboard.</small>
  </div>
</section>

<section id="cara-kerja" class="section">
  <div class="section-heading">
    <span class="eyebrow">Alur penggunaan</span>
    <h2>Empat langkah yang sederhana</h2>
    <p>Flowchart kamu sudah cukup untuk menjelaskan konsep utama. Di website, alurnya dapat diterjemahkan menjadi proses berikut.</p>
  </div>
  <div class="steps">
    <article class="step"><span>01</span><h3>Anggota Top-Up</h3><p>Anggota mengirim transfer ke rekening resmi komunitas dan mengunggah bukti pembayaran.</p></article>
    <article class="step"><span>02</span><h3>Bendahara Verifikasi</h3><p>Bendahara memeriksa bukti dan mengubah saldo terverifikasi menjadi poin. 1 poin = Rp1.</p></article>
    <article class="step"><span>03</span><h3>Bayar di Merchant</h3><p>Anggota memilih merchant mitra dan memasukkan kode pembayaran/QR merchant.</p></article>
    <article class="step"><span>04</span><h3>Transaksi Terbagi</h3><p>Sistem menghitung pembagian transaksi 97% penjual, 1% cashback, dan 2% donasi.</p></article>
  </div>
</section>

<section id="transparansi" class="section section-soft">
  <div class="section-heading">
    <span class="eyebrow">Transparansi</span>
    <h2>Setiap transaksi punya jejak.</h2>
  </div>
  <div class="split-grid">
    <div class="split-card seller"><strong>97%</strong><span>Penjual</span><small>Diterima merchant</small></div>
    <div class="split-card buyer"><strong>1%</strong><span>Pembeli</span><small>Cashback poin</small></div>
    <div class="split-card donation"><strong>2%</strong><span>Dompet Donasi</span><small>Untuk program komunitas</small></div>
  </div>
</section>

<section class="section cta">
  <h2>Bangun ekosistem yang saling memberi.</h2>
  <p>Mulai dari komunitas kecil, catat transaksi dengan rapi, lalu kembangkan secara bertahap.</p>
  <a class="btn btn-primary btn-lg" href="/register.php">Buat Akun</a>
</section>
</main>

<footer class="footer">
  <div><strong>Milenial Digital Donasi</strong><br><span>Platform komunitas berbasis poin.</span></div>
  <span>© <?= date('Y') ?> MDD</span>
</footer>
<script src="/assets/app.js"></script>
</body>
</html>
