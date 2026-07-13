<?php
require_once '../config.php';
require_admin();

$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$telp = trim($_POST['no_telepon'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
$stmt->bind_param('s', $email);
$stmt->execute();
if (!$stmt->get_result()->fetch_assoc() && $nama && $email && $password) {
    $res = $conn->query("SELECT COUNT(*) c FROM users WHERE role='anggota'");
    $no = 'ANG' . str_pad($res->fetch_assoc()['c'] + 1, 4, '0', STR_PAD_LEFT);
    $stmt2 = $conn->prepare("INSERT INTO users (no_anggota, nama, email, password, no_telepon, role, status) VALUES (?,?,?,?,?,'anggota','aktif')");
    $stmt2->bind_param('sssss', $no, $nama, $email, $password, $telp);
    $stmt2->execute();
}

header('Location: ' . BASE_URL . 'admin/kelola_anggota.php');
exit;
