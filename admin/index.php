<?php
$pageTitle = 'Dashboard';
require_once __DIR__ . '/header.php';

$db = get_db();
$projects = get_all_projects(false);
$skills = get_all_skills();

$activeProjectsCount = count(array_filter($projects, fn($p) => $p['is_active'] == 1));
$statusText = get_setting('status_text', 'AVAILABLE FOR OPPORTUNITIES');
$heroName = get_setting('hero_name', 'Rifansyah');
$heroRoles = get_setting('hero_roles', 'Web Developer');
?>

<div class="stats-row">
  <div class="stat-box">
    <div class="stat-box-title">Total Proyek</div>
    <div class="stat-box-val"><?= count($projects) ?></div>
    <div style="font-size:11px; color:var(--muted); margin-top:4px;">
      <span style="color:var(--success);"><?= $activeProjectsCount ?> Aktif</span> · <?= count($projects) - $activeProjectsCount ?> Nonaktif
    </div>
  </div>

  <div class="stat-box">
    <div class="stat-box-title">Total Skills</div>
    <div class="stat-box-val"><?= count($skills) ?></div>
    <div style="font-size:11px; color:var(--muted); margin-top:4px;">Kategori keahlian ditampilkan</div>
  </div>

  <div class="stat-box">
    <div class="stat-box-title">Nama Profil</div>
    <div class="stat-box-val" style="font-size:22px;"><?= e($heroName) ?></div>
    <div style="font-size:11px; color:var(--gold); margin-top:4px;"><?= e($heroRoles) ?></div>
  </div>

  <div class="stat-box">
    <div class="stat-box-title">Status Ketersediaan</div>
    <div style="display:flex; align-items:center; gap:8px; margin-top:10px;">
      <span style="width:8px; height:8px; background:#a9c78c; border-radius:50%; box-shadow:0 0 8px #a9c78c;"></span>
      <span style="font-size:12px; font-weight:700; color:var(--gold2);"><?= e($statusText) ?></span>
    </div>
  </div>
</div>

<!-- SHORTCUTS -->
<div style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:30px;">
  <a href="project-form.php" class="btn btn-gold">+ Tambah Proyek Baru</a>
  <a href="profile.php" class="btn btn-outline">✏ Ubah Deskripsi & Profil</a>
  <a href="skills.php" class="btn btn-outline">✳ Kelola Skills</a>
  <a href="password.php" class="btn btn-outline">🔒 Ganti Password</a>
</div>

<!-- PROYEK TERBARU -->
<div class="card">
  <div class="card-header">
    <div>
      <h2 class="card-title">Daftar Proyek Terkini</h2>
      <p class="card-subtitle">Semua proyek yang tampil di bagian "Featured Projects"</p>
    </div>
    <a href="projects.php" class="btn btn-sm btn-outline">Lihat Semua Proyek →</a>
  </div>

  <div class="card-body" style="padding:0;">
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th style="width:50px;">Preview</th>
            <th>Judul Proyek</th>
            <th>Kategori</th>
            <th>Tag Teknologi</th>
            <th>Status</th>
            <th style="text-align:right;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($projects)): ?>
            <tr>
              <td colspan="6" style="text-align:center; padding:30px; color:var(--muted);">
                Belum ada proyek yang ditambahkan. <a href="project-form.php" style="color:var(--gold);">Tambah proyek sekarang</a>.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach (array_slice($projects, 0, 5) as $p): ?>
              <tr>
                <td>
                  <?php if (!empty($p['image_url']) && file_exists(__DIR__ . '/../' . $p['image_url'])): ?>
                    <img src="../<?= e($p['image_url']) ?>" alt="Thumbnail" class="thumb-preview">
                  <?php else: ?>
                    <div class="thumb-preview" style="display:grid; place-items:center; color:var(--gold); font-size:11px;">✦</div>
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
                <td>
                  <span class="badge <?= $p['is_active'] ? 'badge-active' : 'badge-inactive' ?>">
                    <?= $p['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                  </span>
                </td>
                <td style="text-align:right;">
                  <div class="actions-group" style="justify-content:flex-end;">
                    <a href="project-form.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline">Edit</a>
                    <a href="projects.php?action=delete&id=<?= $p['id'] ?>&csrf_token=<?= generate_csrf_token() ?>" 
                       class="btn btn-sm btn-danger" 
                       onclick="return confirm('Apakah Anda yakin ingin menghapus proyek ini?')">Hapus</a>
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

