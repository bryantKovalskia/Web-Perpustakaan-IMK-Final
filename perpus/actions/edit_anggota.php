<?php
require_once '../config.php';
require_admin();

$id = (int)($_POST['id'] ?? 0);
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$telp = trim($_POST['no_telepon'] ?? '');
$password = $_POST['password'] ?? '';
$status = $_POST['status'] ?? 'aktif';

if ($password !== '') {
    $stmt = $conn->prepare("UPDATE users SET nama=?, email=?, no_telepon=?, password=?, status=? WHERE id=?");
    $stmt->bind_param('sssssi', $nama, $email, $telp, $password, $status, $id);
} else {
    $stmt = $conn->prepare("UPDATE users SET nama=?, email=?, no_telepon=?, status=? WHERE id=?");
    $stmt->bind_param('ssssi', $nama, $email, $telp, $status, $id);
}
$stmt->execute();

header('Location: ' . BASE_URL . 'admin/kelola_anggota.php');
exit;
