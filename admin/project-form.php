<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();
$db = get_db();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$isEdit = ($id > 0);
$project = null;

if ($isEdit) {
    $project = get_project_by_id($id);
    if (!$project) {
        set_flash('error', 'Proyek tidak ditemukan.');
        header('Location: projects.php');
        exit;
    }
    $pageTitle = 'Edit Proyek: ' . $project['title'];
} else {
    $pageTitle = 'Tambah Proyek Baru';
}

$error = '';

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        $error = 'Token keamanan tidak valid. Silakan coba lagi.';
    } else {
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? 'web');
        $categoryLabel = trim($_POST['category_label'] ?? '');
        $subtitle = trim($_POST['subtitle'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $tags = trim($_POST['tags'] ?? '');
        $linkUrl = !empty($_POST['link_url']) ? format_link_url($_POST['link_url']) : '';
        $displayOrder = intval($_POST['display_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $removeImage = isset($_POST['remove_image']) ? true : false;

        if (empty($title)) {
            $error = 'Judul proyek wajib diisi.';
        } else {
            $imageUrl = $isEdit ? $project['image_url'] : '';

            // Jika user memilih untuk menghapus gambar saat ini
            if ($removeImage && !empty($imageUrl)) {
                if (file_exists(__DIR__ . '/../' . $imageUrl)) {
                    unlink(__DIR__ . '/../' . $imageUrl);
                }
                $imageUrl = '';
            }

            // Handle Upload Gambar Baru
            if (isset($_FILES['project_image']) && $_FILES['project_image']['error'] === UPLOAD_ERR_OK) {
                $fileTmp = $_FILES['project_image']['tmp_name'];
                $fileName = $_FILES['project_image']['name'];
                $fileSize = $_FILES['project_image']['size'];
                $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

                if (!in_array($ext, $allowedExts)) {
                    $error = 'Format file tidak didukung. Harap upload gambar JPG, PNG, WEBP, atau GIF.';
                } elseif ($fileSize > 5 * 1024 * 1024) { // Max 5MB
                    $error = 'Ukuran gambar maksimal adalah 5MB.';
                } else {
                    // Buat direktori upload jika belum ada
                    if (!is_dir(UPLOAD_DIR)) {
                        mkdir(UPLOAD_DIR, 0755, true);
                    }

                    // Hapus gambar lama jika ada
                    if (!empty($imageUrl) && file_exists(__DIR__ . '/../' . $imageUrl)) {
                        unlink(__DIR__ . '/../' . $imageUrl);
                    }

                    $newFileName = 'project_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                    $targetPath = UPLOAD_DIR . $newFileName;

                    if (move_uploaded_file($fileTmp, $targetPath)) {
                        $imageUrl = UPLOAD_URL . $newFileName;
                    } else {
                        $error = 'Gagal menyimpan gambar yang diupload.';
                    }
                }
            }

            if (empty($error)) {
                if ($isEdit) {
                    $stmt = $db->prepare("
                        UPDATE projects SET
                            title = ?,
                            category = ?,
                            category_label = ?,
                            subtitle = ?,
                            description = ?,
                            tags = ?,
                            link_url = ?,
                            image_url = ?,
                            display_order = ?,
                            is_active = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([
                        $title,
                        $category,
                        $categoryLabel,
                        $subtitle,
                        $description,
                        $tags,
                        $linkUrl,
                        $imageUrl,
                        $displayOrder,
                        $isActive,
                        $id
                    ]);
                    set_flash('success', 'Proyek "' . $title . '" berhasil diperbarui!');
                } else {
                    $stmt = $db->prepare("
                        INSERT INTO projects (
                            title, category, category_label, subtitle, description, tags, link_url, image_url, display_order, is_active
                        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->execute([
                        $title,
                        $category,
                        $categoryLabel,
                        $subtitle,
                        $description,
                        $tags,
                        $linkUrl,
                        $imageUrl,
                        $displayOrder,
                        $isActive
                    ]);
                    set_flash('success', 'Proyek baru "' . $title . '" berhasil ditambahkan!');
                }

                header('Location: projects.php');
                exit;
            }
        }
    }
}

require_once __DIR__ . '/header.php';
$csrfToken = generate_csrf_token();
?>

<div class="card" style="max-width:850px; margin:0 auto 40px;">
  <div class="card-header">
    <div>
      <h2 class="card-title"><?= $isEdit ? 'Edit Proyek' : 'Tambah Proyek Baru' ?></h2>
      <p class="card-subtitle"><?= $isEdit ? 'Ubah informasi proyek portofolio Anda' : 'Lengkapi formulir untuk menampilkan proyek baru' ?></p>
    </div>
    <a href="projects.php" class="btn btn-sm btn-outline">← Kembali ke Daftar</a>
  </div>

  <div class="card-body">
    <?php if (!empty($error)): ?>
      <div class="alert alert-error">
        <span>⚠</span>
        <span><?= e($error) ?></span>
      </div>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

      <div class="form-grid">
        <div class="form-group form-full">
          <label class="form-label" for="title">JUDUL PROYEK *</label>
          <input type="text" id="title" name="title" class="form-control" required
                 placeholder="Contoh: Sistem Informasi Kelurahan Awipari"
                 value="<?= e($_POST['title'] ?? ($project['title'] ?? '')) ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="category">KATEGORI *</label>
          <select id="category" name="category" class="form-control" required>
            <?php 
              $currentCat = $_POST['category'] ?? ($project['category'] ?? 'web');
            ?>
            <option value="web" <?= $currentCat === 'web' ? 'selected' : '' ?>>Web App</option>
            <option value="ai" <?= $currentCat === 'ai' ? 'selected' : '' ?>>AI / Data</option>
            <option value="mobile" <?= $currentCat === 'mobile' ? 'selected' : '' ?>>Mobile App</option>
            <option value="ui" <?= $currentCat === 'ui' ? 'selected' : '' ?>>UI / UX Design</option>
            <option value="other" <?= $currentCat === 'other' ? 'selected' : '' ?>>Lainnya</option>
          </select>
        </div>

        <div class="form-group">
          <label class="form-label" for="category_label">LABEL KARTU PROYEK (OPSIONAL)</label>
          <input type="text" id="category_label" name="category_label" class="form-control"
                 placeholder="Contoh: 01 / WEB APP atau 02 / DATA SCIENCE"
                 value="<?= e($_POST['category_label'] ?? ($project['category_label'] ?? '')) ?>">
          <span class="form-hint">Jika dikosongkan, label otomatis terbuat dari urutan & kategori.</span>
        </div>

        <div class="form-group form-full">
          <label class="form-label" for="subtitle">SUBTITLE / SPESIALISASI</label>
          <input type="text" id="subtitle" name="subtitle" class="form-control"
                 placeholder="Contoh: Web Application · Complaint Management"
                 value="<?= e($_POST['subtitle'] ?? ($project['subtitle'] ?? '')) ?>">
        </div>

        <div class="form-group form-full">
          <label class="form-label" for="description">DESKRIPSI PROYEK</label>
          <textarea id="description" name="description" class="form-control" rows="4"
                    placeholder="Jelaskan ringkasan mengenai proyek, masalah yang diselesaikan, dan dampaknya..."><?= e($_POST['description'] ?? ($project['description'] ?? '')) ?></textarea>
        </div>

        <div class="form-group">
          <label class="form-label" for="tags">TAGS / TEKNOLOGI</label>
          <input type="text" id="tags" name="tags" class="form-control"
                 placeholder="Pisahkan dengan koma, contoh: PHP, MySQL, Bootstrap"
                 value="<?= e($_POST['tags'] ?? ($project['tags'] ?? '')) ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="link_url">LINK PROYEK / DEMO (OPSIONAL)</label>
          <input type="text" id="link_url" name="link_url" class="form-control"
                 placeholder="https://github.com/... atau #contact"
                 value="<?= e($_POST['link_url'] ?? ($project['link_url'] ?? '')) ?>">
        </div>

        <!-- UPLOAD GAMBAR -->
        <div class="form-group form-full">
          <label class="form-label">GAMBAR SCREENSHOT PROYEK</label>
          
          <?php if (!empty($project['image_url']) && file_exists(__DIR__ . '/../' . $project['image_url'])): ?>
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:12px; padding:12px; background:var(--surface2); border:1px solid var(--border-subtle); border-radius:8px;">
              <img src="../<?= e($project['image_url']) ?>" alt="Preview" style="width:120px; height:75px; object-fit:cover; border-radius:6px; border:1px solid var(--border);">
              <div>
                <div style="font-size:12px; color:var(--text); font-weight:bold;">Gambar saat ini aktif</div>
                <label class="form-check" style="margin-top:6px; font-size:12px; color:var(--danger);">
                  <input type="checkbox" name="remove_image" value="1">
                  Hapus gambar ini dan gunakan artwork bawaan
                </label>
              </div>
            </div>
          <?php endif; ?>

          <input type="file" name="project_image" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
          <span class="form-hint">Upload screenshot proyek (JPG, PNG, WEBP). Jika dikosongkan, desain artwork Black & Gold otomatis digunakan!</span>
        </div>

        <div class="form-group">
          <label class="form-label" for="display_order">URUTAN TAMPILAN</label>
          <input type="number" id="display_order" name="display_order" class="form-control" min="0"
                 value="<?= intval($_POST['display_order'] ?? ($project['display_order'] ?? 1)) ?>">
          <span class="form-hint">Angka lebih kecil tampil lebih dulu (1, 2, 3...)</span>
        </div>

        <div class="form-group" style="justify-content:center;">
          <label class="form-label">STATUS PUBLIKASI</label>
          <label class="form-check" style="margin-top:10px;">
            <input type="checkbox" name="is_active" value="1" <?= (!isset($_POST['title']) && !$isEdit) || (isset($_POST['is_active'])) || ($isEdit && $project['is_active']) ? 'checked' : '' ?>>
            <span style="font-size:13px; font-weight:600; color:var(--gold2);">Tampilkan proyek di website utama</span>
          </label>
        </div>
      </div>

      <div style="margin-top:24px; padding-top:20px; border-top:1px solid var(--border-subtle); display:flex; gap:12px;">
        <button type="submit" class="btn btn-gold">
          <?= $isEdit ? 'Simpan Perubahan' : 'Terbitkan Proyek' ?> <span>↗</span>
        </button>
        <a href="projects.php" class="btn btn-outline">Batal</a>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>

