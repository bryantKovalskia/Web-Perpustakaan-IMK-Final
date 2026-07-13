<?php
require_once '../config.php';
require_admin();

$uid = (int)($_GET['uid'] ?? 0);
$stmt = $conn->prepare("UPDATE peminjaman SET denda_dibayar=1 WHERE user_id=? AND status='terlambat'");
$stmt->bind_param('i', $uid);
$stmt->execute();

header('Location: ' . BASE_URL . 'admin/kelola_anggota.php');
exit;
