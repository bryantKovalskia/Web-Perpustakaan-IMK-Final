<?php $current = basename($_SERVER['PHP_SELF']); ?>
<div class="sidebar">
  <div class="logo">📖 ADMIN PANEL</div>
  <a href="<?= BASE_URL ?>admin/dashboard.php" class="<?= $current==='dashboard.php'?'active':'' ?>">🏠 Dashboard</a>
  <a href="<?= BASE_URL ?>admin/kelola_buku.php" class="<?= $current==='kelola_buku.php'?'active':'' ?>">📚 Buku</a>
  <a href="<?= BASE_URL ?>admin/kelola_anggota.php" class="<?= $current==='kelola_anggota.php'?'active':'' ?>">👥 Anggota</a>
  <a href="<?= BASE_URL ?>logout.php">🚪 Keluar</a>
</div>
