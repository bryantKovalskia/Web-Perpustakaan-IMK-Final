<?php
require_once '../config.php';
require_login();

$id = (int)($_POST['id'] ?? 0);
$tab = $_POST['tab'] ?? 'terlambat';
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("UPDATE peminjaman SET denda_dibayar=1 WHERE id=? AND user_id=?");
$stmt->bind_param('ii', $id, $user_id);
$stmt->execute();

header('Location: ' . BASE_URL . 'riwayat.php?tab=' . urlencode($tab));
exit;
