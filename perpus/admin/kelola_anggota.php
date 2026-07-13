<?php
require_once '../config.php';
require_admin();

$q = trim($_GET['q'] ?? '');
$where = "WHERE role='anggota'";
if ($q !== '') {
    $qs = $conn->real_escape_string($q);
    $where .= " AND (nama LIKE '%$qs%' OR no_anggota LIKE '%$qs%' OR email LIKE '%$qs%')";
}
$anggota_list = $conn->query("SELECT * FROM users $where ORDER BY id DESC");
$total = $conn->query("SELECT COUNT(*) c FROM users WHERE role='anggota'")->fetch_assoc()['c'];

$edit_data = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
    $stmt->bind_param('i', $eid);
    $stmt->execute();
    $edit_data = $stmt->get_result()->fetch_assoc();
}

function status_pinjam($conn, $uid) {
    $r = $conn->query("SELECT status, denda FROM peminjaman WHERE user_id=$uid AND status IN ('aktif','terlambat') ORDER BY status DESC LIMIT 1");
    return $r->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Anggota - Admin</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/style.css">
</head>
<body>
<div class="admin-shell">
  <?php include '../includes/nav_admin.php'; ?>
  <div class="main">
    <div class="toolbar">
      <h2 style="margin:0;">Kelola Anggota</h2>
      <button class="btn btn-primary" onclick="document.getElementById('formAnggota').style.display='flex'">+ Tambah Anggota</button>
    </div>

    <form class="searchbar" method="GET" style="max-width:400px;">
      <span>🔍</span>
      <input type="text" name="q" placeholder="Cari Nama atau ID Anggota..." value="<?= h($q) ?>">
    </form>

    <div class="section-title" style="margin-top:0;">Daftar Anggota (<?= $total ?>)</div>

    <?php while ($a = $anggota_list->fetch_assoc()):
      $sp = status_pinjam($conn, $a['id']); ?>
    <div class="list-item" style="align-items:center;">
      <?php if ($a['foto']): ?>
        <img class="cover-sm" style="border-radius:50%;width:50px;height:50px;" src="<?= BASE_URL . 'uploads/photos/' . h($a['foto']) ?>">
      <?php else: ?>
        <div class="cover-sm" style="border-radius:50%;width:50px;height:50px;">👤</div>
      <?php endif; ?>
      <div class="info">
        <h4><?= h($a['nama']) ?> &nbsp;
          <span class="badge <?= $a['status']==='aktif'?'badge-green':'badge-red' ?>"><?= $a['status']==='aktif'?'Aktif':'Nonaktif' ?></span>
          <?php if ($sp && $sp['status']==='terlambat'): ?>
            <span class="badge badge-red">TERLAMBAT</span>
          <?php endif; ?>
        </h4>
        <p>No. Anggota: <?= h($a['no_anggota']) ?> · <?= h($a['email']) ?></p>
        <?php if ($sp && $sp['status']==='terlambat'): ?>
          <p style="color:#ff8fa3;">Denda: Rp <?= number_format($sp['denda'],0,',','.') ?></p>
        <?php endif; ?>
        <div class="row-actions">
          <a class="icon-btn edit" href="?edit=<?= $a['id'] ?>">✎ Edit</a>
          <a class="icon-btn danger" href="../actions/hapus_anggota.php?id=<?= $a['id'] ?>" onclick="return confirm('Yakin ingin menghapus anggota ini?')">✕ Hapus</a>
          <?php if ($sp && $sp['status']==='terlambat' && $sp['denda'] > 0): ?>
            <a class="btn btn-red" style="padding:8px 12px;font-size:12px;" href="../actions/bayar_denda_admin.php?uid=<?= $a['id'] ?>" onclick="return confirm('Konfirmasi pembayaran denda anggota ini?')">Bayar Denda</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
    <?php if ($anggota_list->num_rows === 0): ?>
      <p class="link-muted text-center mt20">Belum ada anggota.</p>
    <?php endif; ?>
  </div>
</div>

<!-- Popup Form Tambah/Edit Anggota -->
<div class="modal-overlay" id="formAnggota" style="display:<?= $edit_data ? 'flex' : 'none' ?>;">
  <div class="modal-box" style="text-align:left;max-width:420px;">
    <div class="modal-title text-center"><?= $edit_data ? 'EDIT ANGGOTA' : 'TAMBAH ANGGOTA' ?></div>
    <form method="POST" action="../actions/<?= $edit_data ? 'edit_anggota.php' : 'tambah_anggota.php' ?>">
      <?php if ($edit_data): ?><input type="hidden" name="id" value="<?= $edit_data['id'] ?>"><?php endif; ?>
      <div class="field"><label>Nama</label>
        <input type="text" name="nama" required value="<?= h($edit_data['nama'] ?? '') ?>"></div>
      <div class="field"><label>Email</label>
        <input type="email" name="email" required value="<?= h($edit_data['email'] ?? '') ?>"></div>
      <div class="field"><label>No. Telepon</label>
        <input type="text" name="no_telepon" value="<?= h($edit_data['no_telepon'] ?? '') ?>"></div>
      <div class="field"><label>Password <?= $edit_data ? '(kosongkan jika tidak diubah)' : '' ?></label>
        <input type="text" name="password" <?= $edit_data ? '' : 'required' ?>></div>
      <?php if ($edit_data): ?>
      <div class="field"><label>Status</label>
        <select name="status">
          <option value="aktif" <?= $edit_data['status']==='aktif'?'selected':'' ?>>Aktif</option>
          <option value="nonaktif" <?= $edit_data['status']==='nonaktif'?'selected':'' ?>>Nonaktif</option>
        </select>
      </div>
      <?php endif; ?>
      <div class="modal-actions">
        <a href="kelola_anggota.php" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-green">Simpan</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>
