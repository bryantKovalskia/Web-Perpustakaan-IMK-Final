<?php
require_once '../config.php';
require_admin();

$judul = trim($_POST['judul'] ?? '');
$pengarang = trim($_POST['pengarang'] ?? '');
$isbn = trim($_POST['isbn'] ?? '');
$kategori_id = $_POST['kategori_id'] !== '' ? (int)$_POST['kategori_id'] : null;
$tahun = $_POST['tahun'] !== '' ? (int)$_POST['tahun'] : null;
$stok = (int)($_POST['stok'] ?? 1);
$sinopsis = trim($_POST['sinopsis'] ?? '');
$status = $stok > 0 ? 'tersedia' : 'dipinjam';

$cover = null;
if (!empty($_FILES['cover']['name'])) {
    $ext = pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION);
    $cover = 'buku_' . time() . '_' . rand(100,999) . '.' . $ext;
    move_uploaded_file($_FILES['cover']['tmp_name'], __DIR__ . '/../uploads/covers/' . $cover);
}

$stmt = $conn->prepare("INSERT INTO buku (judul, pengarang, isbn, kategori_id, tahun, sinopsis, cover, stok, status) VALUES (?,?,?,?,?,?,?,?,?)");
$stmt->bind_param('sssiissis', $judul, $pengarang, $isbn, $kategori_id, $tahun, $sinopsis, $cover, $stok, $status);
$stmt->execute();

header('Location: ' . BASE_URL . 'admin/kelola_buku.php');
exit;
