<?php
$pageTitle = 'Kelola Proyek';
require_once __DIR__ . '/header.php';

$db = get_db();

// Handle Delete Action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $token = $_GET['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        set_flash('error', 'Token keamanan tidak valid.');
    } else {
        $id = intval($_GET['id']);
        $p = get_project_by_id($id);
        if ($p) {
            // Hapus file gambar jika ada
            if (!empty($p['image_url']) && file_exists(__DIR__ . '/../' . $p['image_url'])) {
                unlink(__DIR__ . '/../' . $p['image_url']);
            }
            $stmt = $db->prepare("DELETE FROM projects WHERE id = ?");
            $stmt->execute([$id]);
            set_flash('success', 'Proyek "' . $p['title'] . '" berhasil dihapus.');
        } else {
            set_flash('error', 'Proyek tidak ditemukan.');
        }
    }
    header('Location: projects.php');
    exit;
}

// Handle Toggle Active
if (isset($_GET['action']) && $_GET['action'] === 'toggle' && isset($_GET['id'])) {
    $token = $_GET['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        set_flash('error', 'Token keamanan tidak valid.');
    } else {
        $id = intval($_GET['id']);
        $stmt = $db->prepare("UPDATE projects SET is_active = CASE WHEN is_active = 1 THEN 0 ELSE 1 END WHERE id = ?");
        $stmt->execute([$id]);
        set_flash('success', 'Status proyek berhasil diperbarui.');
    }
    header('Location: projects.php');
    exit;
}

$projects = get_all_projects(false);
$csrfToken = generate_csrf_token();
?>

<div class="card">
  <div class="card-header">
    <div>
      <h2 class="card-title">Daftar Proyek Portofolio</h2>
      <p class="card-subtitle">Kelola dan atur proyek yang dipamerkan di situs Anda</p>
    </div>
    <a href="project-form.php" class="btn btn-gold">+ Tambah Proyek Baru</a>
  </div>

  <div class="card-body" style="padding:0;">
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th style="width:60px;">Urutan</th>
            <th style="width:70px;">Gambar</th>
            <th>Judul & Subjudul</th>
            <th>Kategori</th>
            <th>Tag Teknologi</th>
            <th>Link Proyek</th>
            <th>Status</th>
            <th style="text-align:right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($projects)): ?>
            <tr>
              <td colspan="8" style="text-align:center; padding:40px; color:var(--muted);">
                Belum ada proyek. Klik tombol <strong>+ Tambah Proyek Baru</strong> untuk membuat proyek pertama Anda.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($projects as $p): ?>
              <tr>
                <td style="color:var(--gold); font-weight:700;">#<?= intval($p['display_order']) ?></td>
                <td>
                  <?php if (!empty($p['image_url']) && file_exists(__DIR__ . '/../' . $p['image_url'])): ?>
                    <img src="../<?= e($p['image_url']) ?>" alt="Thumbnail" class="thumb-preview">
                  <?php else: ?>
                    <div class="thumb-preview" style="display:grid; place-items:center; color:var(--gold); font-size:12px;">Mock</div>
                  <?php endif; ?>
                </td>
                <td>
                  <strong><?= e($p['title']) ?></strong>
                  <div style="font-size:11px; color:var(--muted);"><?= e($p['subtitle']) ?></div>
                </td>
                <td>
                  <span class="badge badge-gold"><?= strtoupper(e($p['category'])) ?></span>
                </td>
                <td style="color:var(--muted); font-size:12px;">
                  <?= e($p['tags']) ?>
                </td>
                <td style="font-size:12px;">
                  <?php if (!empty($p['link_url'])): ?>
                    <a href="<?= e($p['link_url']) ?>" target="_blank" style="color:var(--gold); display:inline-flex; align-items:center; gap:4px;">
                      <?= strlen($p['link_url']) > 25 ? e(substr($p['link_url'], 0, 22)) . '...' : e($p['link_url']) ?> <span>↗</span>
                    </a>
                  <?php else: ?>
                    <span style="color:var(--muted);">-</span>
                  <?php endif; ?>
                </td>
                <td>
                  <a href="projects.php?action=toggle&id=<?= $p['id'] ?>&csrf_token=<?= e($csrfToken) ?>" 
                     class="badge <?= $p['is_active'] ? 'badge-active' : 'badge-inactive' ?>"
                     title="Klik untuk mengubah status">
                    <?= $p['is_active'] ? '✓ Aktif' : '✕ Nonaktif' ?>
                  </a>
                </td>
                <td style="text-align:right;">
                  <div class="actions-group" style="justify-content:flex-end;">
                    <a href="project-form.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline">Edit</a>
                    <a href="projects.php?action=delete&id=<?= $p['id'] ?>&csrf_token=<?= e($csrfToken) ?>" 
                       class="btn btn-sm btn-danger" 
                       onclick="return confirm('Apakah Anda yakin ingin menghapus proyek <?= addslashes($p['title']) ?>?')">Hapus</a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>

