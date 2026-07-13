<?php
require_once '../config.php';
require_login();

$buku_id = (int)($_POST['buku_id'] ?? 0);
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM buku WHERE id=? AND status='tersedia' AND stok > 0");
$stmt->bind_param('i', $buku_id);
$stmt->execute();
$buku = $stmt->get_result()->fetch_assoc();

if ($buku) {
    $tgl_pinjam = date('Y-m-d');
    $jatuh_tempo = date('Y-m-d', strtotime("+" . LAMA_PINJAM . " days"));

    $stmt2 = $conn->prepare("INSERT INTO peminjaman (user_id, buku_id, tanggal_pinjam, jatuh_tempo, status) VALUES (?,?,?,?,'aktif')");
    $stmt2->bind_param('iiss', $user_id, $buku_id, $tgl_pinjam, $jatuh_tempo);
    $stmt2->execute();

    // kurangi stok, jika stok habis ubah status buku
    $new_stok = $buku['stok'] - 1;
    $new_status = $new_stok <= 0 ? 'dipinjam' : 'tersedia';
    $stmt3 = $conn->prepare("UPDATE buku SET stok=?, status=? WHERE id=?");
    $stmt3->bind_param('isi', $new_stok, $new_status, $buku_id);
    $stmt3->execute();
}

header('Location: ' . BASE_URL . 'riwayat.php');
exit;
