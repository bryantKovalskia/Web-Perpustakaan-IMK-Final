<?php
require_once 'config.php';
require_login();
if (is_admin()) { header('Location: ' . BASE_URL . 'admin/dashboard.php'); exit; }

$kategori = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori");
$populer = $conn->query("SELECT * FROM buku WHERE populer=1 ORDER BY id DESC LIMIT 8");
$rekomendasi = $conn->query("SELECT * FROM buku ORDER BY RAND() LIMIT 6");
$featured = $conn->query("SELECT * FROM buku WHERE featured=1 LIMIT 1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Beranda - Perpustakaan Digital</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/style.css">
</head>
<body>
<div class="app">
  <div class="topbar">
    <h1>PERPUSTAKAAN DIGITAL</h1>
  </div>
  <div class="content">
    <form class="searchbar" action="<?= BASE_URL ?>katalog.php" method="GET">
      <span>🔍</span>
      <input type="text" name="q" placeholder="Cari judul / pengarang...">
    </form>

    <div class="chips">
      <a class="chip active" href="<?= BASE_URL ?>katalog.php">Semua</a>
      <?php while ($k = $kategori->fetch_assoc()): ?>
        <a class="chip" href="<?= BASE_URL ?>katalog.php?kategori=<?= $k['id'] ?>"><?= h($k['nama_kategori']) ?></a>
      <?php endwhile; ?>
    </div>

    <div class="section-title">Buku Populer</div>
    <div class="book-row">
      <?php while ($b = $populer->fetch_assoc()): ?>
      <a class="book-card" href="<?= BASE_URL ?>detail_buku.php?id=<?= $b['id'] ?>">
        <?php if ($b['cover']): ?>
          <img class="book-cover" src="<?= BASE_URL . 'uploads/covers/' . h($b['cover']) ?>" alt="">
        <?php else: ?>
          <div class="book-cover">[Cover]</div>
        <?php endif; ?>
        <p class="book-title"><?= h($b['judul']) ?></p>
        <p class="book-author"><?= h($b['pengarang']) ?></p>
        <span class="badge <?= $b['status']==='tersedia'?'badge-green':'badge-red' ?>">
          <?= $b['status']==='tersedia'?'Tersedia':'Dipinjam' ?>
        </span>
      </a>
      <?php endwhile; ?>
      <?php if ($populer->num_rows === 0): ?><p class="link-muted">Belum ada buku populer.</p><?php endif; ?>
    </div>

    <div class="section-title">Rekomendasi Untukmu</div>
    <div class="book-row">
      <?php while ($b = $rekomendasi->fetch_assoc()): ?>
      <a class="book-card" href="<?= BASE_URL ?>detail_buku.php?id=<?= $b['id'] ?>">
        <?php if ($b['cover']): ?>
          <img class="book-cover" src="<?= BASE_URL . 'uploads/covers/' . h($b['cover']) ?>" alt="">
        <?php else: ?>
          <div class="book-cover">[Cover]</div>
        <?php endif; ?>
        <p class="book-title"><?= h($b['judul']) ?></p>
        <p class="book-author"><?= h($b['pengarang']) ?></p>
      </a>
      <?php endwhile; ?>
    </div>

    <?php if ($featured): ?>
    <div class="section-title">&nbsp;</div>
    <a class="banner" href="<?= BASE_URL ?>detail_buku.php?id=<?= $featured['id'] ?>">
      📖 Featured: <?= h($featured['judul']) ?> — <?= h($featured['pengarang']) ?>
    </a>
    <?php endif; ?>
  </div>
  <?php include 'includes/nav_member.php'; ?>
</div>
</body>
</html>
