<?php
require_once '../config.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM peminjaman WHERE id=? AND user_id=? AND status='aktif'");
$stmt->bind_param('ii', $id, $user_id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();

if ($p) {
    $baru = date('Y-m-d', strtotime($p['jatuh_tempo'] . ' +' . LAMA_PINJAM . ' days'));
    $stmt2 = $conn->prepare("UPDATE peminjaman SET jatuh_tempo=? WHERE id=?");
    $stmt2->bind_param('si', $baru, $id);
    $stmt2->execute();
}

header('Location: ' . BASE_URL . 'riwayat.php?tab=aktif');
exit;
