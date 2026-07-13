<?php
require_once '../config.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("DELETE FROM buku WHERE id=?");
$stmt->bind_param('i', $id);
$stmt->execute();

header('Location: ' . BASE_URL . 'admin/kelola_buku.php');
exit;
