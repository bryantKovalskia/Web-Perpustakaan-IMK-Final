<?php
require_once '../config.php';
require_login();

$id = (int)($_POST['id'] ?? 0);
$tab = $_POST['tab'] ?? 'aktif';
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM peminjaman WHERE id=? AND user_id=?");
$stmt->bind_param('ii', $id, $user_id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();

if ($p && $p['status'] !== 'selesai') {
    // Jika masih ada denda yang belum dibayar, tidak boleh dikembalikan dulu (opsional aturan bisnis)
    $today = date('Y-m-d');
    $stmt2 = $conn->prepare("UPDATE peminjaman SET status='selesai', tanggal_kembali=? WHERE id=?");
    $stmt2->bind_param('si', $today, $id);
    $stmt2->execute();

    // tambah stok buku & set status tersedia
    $stmt3 = $conn->prepare("UPDATE buku SET stok = stok + 1, status='tersedia' WHERE id=?");
    $stmt3->bind_param('i', $p['buku_id']);
    $stmt3->execute();
}

header('Location: ' . BASE_URL . 'riwayat.php?tab=' . urlencode($tab));
exit;
