<?php
require_once 'config.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $baru = $_POST['password_baru'] ?? '';
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    if ($stmt->get_result()->fetch_assoc()) {
        $stmt2 = $conn->prepare("UPDATE users SET password=? WHERE email=?");
        $stmt2->bind_param('ss', $baru, $email);
        $stmt2->execute();
        $msg = 'Password berhasil diubah. Silakan login.';
    } else {
        $msg = 'Email tidak ditemukan.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lupa Password</title><link rel="stylesheet" href="<?= BASE_URL ?>assets/style.css"></head>
<body>
<div class="auth-wrap">
  <div class="auth-box">
    <div class="auth-title">LUPA PASSWORD</div>
    <?php if ($msg): ?><div class="alert alert-success"><?= h($msg) ?></div><?php endif; ?>
    <form method="POST">
      <div class="field"><label>Email</label><input type="email" name="email" required></div>
      <div class="field"><label>Password Baru</label><input type="password" name="password_baru" required></div>
      <button class="btn btn-primary btn-block">UBAH PASSWORD</button>
    </form>
    <div class="text-center mt20"><a href="<?= BASE_URL ?>login.php" class="link-muted">Kembali ke Login</a></div>
  </div>
</div>
</body></html>
