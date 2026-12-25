<?php
$pageTitle = 'Pengaturan Akun & Password';
require_once __DIR__ . '/header.php';

$db = get_db();
$user = get_logged_in_user();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        $error = 'Token keamanan tidak valid. Silakan coba lagi.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'profile') {
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');

            if (empty($username)) {
                $error = 'Username tidak boleh kosong.';
            } else {
                // Cek apakah username sudah dipakai orang lain
                $stmt = $db->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
                $stmt->execute([$username, $user['id']]);
                if ($stmt->fetch()) {
                    $error = 'Username sudah digunakan, silakan pilih yang lain.';
                } else {
                    update_admin_user($user['id'], $username, $email);
                    set_flash('success', 'Profil admin berhasil diperbarui.');
                    header('Location: password.php');
                    exit;
                }
            }
        } elseif ($action === 'password') {
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            // Ambil hash password saat ini
            $stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$user['id']]);
            $currentHash = $stmt->fetchColumn();

            if (!password_verify($currentPassword, $currentHash)) {
                $error = 'Password saat ini salah.';
            } elseif (strlen($newPassword) < 6) {
                $error = 'Password baru minimal 6 karakter.';
            } elseif ($newPassword !== $confirmPassword) {
                $error = 'Konfirmasi password baru tidak cocok.';
            } else {
                update_admin_password($user['id'], $newPassword);
                set_flash('success', 'Password admin berhasil diubah. Harap ingat password baru Anda.');
                header('Location: password.php');
                exit;
            }
        }
    }
}

$user = get_logged_in_user();
$csrfToken = generate_csrf_token();
?>

<div class="form-grid" style="max-width:900px; margin:0 auto 40px;">
  <!-- FORM PROFIL ADMIN -->
  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title">Profil Admin</h2>
        <p class="card-subtitle">Ubah username dan alamat email akun admin</p>
      </div>
    </div>
    <div class="card-body">
      <?php if (!empty($error) && isset($_POST['action']) && $_POST['action'] === 'profile'): ?>
        <div class="alert alert-error">
          <span>⚠</span>
          <span><?= e($error) ?></span>
        </div>
      <?php endif; ?>

      <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
        <input type="hidden" name="action" value="profile">

        <div class="form-group">
          <label class="form-label" for="username">USERNAME ADMIN</label>
          <input type="text" id="username" name="username" class="form-control" required
                 value="<?= e($user['username'] ?? '') ?>">
          <span class="form-hint">Digunakan untuk login ke panel admin</span>
        </div>

        <div class="form-group">
          <label class="form-label" for="email">EMAIL ADMIN</label>
          <input type="email" id="email" name="email" class="form-control"
                 value="<?= e($user['email'] ?? '') ?>">
        </div>

        <button type="submit" class="btn btn-gold" style="margin-top:10px;">
          Simpan Profil Admin <span>↗</span>
        </button>
      </form>
    </div>
  </div>

  <!-- FORM UBAH PASSWORD -->
  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title">Ubah Password</h2>
        <p class="card-subtitle">Perbarui kata sandi akun untuk keamanan hosting</p>
      </div>
    </div>
    <div class="card-body">
      <?php if (!empty($error) && isset($_POST['action']) && $_POST['action'] === 'password'): ?>
        <div class="alert alert-error">
          <span>⚠</span>
          <span><?= e($error) ?></span>
        </div>
      <?php endif; ?>

      <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
        <input type="hidden" name="action" value="password">

        <div class="form-group">
          <label class="form-label" for="current_password">PASSWORD SAAT INI</label>
          <input type="password" id="current_password" name="current_password" class="form-control" required
                 placeholder="Password lama Anda">
        </div>

        <div class="form-group">
          <label class="form-label" for="new_password">PASSWORD BARU</label>
          <input type="password" id="new_password" name="new_password" class="form-control" required
                 placeholder="Minimal 6 karakter">
        </div>

        <div class="form-group">
          <label class="form-label" for="confirm_password">KONFIRMASI PASSWORD BARU</label>
          <input type="password" id="confirm_password" name="confirm_password" class="form-control" required
                 placeholder="Ulangi password baru">
        </div>

        <button type="submit" class="btn btn-gold" style="margin-top:10px;">
          Perbarui Password <span>↗</span>
        </button>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>

