<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
$siteBrandName = get_setting('brand_name', 'rifan.');
$siteBrandMark = get_setting('brand_mark', 'R');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        $error = 'Token keamanan tidak valid. Silakan coba lagi.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $error = 'Username dan password wajib diisi.';
        } elseif (login($username, $password)) {
            set_flash('success', 'Selamat datang kembali, ' . $username . '!');
            header('Location: index.php');
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}

$csrfToken = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin — <?= e($siteBrandName) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/admin.css">
</head>
<body class="login-body">
  <div class="login-card">
    <div class="login-brand">
      <div class="brand-mark"><?= e($siteBrandMark) ?></div>
      <h1 class="login-title">Admin <span class="gold">Panel</span></h1>
      <p class="login-subtitle">Masuk untuk mengelola portofolio Anda</p>
    </div>

    <?php if (!empty($error)): ?>
      <div class="alert alert-error">
        <span>⚠</span>
        <span><?= e($error) ?></span>
      </div>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

      <div class="form-group">
        <label class="form-label" for="username">USERNAME</label>
        <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username" required autofocus value="<?= isset($_POST['username']) ? e($_POST['username']) : '' ?>">
      </div>

      <div class="form-group">
        <label class="form-label" for="password">PASSWORD</label>
        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
      </div>

      <button type="submit" class="btn btn-gold" style="width:100%; margin-top:10px; padding:12px;">
        Masuk ke Dashboard <span>↗</span>
      </button>
    </form>

    <div style="margin-top:20px; padding:12px; background:var(--surface2); border:1px dashed var(--border); border-radius:8px; font-size:11px; color:var(--muted); line-height:1.6;">
      <strong style="color:var(--gold);">Default Login:</strong><br>
      Username: <code style="color:var(--text); font-weight:bold;">admin</code><br>
      Password: <code style="color:var(--text); font-weight:bold;">admin123</code><br>
      <small style="color:#888;">(Dapat diubah kapan saja di menu Akun & Password)</small>
    </div>

    <div class="login-footer">
      <a href="../index.php">← Kembali ke Website</a>
    </div>
  </div>
</body>
</html>

