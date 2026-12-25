<?php
$pageTitle = 'Kelola Skills & Tools';
require_once __DIR__ . '/header.php';

$db = get_db();
$error = '';

// Handle Delete Skill
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $token = $_GET['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        set_flash('error', 'Token keamanan tidak valid.');
    } else {
        $id = intval($_GET['id']);
        $stmt = $db->prepare("DELETE FROM skills WHERE id = ?");
        $stmt->execute([$id]);
        set_flash('success', 'Skill berhasil dihapus.');
    }
    header('Location: skills.php');
    exit;
}

// Handle Add / Edit Skill
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        $error = 'Token keamanan tidak valid.';
    } else {
        $skillId = intval($_POST['skill_id'] ?? 0);
        $category = trim($_POST['category'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $percentage = max(0, min(100, intval($_POST['percentage'] ?? 75)));
        $symbol = trim($_POST['symbol'] ?? '⌘');
        $displayOrder = intval($_POST['display_order'] ?? 0);

        if (empty($category) || empty($description)) {
            $error = 'Kategori dan deskripsi teknologi wajib diisi.';
        } else {
            if ($skillId > 0) {
                // Update
                $stmt = $db->prepare("UPDATE skills SET category = ?, description = ?, percentage = ?, symbol = ?, display_order = ? WHERE id = ?");
                $stmt->execute([$category, $description, $percentage, $symbol, $displayOrder, $skillId]);
                set_flash('success', 'Skill "' . $category . '" berhasil diperbarui!');
            } else {
                // Insert
                $stmt = $db->prepare("INSERT INTO skills (category, description, percentage, symbol, display_order) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$category, $description, $percentage, $symbol, $displayOrder]);
                set_flash('success', 'Skill baru "' . $category . '" berhasil ditambahkan!');
            }
            header('Location: skills.php');
            exit;
        }
    }
}

$editSkill = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $stmt = $db->prepare("SELECT * FROM skills WHERE id = ?");
    $stmt->execute([intval($_GET['id'])]);
    $editSkill = $stmt->fetch();
}

$skills = get_all_skills();
$csrfToken = generate_csrf_token();
?>

<div class="form-grid" style="grid-template-columns: 1.2fr 0.8fr; align-items:flex-start;">
  <!-- LIST SKILLS -->
  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title">Daftar Skills & Tools</h2>
        <p class="card-subtitle">Kartu keahlian yang tampil di halaman utama</p>
      </div>
    </div>
    <div class="card-body" style="padding:0;">
      <div class="table-responsive">
        <table class="table">
          <thead>
            <tr>
              <th style="width:40px;">Simbol</th>
              <th>Kategori</th>
              <th>Daftar Teknologi</th>
              <th style="width:100px;">Tingkat</th>
              <th style="text-align:right;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($skills)): ?>
              <tr>
                <td colspan="5" style="text-align:center; padding:30px; color:var(--muted);">
                  Belum ada skill. Gunakan form di sebelah kanan untuk menambahkan.
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($skills as $s): ?>
                <tr>
                  <td style="font-size:20px; color:var(--gold);"><?= e($s['symbol']) ?></td>
                  <td><strong><?= e($s['category']) ?></strong></td>
                  <td style="color:var(--muted); font-size:12px;"><?= e($s['description']) ?></td>
                  <td>
                    <div style="display:flex; align-items:center; gap:8px;">
                      <div style="flex:1; height:6px; background:var(--surface3); border-radius:3px; overflow:hidden;">
                        <div style="width:<?= intval($s['percentage']) ?>%; height:100%; background:var(--gold);"></div>
                      </div>
                      <span style="font-size:11px; font-weight:700; color:var(--gold2);"><?= intval($s['percentage']) ?>%</span>
                    </div>
                  </td>
                  <td style="text-align:right;">
                    <div class="actions-group" style="justify-content:flex-end;">
                      <a href="skills.php?action=edit&id=<?= $s['id'] ?>" class="btn btn-sm btn-outline">Edit</a>
                      <a href="skills.php?action=delete&id=<?= $s['id'] ?>&csrf_token=<?= e($csrfToken) ?>" 
                         class="btn btn-sm btn-danger" 
                         onclick="return confirm('Apakah Anda yakin ingin menghapus skill ini?')">Hapus</a>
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

  <!-- FORM ADD / EDIT SKILL -->
  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title"><?= $editSkill ? 'Edit Skill' : 'Tambah Skill Baru' ?></h2>
        <p class="card-subtitle"><?= $editSkill ? 'Perbarui informasi skill yang dipilih' : 'Tambahkan kategori dan keahlian baru' ?></p>
      </div>
      <?php if ($editSkill): ?>
        <a href="skills.php" class="btn btn-sm btn-outline">+ Tambah Baru</a>
      <?php endif; ?>
    </div>

    <div class="card-body">
      <?php if (!empty($error)): ?>
        <div class="alert alert-error">
          <span>⚠</span>
          <span><?= e($error) ?></span>
        </div>
      <?php endif; ?>

      <form method="POST" action="">
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
        <input type="hidden" name="skill_id" value="<?= $editSkill ? intval($editSkill['id']) : 0 ?>">

        <div class="form-group">
          <label class="form-label" for="category">NAMA KATEGORI *</label>
          <input type="text" id="category" name="category" class="form-control" required
                 placeholder="Contoh: Frontend atau Backend"
                 value="<?= e($_POST['category'] ?? ($editSkill['category'] ?? '')) ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="description">DAFTAR TEKNOLOGI *</label>
          <textarea id="description" name="description" class="form-control" rows="2" required
                    placeholder="Contoh: HTML5 · CSS3 · JavaScript · Bootstrap"><?= e($_POST['description'] ?? ($editSkill['description'] ?? '')) ?></textarea>
          <span class="form-hint">Pisahkan dengan titik tengah ( · ) atau koma</span>
        </div>

        <div class="form-group">
          <label class="form-label" for="percentage">PERSENTASE PENGUASAAN (0 - 100%)</label>
          <input type="number" id="percentage" name="percentage" class="form-control" min="0" max="100"
                 value="<?= intval($_POST['percentage'] ?? ($editSkill['percentage'] ?? 80)) ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="symbol">SIMBOL / ICON KARTU</label>
          <input type="text" id="symbol" name="symbol" class="form-control"
                 placeholder="⌘, 〈/〉, ▤, ✳, ⚡, ✦"
                 value="<?= e($_POST['symbol'] ?? ($editSkill['symbol'] ?? '⌘')) ?>">
          <span class="form-hint">Dapat berupa emoji atau simbol unicode teks</span>
        </div>

        <div class="form-group">
          <label class="form-label" for="display_order">URUTAN TAMPILAN</label>
          <input type="number" id="display_order" name="display_order" class="form-control" min="0"
                 value="<?= intval($_POST['display_order'] ?? ($editSkill['display_order'] ?? 1)) ?>">
        </div>

        <button type="submit" class="btn btn-gold" style="width:100%; margin-top:10px;">
          <?= $editSkill ? 'Simpan Perubahan' : '+ Tambah Skill' ?> <span>↗</span>
        </button>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>

