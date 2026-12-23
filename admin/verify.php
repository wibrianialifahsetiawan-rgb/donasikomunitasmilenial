<?php
require_once __DIR__ . '/../config/app.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: /donasikomunitasmilenial/admin/index.php'); exit; }

verify_csrf($_POST['csrf'] ?? '');
$id = (int)($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';

$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare("SELECT * FROM topups WHERE id=? FOR UPDATE");
    $stmt->execute([$id]);
    $topup = $stmt->fetch();
    if (!$topup || $topup['status'] !== 'pending') throw new RuntimeException('Top-up tidak tersedia.');

    if ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE users SET points=points+? WHERE id=?");
        $stmt->execute([$topup['amount'], $topup['user_id']]);
        $stmt = $pdo->prepare("UPDATE topups SET status='approved', verified_by=?, verified_at=NOW() WHERE id=?");
        $stmt->execute([$_SESSION['user_id'], $id]);
        $message = 'Top-up disetujui dan poin ditambahkan.';
    } elseif ($action === 'reject') {
        $stmt = $pdo->prepare("UPDATE topups SET status='rejected', verified_by=?, verified_at=NOW() WHERE id=?");
        $stmt->execute([$_SESSION['user_id'], $id]);
        $message = 'Top-up ditolak.';
    } else throw new RuntimeException('Aksi tidak valid.');

    $pdo->commit();
    redirect_with('/donasikomunitasmilenial/admin/index.php', 'success', $message);
} catch (Throwable $e) {
    $pdo->rollBack();
    redirect_with('/donasikomunitasmilenial/admin/index.php', 'error', 'Proses verifikasi gagal.');
}
