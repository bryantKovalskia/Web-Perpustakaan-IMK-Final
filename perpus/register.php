<?php
require_once 'config.php';
if (is_login()) { header('Location: ' . BASE_URL . 'beranda.php'); exit; }

$error = ''; $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $telp = trim($_POST['no_telepon'] ?? '');

    if ($nama === '' || $email === '' || $password === '') {
        $error = 'Semua field wajib diisi.';
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            $error = 'Email sudah terdaftar.';
        } else {
            $res = $conn->query("SELECT COUNT(*) c FROM users WHERE role='anggota'");
            $no = 'ANG' . str_pad($res->fetch_assoc()['c'] + 1, 4, '0', STR_PAD_LEFT);
            $stmt = $conn->prepare("INSERT INTO users (no_anggota, nama, email, password, no_telepon, role, status) VALUES (?,?,?,?,?,'anggota','aktif')");
            $stmt->bind_param('sssss', $no, $nama, $email, $password, $telp);
            $stmt->execute();
            $success = 'Pendaftaran berhasil! Silakan login.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar - Perpustakaan Digital</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/style.css">
</head>
<body>
<div class="auth-wrap">
  <div class="auth-box">
    <div class="auth-title">DAFTAR AKUN</div>
    <?php if ($error): ?><div class="alert alert-error"><?= h($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= h($success) ?></div><?php endif; ?>
    <form method="POST">
      <div class="field"><label>Nama Lengkap</label>
        <input type="text" name="nama" required value="<?= h($_POST['nama'] ?? '') ?>"></div>
      <div class="field"><label>Email</label>
        <input type="email" name="email" required value="<?= h($_POST['email'] ?? '') ?>"></div>
      <div class="field"><label>No. Telepon</label>
        <input type="text" name="no_telepon" value="<?= h($_POST['no_telepon'] ?? '') ?>"></div>
      <div class="field"><label>Password</label>
        <input type="password" name="password" required></div>
      <button type="submit" class="btn btn-primary btn-block">DAFTAR</button>
    </form>
    <div class="text-center mt20">
      <a href="<?= BASE_URL ?>login.php" class="link-muted">Sudah punya akun? <b>Masuk</b></a>
    </div>
  </div>
</div>
</body>
</html>
