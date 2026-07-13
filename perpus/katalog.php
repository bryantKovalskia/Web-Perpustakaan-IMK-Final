<?php
require_once 'config.php';
require_login();
if (is_admin()) { header('Location: ' . BASE_URL . 'admin/dashboard.php'); exit; }

$q = trim($_GET['q'] ?? '');
$kategori_id = $_GET['kategori'] ?? '';
$status = $_GET['status'] ?? '';
$tahun = $_GET['tahun'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$per_page = 8;
$offset = ($page - 1) * $per_page;

$where = [];
$params = []; $types = '';
if ($q !== '') {
    $where[] = "(judul LIKE ? OR pengarang LIKE ? OR isbn LIKE ?)";
    $like = "%$q%";
    $params[] = $like; $params[] = $like; $params[] = $like; $types .= 'sss';
}
if ($kategori_id !== '') { $where[] = "kategori_id = ?"; $params[] = $kategori_id; $types .= 'i'; }
if ($status !== '') { $where[] = "status = ?"; $params[] = $status; $types .= 's'; }
if ($tahun !== '') { $where[] = "tahun = ?"; $params[] = $tahun; $types .= 'i'; }
$where_sql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$count_stmt = $conn->prepare("SELECT COUNT(*) c FROM buku $where_sql");
if ($types) $count_stmt->bind_param($types, ...$params);
$count_stmt->execute();
$total = $count_stmt->get_result()->fetch_assoc()['c'];
$total_pages = max(1, ceil($total / $per_page));

$sql = "SELECT * FROM buku $where_sql ORDER BY judul ASC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$types2 = $types . 'ii'; $params2 = $params; $params2[] = $per_page; $params2[] = $offset;
$stmt->bind_param($types2, ...$params2);
$stmt->execute();
$buku_list = $stmt->get_result();

$kategori = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Katalog - Perpustakaan Digital</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/style.css">
</head>
<body>
<div class="app">
  <div class="topbar"><h1>KATALOG</h1></div>
  <div class="content">
    <form class="searchbar" method="GET">
      <span>🔍</span>
      <input type="text" name="q" placeholder="Judul, ISBN, pengarang..." value="<?= h($q) ?>">
    </form>
    <form method="GET" class="chips" style="align-items:center;">
      <input type="hidden" name="q" value="<?= h($q) ?>">
      <select name="kategori" onchange="this.form.submit()" style="background:#151b34;color:#e9ecff;border:1px solid #2b3564;border-radius:20px;padding:7px 10px;font-size:12px;">
        <option value="">▼ Kategori</option>
        <?php $kategori->data_seek(0); while ($k = $kategori->fetch_assoc()): ?>
          <option value="<?= $k['id'] ?>" <?= $kategori_id == $k['id']?'selected':'' ?>><?= h($k['nama_kategori']) ?></option>
        <?php endwhile; ?>
      </select>
      <select name="status" onchange="this.form.submit()" style="background:#151b34;color:#e9ecff;border:1px solid #2b3564;border-radius:20px;padding:7px 10px;font-size:12px;">
        <option value="">▼ Status</option>
        <option value="tersedia" <?= $status==='tersedia'?'selected':'' ?>>Tersedia</option>
        <option value="dipinjam" <?= $status==='dipinjam'?'selected':'' ?>>Dipinjam</option>
      </select>
      <select name="tahun" onchange="this.form.submit()" style="background:#151b34;color:#e9ecff;border:1px solid #2b3564;border-radius:20px;padding:7px 10px;font-size:12px;">
        <option value="">▼ Tahun</option>
        <?php for ($y = date('Y'); $y >= 1970; $y--): ?>
          <option value="<?= $y ?>" <?= $tahun == $y ? 'selected':'' ?>><?= $y ?></option>
        <?php endfor; ?>
      </select>
    </form>

    <div class="section-title">Hasil Pencarian (<?= $total ?>)</div>
    <div class="grid-books">
      <?php while ($b = $buku_list->fetch_assoc()): ?>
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
      <?php if ($buku_list->num_rows === 0): ?><p class="link-muted">Buku tidak ditemukan.</p><?php endif; ?>
    </div>

    <?php if ($total_pages > 1): ?>
    <div style="display:flex;justify-content:center;gap:8px;margin-top:20px;">
      <?php for ($p = 1; $p <= $total_pages; $p++):
        $qs = $_GET; $qs['page'] = $p; ?>
        <a class="chip <?= $p==$page?'active':'' ?>" href="?<?= http_build_query($qs) ?>"><?= $p ?></a>
      <?php endfor; ?>
    </div>
    <?php endif; ?>
  </div>
  <?php include 'includes/nav_member.php'; ?>
</div>
</body>
</html>
