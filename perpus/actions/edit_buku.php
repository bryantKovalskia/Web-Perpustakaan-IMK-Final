<?php
require_once '../config.php';
require_admin();

$id = (int)($_POST['id'] ?? 0);
$judul = trim($_POST['judul'] ?? '');
$pengarang = trim($_POST['pengarang'] ?? '');
$isbn = trim($_POST['isbn'] ?? '');
$kategori_id = $_POST['kategori_id'] !== '' ? (int)$_POST['kategori_id'] : null;
$tahun = $_POST['tahun'] !== '' ? (int)$_POST['tahun'] : null;
$stok = (int)($_POST['stok'] ?? 1);
$sinopsis = trim($_POST['sinopsis'] ?? '');
$status = $stok > 0 ? 'tersedia' : 'dipinjam';

$stmt = $conn->prepare("SELECT cover FROM buku WHERE id=?");
$stmt->bind_param('i', $id);
$stmt->execute();
$old = $stmt->get_result()->fetch_assoc();
$cover = $old['cover'] ?? null;

if (!empty($_FILES['cover']['name'])) {
    $ext = pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION);
    $cover = 'buku_' . time() . '_' . rand(100,999) . '.' . $ext;
    move_uploaded_file($_FILES['cover']['tmp_name'], __DIR__ . '/../uploads/covers/' . $cover);
}

$stmt2 = $conn->prepare("UPDATE buku SET judul=?, pengarang=?, isbn=?, kategori_id=?, tahun=?, sinopsis=?, cover=?, stok=?, status=? WHERE id=?");
$stmt2->bind_param('sssiissisi', $judul, $pengarang, $isbn, $kategori_id, $tahun, $sinopsis, $cover, $stok, $status, $id);
$stmt2->execute();

header('Location: ' . BASE_URL . 'admin/kelola_buku.php');
exit;
