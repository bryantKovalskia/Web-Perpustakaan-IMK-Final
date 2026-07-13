<?php
require_once '../config.php';
require_admin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("DELETE FROM users WHERE id=? AND role='anggota'");
$stmt->bind_param('i', $id);
$stmt->execute();

header('Location: ' . BASE_URL . 'admin/kelola_anggota.php');
exit;
