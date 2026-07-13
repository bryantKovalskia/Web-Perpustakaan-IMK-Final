<?php
require_once 'config.php';

if (is_login()) {
  header('Location: ' . BASE_URL . (is_admin() ? 'admin/dashboard.php' : 'beranda.php'));
  exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
  $stmt->bind_param('s', $email);
  $stmt->execute();
  $res = $stmt->get_result();
  $user = $res->fetch_assoc();

  if ($user && $password === $user['password']) {
    if ($user['status'] === 'nonaktif') {
      $error = 'Akun anda nonaktif. Silakan hubungi admin.';
    } else {
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['nama'] = $user['nama'];
      $_SESSION['role'] = $user['role'];
      $_SESSION['foto'] = $user['foto'];
      header('Location: ' . BASE_URL . ($user['role'] === 'admin' ? 'admin/dashboard.php' : 'beranda.php'));
      exit;
    }
  } else {
    $error = 'Email atau password salah.';
  }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Perpustakaan Digital</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>assets/style.css">
</head>

<body>
  <div class="auth-wrap">
    <div class="auth-box">
      <div class="auth-title">PERPUSTAKAAN DIGITAL</div>

      <?php if ($error): ?>
        <div class="alert alert-error"><?= h($error) ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="field">
          <label>Email</label>
          <input type="email" name="email" placeholder="email@example.com" required value="<?= h($_POST['email'] ?? '') ?>">
        </div>
        <div class="field">
          <label>Password</label>
          <input type="password" name="password" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">MASUK</button>
      </form>

      <div class="text-center mt20">
        <a href="<?= BASE_URL ?>lupa_password.php" class="link-muted">Lupa Password?</a>
      </div>
      <div class="text-center mt10">
        <a href="<?= BASE_URL ?>register.php" class="link-muted">Belum punya akun? <b>Daftar</b></a>
      </div>

      <div class="text-center mt20" style="font-size:11px;color:#5c649a;">

      </div>
    </div>
  </div>
</body>

</html>