<?php
require_once '../config.php';
require_admin();

$q = trim($_GET['q'] ?? '');
$where = '';
if ($q !== '') {
    $qs = $conn->real_escape_string($q);
    $where = "WHERE judul LIKE '%$qs%' OR pengarang LIKE '%$qs%' OR isbn LIKE '%$qs%'";
}
$buku_list = $conn->query("SELECT b.*, k.nama_kategori FROM buku b LEFT JOIN kategori k ON b.kategori_id=k.id $where ORDER BY b.id DESC");
$total = $conn->query("SELECT COUNT(*) c FROM buku")->fetch_assoc()['c'];
$kategori = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori");

$edit_data = null;
if (isset($_GET['edit'])) {
    $eid = (int)$_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM buku WHERE id=?");
    $stmt->bind_param('i', $eid);
    $stmt->execute();
    $edit_data = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Buku - Admin</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/style.css">
</head>
<body>
<div class="admin-shell">
  <?php include '../includes/nav_admin.php'; ?>
  <div class="main">
    <div class="toolbar">
      <h2 style="margin:0;">Kelola Buku</h2>
      <button class="btn btn-primary" onclick="document.getElementById('formBuku').style.display='flex'">+ Tambah Buku</button>
    </div>

    <form class="searchbar" method="GET" style="max-width:400px;">
      <span>🔍</span>
      <input type="text" name="q" placeholder="Cari data buku..." value="<?= h($q) ?>">
    </form>

    <div class="section-title" style="margin-top:0;">Daftar Buku (<?= $total ?>)</div>
    <div class="table-wrap">
      <table>
        <tr><th>Cover</th><th>Judul</th><th>Pengarang</th><th>Kategori</th><th>Stok</th><th>Status</th><th>Aksi</th></tr>
        <?php while ($b = $buku_list->fetch_assoc()): ?>
        <tr>
          <td>
            <?php if ($b['cover']): ?>
              <img src="<?= BASE_URL . 'uploads/covers/' . h($b['cover']) ?>" style="width:36px;height:50px;object-fit:cover;border-radius:4px;">
            <?php else: ?>
              <div style="width:36px;height:50px;background:#2a3260;border-radius:4px;"></div>
            <?php endif; ?>
          </td>
          <td><?= h($b['judul']) ?></td>
          <td><?= h($b['pengarang']) ?></td>
          <td><?= h($b['nama_kategori'] ?: '-') ?></td>
          <td><?= (int)$b['stok'] ?></td>
          <td><span class="badge <?= $b['status']==='tersedia'?'badge-green':'badge-red' ?>"><?= $b['status']==='tersedia'?'Tersedia':'Dipinjam' ?></span></td>
          <td>
            <a class="icon-btn edit" href="?edit=<?= $b['id'] ?>">✎ Edit</a>
            <a class="icon-btn danger" href="../actions/hapus_buku.php?id=<?= $b['id'] ?>" onclick="return confirm('Yakin ingin menghapus buku ini?')">✕ Hapus</a>
          </td>
        </tr>
        <?php endwhile; ?>
        <?php if ($buku_list->num_rows === 0): ?>
          <tr><td colspan="7" style="text-align:center;color:#8891b8;">Belum ada data buku.</td></tr>
        <?php endif; ?>
      </table>
    </div>
  </div>
</div>

<!-- Popup Form Tambah/Edit Buku -->
<div class="modal-overlay" id="formBuku" style="display:<?= $edit_data ? 'flex' : 'none' ?>;">
  <div class="modal-box" style="text-align:left;max-width:520px;">
    <div class="modal-title text-center"><?= $edit_data ? 'EDIT BUKU' : 'FORM TAMBAH BUKU' ?></div>
    <form method="POST" action="../actions/<?= $edit_data ? 'edit_buku.php' : 'tambah_buku.php' ?>" enctype="multipart/form-data">
      <?php if ($edit_data): ?><input type="hidden" name="id" value="<?= $edit_data['id'] ?>"><?php endif; ?>
      <div class="form-grid">
        <div class="field full"><label>Judul Buku</label>
          <input type="text" name="judul" required value="<?= h($edit_data['judul'] ?? '') ?>"></div>
        <div class="field"><label>Pengarang</label>
          <input type="text" name="pengarang" required value="<?= h($edit_data['pengarang'] ?? '') ?>"></div>
        <div class="field"><label>ISBN</label>
          <input type="text" name="isbn" value="<?= h($edit_data['isbn'] ?? '') ?>"></div>
        <div class="field"><label>Kategori</label>
          <select name="kategori_id">
            <option value="">-- Pilih --</option>
            <?php $kategori->data_seek(0); while ($k = $kategori->fetch_assoc()): ?>
              <option value="<?= $k['id'] ?>" <?= (isset($edit_data['kategori_id']) && $edit_data['kategori_id']==$k['id'])?'selected':'' ?>><?= h($k['nama_kategori']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="field"><label>Tahun</label>
          <input type="number" name="tahun" min="1900" max="2100" value="<?= h($edit_data['tahun'] ?? '') ?>"></div>
        <div class="field"><label>Stok</label>
          <input type="number" name="stok" min="0" value="<?= h($edit_data['stok'] ?? 1) ?>"></div>
        <div class="field"><label>Cover Buku</label>
          <input type="file" name="cover" accept="image/*"></div>
        <div class="field full"><label>Sinopsis</label>
          <textarea name="sinopsis" rows="3"><?= h($edit_data['sinopsis'] ?? '') ?></textarea></div>
      </div>
      <div class="modal-actions">
        <a href="kelola_buku.php" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-green">Simpan</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>
