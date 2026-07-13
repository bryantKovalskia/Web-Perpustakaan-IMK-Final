<?php
require_once 'config.php';
require_login();
if (is_admin()) { header('Location: ' . BASE_URL . 'admin/dashboard.php'); exit; }

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$total = $conn->query("SELECT COUNT(*) c FROM peminjaman WHERE user_id=$user_id")->fetch_assoc()['c'];
$aktif = $conn->query("SELECT COUNT(*) c FROM peminjaman WHERE user_id=$user_id AND status='aktif'")->fetch_assoc()['c'];
$terlambat = $conn->query("SELECT COUNT(*) c FROM peminjaman WHERE user_id=$user_id AND status='terlambat'")->fetch_assoc()['c'];

// Handle update profil
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profil'])) {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $telp = trim($_POST['no_telepon']);
    $foto = $user['foto'];

    if (!empty($_FILES['foto']['name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $fname = 'foto_' . $user_id . '_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['foto']['tmp_name'], __DIR__ . '/uploads/photos/' . $fname);
        $foto = $fname;
    }

    $stmt2 = $conn->prepare("UPDATE users SET nama=?, email=?, no_telepon=?, foto=? WHERE id=?");
    $stmt2->bind_param('ssssi', $nama, $email, $telp, $foto, $user_id);
    $stmt2->execute();
    $_SESSION['nama'] = $nama;
    $_SESSION['foto'] = $foto;
    $msg = 'Profil berhasil diperbarui.';
    $user['nama'] = $nama; $user['email'] = $email; $user['no_telepon'] = $telp; $user['foto'] = $foto;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ganti_password'])) {
    $lama = $_POST['password_lama'];
    $baru = $_POST['password_baru'];
    if ($lama === $user['password']) {
        $stmt3 = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt3->bind_param('si', $baru, $user_id);
        $stmt3->execute();
        $msg = 'Password berhasil diubah.';
    } else {
        $msg = 'Password lama salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil Saya - Perpustakaan Digital</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/style.css">
</head>
<body>
<div class="app">
  <div class="topbar"><h1>PROFIL SAYA</h1></div>
  <div class="content">
    <?php if ($msg): ?><div class="alert alert-success"><?= h($msg) ?></div><?php endif; ?>

    <div class="profile-head">
      <?php if ($user['foto']): ?>
        <img class="avatar" src="<?= BASE_URL . 'uploads/photos/' . h($user['foto']) ?>">
      <?php else: ?>
        <div class="avatar">👤</div>
      <?php endif; ?>
      <h3 style="margin:4px 0;"><?= h($user['nama']) ?></h3>
      <p class="link-muted" style="margin:0;">No. Anggota: <?= h($user['no_anggota']) ?></p>
      <button class="btn btn-outline mt10" onclick="document.getElementById('editProfil').style.display='flex'">✎ Edit Profil</button>
    </div>

    <div class="section-title">Statistik Peminjaman</div>
    <div class="card">
      <div class="stat-row">
        <div><span><?= $total ?></span><small>Total Pinjam</small></div>
        <div><span><?= $aktif ?></span><small>Aktif</small></div>
        <div><span style="color:#ef4444;"><?= $terlambat ?></span><small>Terlambat</small></div>
      </div>
    </div>

    <div class="section-title">Informasi Akun</div>
    <div class="card menu-list" style="padding:6px 16px;">
      <div class="menu-item"><span>Email</span><span class="muted"><?= h($user['email']) ?></span></div>
      <div class="menu-item"><span>No. Telepon</span><span class="muted"><?= h($user['no_telepon'] ?: '-') ?></span></div>
      <a href="javascript:void(0)" onclick="document.getElementById('gantiPass').style.display='flex'" class="menu-item"><span>Ganti Password</span><span>›</span></a>
    </div>

    <div class="section-title">Lainnya</div>
    <div class="card menu-list" style="padding:6px 16px;">
      <div class="menu-item"><span>Notifikasi</span><div class="switch on" id="notifSwitch" onclick="this.classList.toggle('on')"></div></div>
      <a href="#" class="menu-item"><span>Bantuan / FAQ</span><span>›</span></a>
    </div>

    <a href="<?= BASE_URL ?>logout.php" class="btn btn-red btn-block text-center mt20">Keluar</a>
  </div>
  <?php include 'includes/nav_member.php'; ?>
</div>

<!-- Popup Edit Profil -->
<div class="modal-overlay" id="editProfil" style="display:none;">
  <div class="modal-box" style="text-align:left;">
    <div class="modal-title text-center">EDIT PROFIL</div>
    <form method="POST" enctype="multipart/form-data">
      <div class="field"><label>Foto</label><input type="file" name="foto" accept="image/*"></div>
      <div class="field"><label>Nama</label><input type="text" name="nama" value="<?= h($user['nama']) ?>" required></div>
      <div class="field"><label>Email</label><input type="email" name="email" value="<?= h($user['email']) ?>" required></div>
      <div class="field"><label>No. Telepon</label><input type="text" name="no_telepon" value="<?= h($user['no_telepon']) ?>"></div>
      <div class="modal-actions">
        <button type="button" class="btn btn-outline" onclick="document.getElementById('editProfil').style.display='none'">Batal</button>
        <button type="submit" name="update_profil" class="btn btn-green">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Popup Ganti Password -->
<div class="modal-overlay" id="gantiPass" style="display:none;">
  <div class="modal-box" style="text-align:left;">
    <div class="modal-title text-center">GANTI PASSWORD</div>
    <form method="POST">
      <div class="field"><label>Password Lama</label><input type="password" name="password_lama" required></div>
      <div class="field"><label>Password Baru</label><input type="password" name="password_baru" required></div>
      <div class="modal-actions">
        <button type="button" class="btn btn-outline" onclick="document.getElementById('gantiPass').style.display='none'">Batal</button>
        <button type="submit" name="ganti_password" class="btn btn-green">Simpan</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>
