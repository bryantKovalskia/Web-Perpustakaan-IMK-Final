<?php
require_once '../config.php';
require_admin();

$total_buku = $conn->query("SELECT SUM(stok) c FROM buku")->fetch_assoc()['c'] ?? 0;
$total_dipinjam = $conn->query("SELECT COUNT(*) c FROM peminjaman WHERE status IN ('aktif','terlambat')")->fetch_assoc()['c'];
$total_anggota = $conn->query("SELECT COUNT(*) c FROM users WHERE role='anggota'")->fetch_assoc()['c'];
$total_terlambat = $conn->query("SELECT COUNT(*) c FROM peminjaman WHERE status='terlambat'")->fetch_assoc()['c'];

// data grafik 7 hari terakhir
$labels = []; $data = [];
for ($i = 6; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i days"));
    $labels[] = date('d/m', strtotime($tgl));
    $c = $conn->query("SELECT COUNT(*) c FROM peminjaman WHERE tanggal_pinjam='$tgl'")->fetch_assoc()['c'];
    $data[] = (int)$c;
}
$max = max(1, max($data));

$keterlambatan = $conn->query("
  SELECT p.*, b.judul, u.nama, DATEDIFF(CURDATE(), p.jatuh_tempo) telat
  FROM peminjaman p
  JOIN buku b ON p.buku_id=b.id
  JOIN users u ON p.user_id=u.id
  WHERE p.status='terlambat'
  ORDER BY telat DESC LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - Perpustakaan Digital</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/style.css">
</head>
<body>
<div class="admin-shell">
  <?php include '../includes/nav_admin.php'; ?>
  <div class="main">
    <h2>Ringkasan</h2>
    <div class="stats-grid">
      <div class="stat-card"><span><?= $total_buku ?></span><small>Total Buku</small></div>
      <div class="stat-card"><span><?= $total_dipinjam ?></span><small>Sedang Dipinjam</small></div>
      <div class="stat-card"><span><?= $total_anggota ?></span><small>Total Anggota</small></div>
      <div class="stat-card"><span style="color:#ef4444;"><?= $total_terlambat ?></span><small>Terlambat</small></div>
    </div>

    <div class="section-title" style="margin-top:0;">Aktivitas Peminjaman (7 Hari Terakhir)</div>
    <div class="card" style="padding:24px;">
      <div style="display:flex;align-items:flex-end;gap:16px;height:160px;">
        <?php foreach ($data as $i => $v):
          $h = $max > 0 ? ($v / $max) * 130 : 0; ?>
          <div style="flex:1;display:flex;flex-direction:column;align-items:center;">
            <div style="font-size:11px;color:#8891b8;margin-bottom:4px;"><?= $v ?></div>
            <div style="width:100%;background:#3d5afe;border-radius:6px 6px 0 0;height:<?= $h ?>px;min-height:2px;"></div>
            <div style="font-size:11px;color:#8891b8;margin-top:6px;"><?= $labels[$i] ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="section-title">⚠ Keterlambatan</div>
    <div class="table-wrap">
      <table>
        <tr><th>Anggota</th><th>Buku</th><th>Jatuh Tempo</th><th>Telat</th><th>Denda</th></tr>
        <?php if ($keterlambatan->num_rows === 0): ?>
          <tr><td colspan="5" style="text-align:center;color:#8891b8;">Tidak ada keterlambatan</td></tr>
        <?php endif; ?>
        <?php while ($k = $keterlambatan->fetch_assoc()): ?>
        <tr>
          <td><?= h($k['nama']) ?></td>
          <td><?= h($k['judul']) ?></td>
          <td><?= format_tanggal($k['jatuh_tempo']) ?></td>
          <td><span class="badge badge-red">+<?= $k['telat'] ?> hari</span></td>
          <td>Rp <?= number_format($k['denda'],0,',','.') ?></td>
        </tr>
        <?php endwhile; ?>
      </table>
    </div>
  </div>
</div>
</body>
</html>
