<?php
require_once 'config.php';
require_login();
if (is_admin()) { header('Location: ' . BASE_URL . 'admin/dashboard.php'); exit; }

$user_id = $_SESSION['user_id'];
$tab = $_GET['tab'] ?? 'aktif'; // aktif (termasuk terlambat), selesai, terlambat

if ($tab === 'selesai') {
    $sql = "SELECT p.*, b.judul, b.pengarang, b.cover FROM peminjaman p JOIN buku b ON p.buku_id=b.id WHERE p.user_id=? AND p.status='selesai' ORDER BY p.tanggal_kembali DESC";
} elseif ($tab === 'terlambat') {
    $sql = "SELECT p.*, b.judul, b.pengarang, b.cover FROM peminjaman p JOIN buku b ON p.buku_id=b.id WHERE p.user_id=? AND p.status='terlambat' ORDER BY p.jatuh_tempo ASC";
} else {
    $tab = 'aktif';
    $sql = "SELECT p.*, b.judul, b.pengarang, b.cover FROM peminjaman p JOIN buku b ON p.buku_id=b.id WHERE p.user_id=? AND p.status IN ('aktif','terlambat') ORDER BY p.jatuh_tempo ASC";
}
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $user_id);
$stmt->execute();
$list = $stmt->get_result();

$aktif_count = $conn->query("SELECT COUNT(*) c FROM peminjaman WHERE user_id=$user_id AND status IN ('aktif','terlambat')")->fetch_assoc()['c'];

// popup triggers
$popup_kembalikan = (int)($_GET['kembalikan'] ?? 0);
$popup_denda = (int)($_GET['bayar_denda'] ?? 0);
$data_popup = null;
if ($popup_kembalikan || $popup_denda) {
    $pid = $popup_kembalikan ?: $popup_denda;
    $stmt3 = $conn->prepare("SELECT p.*, b.judul FROM peminjaman p JOIN buku b ON p.buku_id=b.id WHERE p.id=? AND p.user_id=?");
    $stmt3->bind_param('ii', $pid, $user_id);
    $stmt3->execute();
    $data_popup = $stmt3->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat - Perpustakaan Digital</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/style.css">
</head>
<body>
<div class="app">
  <div class="topbar"><h1>RIWAYAT</h1></div>
  <div class="content">
    <div class="tabs">
      <a href="?tab=aktif" class="<?= $tab==='aktif'?'active':'' ?>">Aktif (<?= $aktif_count ?>)</a>
      <a href="?tab=selesai" class="<?= $tab==='selesai'?'active':'' ?>">Selesai</a>
      <a href="?tab=terlambat" class="<?= $tab==='terlambat'?'active':'' ?>">Terlambat</a>
    </div>

    <?php if ($tab === 'aktif'): ?><div class="section-title" style="margin-top:0;">Sedang Dipinjam</div><?php endif; ?>
    <?php if ($tab === 'selesai'): ?><div class="section-title" style="margin-top:0;">Riwayat Selesai</div><?php endif; ?>

    <?php while ($p = $list->fetch_assoc()): ?>
    <div class="list-item">
      <?php if ($p['cover']): ?>
        <img class="cover-sm" src="<?= BASE_URL . 'uploads/covers/' . h($p['cover']) ?>">
      <?php else: ?>
        <div class="cover-sm">Cover</div>
      <?php endif; ?>
      <div class="info">
        <h4><?= h($p['judul']) ?></h4>
        <p><?= h($p['pengarang']) ?></p>

        <?php if ($p['status'] === 'selesai'): ?>
          <span class="badge badge-green">✓ Selesai</span>
          <p style="margin-top:6px;">Dikembalikan: <?= format_tanggal($p['tanggal_kembali']) ?></p>
        <?php elseif ($p['status'] === 'terlambat'): ?>
          <span class="badge badge-red">⚠ Terlambat!</span>
          <p style="margin-top:6px;">Jatuh tempo: <?= format_tanggal($p['jatuh_tempo']) ?> · Denda: Rp <?= number_format($p['denda'],0,',','.') ?></p>
          <div class="row-actions">
            <a href="?tab=<?= $tab ?>&bayar_denda=<?= $p['id'] ?>" class="btn btn-red">Bayar Denda</a>
            <a href="?tab=<?= $tab ?>&kembalikan=<?= $p['id'] ?>" class="btn btn-outline">Kembalikan</a>
          </div>
        <?php else: ?>
          <span class="badge badge-blue">Aktif</span>
          <p style="margin-top:6px;">Jatuh tempo: <?= format_tanggal($p['jatuh_tempo']) ?></p>
          <div class="row-actions">
            <a href="actions/perpanjang.php?id=<?= $p['id'] ?>" class="btn btn-outline">Perpanjang</a>
            <a href="?tab=<?= $tab ?>&kembalikan=<?= $p['id'] ?>" class="btn btn-green">Kembalikan</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <?php endwhile; ?>
    <?php if ($list->num_rows === 0): ?>
      <p class="link-muted text-center mt20">Tidak ada data peminjaman.</p>
    <?php endif; ?>
  </div>
  <?php include 'includes/nav_member.php'; ?>
</div>

<?php if ($popup_kembalikan && $data_popup): ?>
<div class="modal-overlay">
  <div class="modal-box">
    <div class="modal-icon">↺</div>
    <div class="modal-title">PENGEMBALIAN</div>
    <div class="modal-text">Konfirmasi pengembalian buku "<?= h($data_popup['judul']) ?>"?</div>
    <div class="modal-actions">
      <a href="riwayat.php?tab=<?= $tab ?>" class="btn btn-outline">Batal</a>
      <form action="actions/kembalikan.php" method="POST" style="flex:1;">
        <input type="hidden" name="id" value="<?= $data_popup['id'] ?>">
        <input type="hidden" name="tab" value="<?= $tab ?>">
        <button type="submit" class="btn btn-green btn-block">Konfirmasi</button>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<?php if ($popup_denda && $data_popup): ?>
<div class="modal-overlay">
  <div class="modal-box">
    <div class="modal-icon">🧾</div>
    <div class="modal-title">PEMBAYARAN DENDA</div>
    <div class="modal-amount">Rp <?= number_format($data_popup['denda'],0,',','.') ?></div>
    <div class="modal-text">Konfirmasi pembayaran denda sebesar Rp <?= number_format($data_popup['denda'],0,',','.') ?>?</div>
    <div class="modal-actions">
      <a href="riwayat.php?tab=<?= $tab ?>" class="btn btn-outline">Batal</a>
      <form action="actions/bayar_denda.php" method="POST" style="flex:1;">
        <input type="hidden" name="id" value="<?= $data_popup['id'] ?>">
        <input type="hidden" name="tab" value="<?= $tab ?>">
        <button type="submit" class="btn btn-green btn-block">Konfirmasi</button>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>
</body>
</html>
