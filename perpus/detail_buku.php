<?php
require_once 'config.php';
require_login();
if (is_admin()) { header('Location: ' . BASE_URL . 'admin/dashboard.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT b.*, k.nama_kategori FROM buku b LEFT JOIN kategori k ON b.kategori_id=k.id WHERE b.id=?");
$stmt->bind_param('i', $id);
$stmt->execute();
$buku = $stmt->get_result()->fetch_assoc();
if (!$buku) { die('Buku tidak ditemukan.'); }

// cek apakah user sedang meminjam buku ini
$stmt2 = $conn->prepare("SELECT * FROM peminjaman WHERE buku_id=? AND user_id=? AND status IN ('aktif','terlambat')");
$stmt2->bind_param('ii', $id, $_SESSION['user_id']);
$stmt2->execute();
$sedang_pinjam = $stmt2->get_result()->fetch_assoc();

$show_popup = isset($_GET['pinjam']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= h($buku['judul']) ?> - Perpustakaan Digital</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/style.css">
</head>
<body>
<div class="app">
  <div class="topbar">
    <a class="back" href="javascript:history.back()">‹</a>
    <h1>Detail Buku</h1>
    <span style="width:20px;"></span>
  </div>
  <div class="content">
    <div style="display:flex;justify-content:center;margin-bottom:16px;">
      <?php if ($buku['cover']): ?>
        <img src="<?= BASE_URL . 'uploads/covers/' . h($buku['cover']) ?>" style="width:160px;height:220px;object-fit:cover;border-radius:12px;">
      <?php else: ?>
        <div style="width:160px;height:220px;background:#2a3260;border-radius:12px;display:flex;align-items:center;justify-content:center;color:#8891b8;">[ Cover Buku ]</div>
      <?php endif; ?>
    </div>

    <div class="text-center">
      <h2 style="margin:0 0 4px;"><?= h($buku['judul']) ?></h2>
      <p class="link-muted" style="margin:0 0 10px;"><?= h($buku['pengarang']) ?></p>
      <span class="badge <?= $buku['status']==='tersedia'?'badge-green':'badge-red' ?>">
        ● <?= $buku['status']==='tersedia'?'Tersedia':'Dipinjam' ?>
      </span>
    </div>

    <div class="card mt20">
      <div class="section-title" style="margin-top:0;">Informasi Buku</div>
      <p style="font-size:13px;margin:6px 0;"><b>ISBN:</b> <?= h($buku['isbn'] ?: '-') ?></p>
      <p style="font-size:13px;margin:6px 0;"><b>Kategori:</b> <?= h($buku['nama_kategori'] ?: '-') ?></p>
      <p style="font-size:13px;margin:6px 0;"><b>Tahun:</b> <?= h($buku['tahun'] ?: '-') ?></p>
      <p style="font-size:13px;margin:6px 0;"><b>Stok:</b> <?= (int)$buku['stok'] ?></p>
    </div>

    <div class="card">
      <div class="section-title" style="margin-top:0;">Sinopsis</div>
      <p style="font-size:13px;line-height:1.6;color:#c7cbef;"><?= nl2br(h($buku['sinopsis'] ?: 'Belum ada sinopsis.')) ?></p>
    </div>

    <?php if ($sedang_pinjam): ?>
      <div class="btn btn-muted btn-block text-center">Anda Sedang Meminjam Buku Ini</div>
    <?php elseif ($buku['status'] === 'tersedia'): ?>
      <a href="?id=<?= $id ?>&pinjam=1" class="btn btn-green btn-block text-center">PINJAM SEKARANG</a>
    <?php else: ?>
      <div class="btn btn-muted btn-block text-center" style="opacity:.6;">Stok Tidak Tersedia</div>
    <?php endif; ?>
  </div>
  <?php include 'includes/nav_member.php'; ?>
</div>

<?php if ($show_popup): ?>
<div class="modal-overlay">
  <div class="modal-box">
    <div class="modal-icon">📖</div>
    <div class="modal-title">PINJAM BUKU</div>
    <div class="modal-text">Apakah anda yakin ingin meminjam buku "<?= h($buku['judul']) ?>"?</div>
    <div class="modal-actions">
      <a href="detail_buku.php?id=<?= $id ?>" class="btn btn-outline">Batal</a>
      <form action="actions/pinjam.php" method="POST" style="flex:1;">
        <input type="hidden" name="buku_id" value="<?= $id ?>">
        <button type="submit" class="btn btn-green btn-block">Konfirmasi</button>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>
</body>
</html>
