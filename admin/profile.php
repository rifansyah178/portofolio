<?php
$pageTitle = 'Profil & Deskripsi Website';
require_once __DIR__ . '/header.php';

$db = get_db();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) {
        $error = 'Token keamanan tidak valid. Silakan coba lagi.';
    } else {
        // Daftar semua field pengaturan yang bisa disimpan
        $fields = [
            'site_title',
            'meta_description',
            'brand_name',
            'brand_mark',
            'status_text',
            'hero_overline',
            'hero_name',
            'hero_roles',
            'hero_description',
            'hero_github',
            'hero_linkedin',
            'hero_email',
            'hero_year',
            'hero_location',
            'note_title',
            'note_subtitle',
            'stat_projects_count',
            'stat_projects_label',
            'stat_tech_count',
            'stat_tech_label',
            'stat_curiosity',
            'stat_curiosity_label',
            'stat_passion',
            'stat_passion_label',
            'about_overline',
            'about_title',
            'about_statement',
            'about_p1',
            'about_p2',
            'about_education',
            'about_location',
            'contact_overline',
            'contact_title',
            'contact_subtitle',
            'contact_email',
            'contact_btn_text',
            'contact_btn_url',
            'footer_copyright'
        ];

        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                $val = trim($_POST[$field]);
                if (in_array($field, ['hero_github', 'hero_linkedin', 'contact_btn_url']) && !empty($val)) {
                    $val = format_link_url($val);
                }
                update_setting($field, $val);
            }
        }

        // Handle Foto Profil (hapus / upload baru)
        $currentPhoto = get_setting('profile_photo', '');
        $removePhoto = isset($_POST['remove_profile_photo']);

        if ($removePhoto && !empty($currentPhoto)) {
            $oldPath = __DIR__ . '/../' . $currentPhoto;
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
            $currentPhoto = '';
            update_setting('profile_photo', '');
        }

        $croppedData = $_POST['profile_photo_cropped'] ?? '';
        if (!empty($croppedData)) {
            if (preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,(.+)$/', $croppedData, $matches)) {
                $ext = ($matches[1] === 'jpg') ? 'jpeg' : $matches[1];
                $binary = base64_decode($matches[2], true);

                if ($binary === false || strlen($binary) === 0) {
                    $error = 'Data hasil crop foto tidak valid.';
                } elseif (strlen($binary) > 5 * 1024 * 1024) {
                    $error = 'Ukuran hasil crop foto maksimal adalah 5MB.';
                } elseif (@getimagesizefromstring($binary) === false) {
                    $error = 'File hasil crop bukan gambar yang valid.';
                } else {
                    if (!is_dir(PROFILE_UPLOAD_DIR)) {
                        mkdir(PROFILE_UPLOAD_DIR, 0755, true);
                    }
                    if (!empty($currentPhoto)) {
                        $oldPath = __DIR__ . '/../' . $currentPhoto;
                        if (file_exists($oldPath)) {
                            unlink($oldPath);
                        }
                    }
                    $fileExt = ($ext === 'jpeg') ? 'jpg' : $ext;
                    $newFileName = 'profile_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $fileExt;
                    $targetPath = PROFILE_UPLOAD_DIR . $newFileName;
                    if (file_put_contents($targetPath, $binary) !== false) {
                        update_setting('profile_photo', PROFILE_UPLOAD_URL . $newFileName);
                    } else {
                        $error = 'Gagal menyimpan file foto profil hasil crop.';
                    }
                }
            } else {
                $error = 'Format data hasil crop tidak didukung.';
            }
        } elseif (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['profile_photo']['error'] !== UPLOAD_ERR_OK) {
                $error = 'Terjadi kesalahan saat mengupload foto profil.';
            } else {
                $fileTmp = $_FILES['profile_photo']['tmp_name'];
                $fileName = $_FILES['profile_photo']['name'];
                $fileSize = $_FILES['profile_photo']['size'];
                $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

                if (!in_array($ext, $allowedExts)) {
                    $error = 'Format foto profil tidak didukung. Harap upload JPG, PNG, WEBP, atau GIF.';
                } elseif ($fileSize > 5 * 1024 * 1024) {
                    $error = 'Ukuran foto profil maksimal adalah 5MB.';
                } else {
                    if (!is_dir(PROFILE_UPLOAD_DIR)) {
                        mkdir(PROFILE_UPLOAD_DIR, 0755, true);
                    }
                    if (!empty($currentPhoto)) {
                        $oldPath = __DIR__ . '/../' . $currentPhoto;
                        if (file_exists($oldPath)) {
                            unlink($oldPath);
                        }
                    }
                    $newFileName = 'profile_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
                    $targetPath = PROFILE_UPLOAD_DIR . $newFileName;
                    if (move_uploaded_file($fileTmp, $targetPath)) {
                        update_setting('profile_photo', PROFILE_UPLOAD_URL . $newFileName);
                    } else {
                        $error = 'Gagal menyimpan file foto profil.';
                    }
                }
            }
        }

        if (empty($error)) {
            set_flash('success', 'Profil dan deskripsi website berhasil disimpan!');
            header('Location: profile.php');
            exit;
        }
    }
}

$s = get_all_settings();
$csrfToken = generate_csrf_token();
?>

<?php if (!empty($error)): ?>
  <div class="alert alert-error">
    <span>⚠</span>
    <span><?= e($error) ?></span>
  </div>
<?php endif; ?>

<form method="POST" action="" enctype="multipart/form-data">
  <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

  <!-- SECTION 1: IDENTITAS & BRAND -->
  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title">1. Identitas & Brand</h2>
        <p class="card-subtitle">Nama brand, logo inisial, dan informasi SEO</p>
      </div>
    </div>
    <div class="card-body">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label" for="brand_name">NAMA BRAND</label>
          <input type="text" id="brand_name" name="brand_name" class="form-control"
                 placeholder="rifan." value="<?= e($s['brand_name'] ?? 'rifan.') ?>">
          <span class="form-hint">Tampil pada logo navbar kiri atas</span>
        </div>

        <div class="form-group">
          <label class="form-label" for="brand_mark">INISIAL / LOGO BULAT</label>
          <input type="text" id="brand_mark" name="brand_mark" class="form-control" maxlength="3"
                 placeholder="R" value="<?= e($s['brand_mark'] ?? 'R') ?>">
          <span class="form-hint">1 karakter inisial yang tampil di lingkaran emas</span>
        </div>

        <div class="form-group form-full">
          <label class="form-label" for="site_title">JUDUL WEBSITE (TITLE TAG)</label>
          <input type="text" id="site_title" name="site_title" class="form-control"
                 placeholder="Rifansyah — Web Developer Portfolio" value="<?= e($s['site_title'] ?? '') ?>">
        </div>

        <div class="form-group form-full">
          <label class="form-label" for="meta_description">META DESCRIPTION (SEO)</label>
          <textarea id="meta_description" name="meta_description" class="form-control" rows="2"><?= e($s['meta_description'] ?? '') ?></textarea>
        </div>
      </div>
    </div>
  </div>

  <!-- SECTION 2: HERO SECTION -->
  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title">2. Hero Section (Halaman Depan Atas)</h2>
        <p class="card-subtitle">Sapaan awal, efek animasi ketik, dan deskripsi utama Anda</p>
      </div>
    </div>
    <div class="card-body">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label" for="status_text">STATUS KETERSEDIAAN</label>
          <input type="text" id="status_text" name="status_text" class="form-control"
                 placeholder="AVAILABLE FOR OPPORTUNITIES" value="<?= e($s['status_text'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="hero_overline">TEKS OVERLINE</label>
          <input type="text" id="hero_overline" name="hero_overline" class="form-control"
                 placeholder="HELLO, I'M" value="<?= e($s['hero_overline'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="hero_name">NAMA LENGKAP</label>
          <input type="text" id="hero_name" name="hero_name" class="form-control"
                 placeholder="Rifansyah" value="<?= e($s['hero_name'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="hero_roles">ANIMASI ROLE / PROFESI (PISAH DENGAN KOMA)</label>
          <input type="text" id="hero_roles" name="hero_roles" class="form-control"
                 placeholder="Web Developer, Full Stack Developer, Problem Solver" value="<?= e($s['hero_roles'] ?? '') ?>">
          <span class="form-hint">Setiap peran akan bergantian diketik otomatis pada animasi</span>
        </div>

        <div class="form-group form-full">
          <label class="form-label" for="hero_description">DESKRIPSI HERO</label>
          <textarea id="hero_description" name="hero_description" class="form-control" rows="3"><?= e($s['hero_description'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
          <label class="form-label" for="hero_github">LINK GITHUB</label>
          <input type="url" id="hero_github" name="hero_github" class="form-control"
                 placeholder="https://github.com/..." value="<?= e($s['hero_github'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="hero_linkedin">LINK LINKEDIN</label>
          <input type="url" id="hero_linkedin" name="hero_linkedin" class="form-control"
                 placeholder="https://linkedin.com/in/..." value="<?= e($s['hero_linkedin'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="hero_year">TEKS BINGKAI ATAS (TAHUN)</label>
          <input type="text" id="hero_year" name="hero_year" class="form-control"
                 placeholder="PORTFOLIO / 2026" value="<?= e($s['hero_year'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="hero_location">LOKASI (BINGKAI BAWAH)</label>
          <input type="text" id="hero_location" name="hero_location" class="form-control"
                 placeholder="BASED IN INDONESIA" value="<?= e($s['hero_location'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="note_title">CATATAN MELAYANG (JUDUL)</label>
          <input type="text" id="note_title" name="note_title" class="form-control"
                 placeholder="Clean code." value="<?= e($s['note_title'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="note_subtitle">CATATAN MELAYANG (SUBJUDUL)</label>
          <input type="text" id="note_subtitle" name="note_subtitle" class="form-control"
                 placeholder="Meaningful design." value="<?= e($s['note_subtitle'] ?? '') ?>">
        </div>

        <?php
        $currentProfilePhoto = $s['profile_photo'] ?? '';
        $hasCurrentPhoto = !empty($currentProfilePhoto) && file_exists(__DIR__ . '/../' . $currentProfilePhoto);
        ?>
        <div class="form-group form-full" style="margin-top:8px; padding-top:18px; border-top:1px solid var(--border);">
          <label class="form-label" for="profile_photo">FOTO PROFIL HERO (MENGGANTIKAN LOGO "R" BESAR)</label>
          <input type="hidden" name="profile_photo_cropped" id="profilePhotoCroppedInput" value="">
          <div style="display:flex; gap:20px; align-items:center; flex-wrap:wrap; margin-top:8px;">
            <div id="profilePhotoPreviewBox" style="width:170px; height:151px; border-radius:6px; border:1px solid var(--border); background:#11100e; overflow:hidden; display:grid; place-items:center; flex-shrink:0; position:relative;">
              <?php if ($hasCurrentPhoto): ?>
                <img id="profilePhotoPreviewImg" src="../<?= e($currentProfilePhoto) ?>" alt="Foto Profil" style="width:100%; height:100%; object-fit:cover; object-position:center center;">
              <?php else: ?>
                <img id="profilePhotoPreviewImg" src="" alt="Preview" style="width:100%; height:100%; object-fit:cover; object-position:center center; display:none;">
                <span id="profilePhotoPlaceholder" style="font:italic 44px Georgia, serif; color:var(--gold);"><?= e($s['brand_mark'] ?? 'R') ?>.</span>
              <?php endif; ?>
            </div>
            <div style="flex:1; min-width:220px;">
              <input type="file" id="profile_photo" name="profile_photo" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif" onchange="handleProfilePhotoSelect(this)">
              <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap; margin-top:10px;">
                <button type="button" id="openCropBtn" class="btn btn-sm btn-outline" onclick="openCropModalFromCurrent()" style="<?= $hasCurrentPhoto ? '' : 'display:none;' ?>">
                  ✂ Atur / Crop Foto
                </button>
                <span id="croppedBadge" style="display:none; font-size:12px; color:#a9c78c; font-weight:600;">
                  ✓ Siap disimpan (sudah di-crop)
                </span>
              </div>
              <span class="form-hint" style="display:block; margin-top:8px;">Format JPG, PNG, WEBP, atau GIF (maks. 5MB). Setelah memilih foto, jendela <strong>crop otomatis</strong> akan terbuka agar posisi foto pas dengan bingkai halaman depan (rasio 428×380).</span>
              <?php if ($hasCurrentPhoto): ?>
                <label style="display:inline-flex; align-items:center; gap:8px; margin-top:10px; font-size:13px; color:#f09c9c; cursor:pointer;">
                  <input type="checkbox" name="remove_profile_photo" value="1">
                  Hapus foto profil saat ini (kembali ke logo inisial)
                </label>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- SECTION 3: STATISTIK BAR -->
  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title">3. Bar Statistik (Stats)</h2>
        <p class="card-subtitle">Empat metrik angka yang tampil di bawah hero section</p>
      </div>
    </div>
    <div class="card-body">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label" for="stat_projects_count">ANGKA PROYEK</label>
          <input type="text" id="stat_projects_count" name="stat_projects_count" class="form-control"
                 placeholder="3" value="<?= e($s['stat_projects_count'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="stat_projects_label">LABEL PROYEK</label>
          <input type="text" id="stat_projects_label" name="stat_projects_label" class="form-control"
                 placeholder="Featured Projects" value="<?= e($s['stat_projects_label'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="stat_tech_count">ANGKA TEKNOLOGI</label>
          <input type="text" id="stat_tech_count" name="stat_tech_count" class="form-control"
                 placeholder="5" value="<?= e($s['stat_tech_count'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="stat_tech_label">LABEL TEKNOLOGI</label>
          <input type="text" id="stat_tech_label" name="stat_tech_label" class="form-control"
                 placeholder="Technologies" value="<?= e($s['stat_tech_label'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="stat_curiosity">SIMBOL / NILAI KETIGA</label>
          <input type="text" id="stat_curiosity" name="stat_curiosity" class="form-control"
                 placeholder="∞" value="<?= e($s['stat_curiosity'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="stat_curiosity_label">LABEL NILAI KETIGA</label>
          <input type="text" id="stat_curiosity_label" name="stat_curiosity_label" class="form-control"
                 placeholder="Curiosity to Learn" value="<?= e($s['stat_curiosity_label'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="stat_passion">NILAI KEEMPAT</label>
          <input type="text" id="stat_passion" name="stat_passion" class="form-control"
                 placeholder="100%" value="<?= e($s['stat_passion'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label" for="stat_passion_label">LABEL NILAI KEEMPAT</label>
          <input type="text" id="stat_passion_label" name="stat_passion_label" class="form-control"
                 placeholder="Passion to Build" value="<?= e($s['stat_passion_label'] ?? '') ?>">
        </div>
      </div>
    </div>
  </div>

  <!-- SECTION 4: ABOUT ME -->
  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title">4. Tentang Saya (About Section)</h2>
        <p class="card-subtitle">Pernyataan utama, penjelasan detail, pendidikan, dan lokasi</p>
      </div>
    </div>
    <div class="card-body">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label" for="about_overline">OVERLINE ABOUT</label>
          <input type="text" id="about_overline" name="about_overline" class="form-control"
                 placeholder="GET TO KNOW ME" value="<?= e($s['about_overline'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="about_title">JUDUL ABOUT</label>
          <input type="text" id="about_title" name="about_title" class="form-control"
                 placeholder="About" value="<?= e($s['about_title'] ?? 'About') ?>">
        </div>

        <div class="form-group form-full">
          <label class="form-label" for="about_statement">QUOTE / STATEMENT UTAMA</label>
          <textarea id="about_statement" name="about_statement" class="form-control" rows="2"><?= e($s['about_statement'] ?? '') ?></textarea>
          <span class="form-hint">Pernyataan berukuran besar yang dicetak miring dengan tanda kutip emas</span>
        </div>

        <div class="form-group form-full">
          <label class="form-label" for="about_p1">PARAGRAF 1</label>
          <textarea id="about_p1" name="about_p1" class="form-control" rows="3"><?= e($s['about_p1'] ?? '') ?></textarea>
        </div>

        <div class="form-group form-full">
          <label class="form-label" for="about_p2">PARAGRAF 2</label>
          <textarea id="about_p2" name="about_p2" class="form-control" rows="3"><?= e($s['about_p2'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
          <label class="form-label" for="about_education">PENDIDIKAN</label>
          <input type="text" id="about_education" name="about_education" class="form-control"
                 placeholder="Teknik Informatika" value="<?= e($s['about_education'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="about_location">LOKASI</label>
          <input type="text" id="about_location" name="about_location" class="form-control"
                 placeholder="Indonesia" value="<?= e($s['about_location'] ?? '') ?>">
        </div>
      </div>
    </div>
  </div>

  <!-- SECTION 5: CONTACT & FOOTER -->
  <div class="card">
    <div class="card-header">
      <div>
        <h2 class="card-title">5. Kontak & Footer</h2>
        <p class="card-subtitle">Bagian ajakan kolaborasi dan hak cipta di bagian bawah halaman</p>
      </div>
    </div>
    <div class="card-body">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label" for="contact_overline">OVERLINE KONTAK</label>
          <input type="text" id="contact_overline" name="contact_overline" class="form-control"
                 placeholder="HAVE A PROJECT IN MIND?" value="<?= e($s['contact_overline'] ?? '') ?>">
        </div>

        <div class="form-group">
          <label class="form-label" for="contact_email">EMAIL KONTAK</label>
          <input type="email" id="contact_email" name="contact_email" class="form-control"
                 placeholder="hello@example.com" value="<?= e($s['contact_email'] ?? '') ?>">
        </div>

        <div class="form-group form-full">
          <label class="form-label" for="contact_title">JUDUL AJAKAN KONTAK</label>
          <input type="text" id="contact_title" name="contact_title" class="form-control"
                 placeholder="Let's build something great together." value="<?= e($s['contact_title'] ?? '') ?>">
        </div>

        <div class="form-group form-full">
          <label class="form-label" for="contact_subtitle">SUBTITLE KONTAK</label>
          <textarea id="contact_subtitle" name="contact_subtitle" class="form-control" rows="2"><?= e($s['contact_subtitle'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
          <label class="form-label" for="contact_btn_text">TEKS TOMBOL UTAMA (DEFAULT: GET IN TOUCH)</label>
          <input type="text" id="contact_btn_text" name="contact_btn_text" class="form-control"
                 placeholder="Get In Touch" value="<?= e($s['contact_btn_text'] ?? 'Get In Touch') ?>">
          <small class="form-hint">Teks yang ditampilkan pada tombol emas di panel kontak.</small>
        </div>

        <div class="form-group">
          <label class="form-label" for="contact_btn_url">LINK / URL TOMBOL UTAMA</label>
          <input type="text" id="contact_btn_url" name="contact_btn_url" class="form-control"
                 placeholder="https://mail.google.com/... atau https://wa.me/..." value="<?= e($s['contact_btn_url'] ?? '') ?>">
          <div style="display:flex; gap:6px; flex-wrap:wrap; margin-top:8px;">
            <button type="button" class="btn btn-sm btn-outline" style="font-size:11px; padding:4px 9px;" onclick="setContactUrlPreset('gmail')">
              ✉ Buka Gmail Web
            </button>
            <button type="button" class="btn btn-sm btn-outline" style="font-size:11px; padding:4px 9px;" onclick="setContactUrlPreset('whatsapp')">
              💬 Chat WhatsApp
            </button>
            <button type="button" class="btn btn-sm btn-outline" style="font-size:11px; padding:4px 9px;" onclick="setContactUrlPreset('mailto')">
              📫 App Mail (mailto:)
            </button>
          </div>
          <small class="form-hint" style="margin-top:6px; display:block;">
            <strong>Tips:</strong> Klik tombol cepat di atas untuk mengisi link otomatis. "Buka Gmail Web" membuka tab tulis email langsung di browser tanpa butuh aplikasi desktop.
          </small>
        </div>

        <div class="form-group form-full">
          <label class="form-label" for="footer_copyright">TEKS FOOTER COPYRIGHT</label>
          <input type="text" id="footer_copyright" name="footer_copyright" class="form-control"
                 placeholder="RIFANSYAH. ALL RIGHTS RESERVED." value="<?= e($s['footer_copyright'] ?? '') ?>">
        </div>
      </div>
    </div>
  </div>

  <!-- STICKY SAVE BUTTON -->
  <div style="position:sticky; bottom:20px; z-index:99; background:rgba(20,20,18,0.95); backdrop-filter:blur(10px); border:1px solid var(--border); border-radius:12px; padding:16px 24px; display:flex; justify-content:space-between; align-items:center;">
    <span style="font-size:13px; color:var(--muted);">Pastikan data telah sesuai sebelum menyimpan.</span>
    <button type="submit" class="btn btn-gold" style="padding:12px 28px;">
      Simpan Semua Pengaturan <span>↗</span>
    </button>
  </div>
</form>

<!-- MODAL CROP FOTO PROFIL -->
<div id="cropModal" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,0.85); backdrop-filter:blur(6px); align-items:center; justify-content:center; padding:20px;">
  <div style="width:100%; max-width:520px; background:#141412; border:1px solid var(--border); border-radius:14px; overflow:hidden; box-shadow:0 30px 90px rgba(0,0,0,0.75);">
    <div style="display:flex; justify-content:space-between; align-items:center; padding:16px 20px; border-bottom:1px solid var(--border);">
      <div>
        <h3 style="margin:0; font-size:16px; color:#f4f1eb;">Atur & Crop Foto Profil</h3>
        <p style="margin:3px 0 0; font-size:12px; color:var(--muted);">Geser foto dan atur zoom agar pas dengan bingkai hero</p>
      </div>
      <button type="button" onclick="closeCropModal(false)" style="background:none; border:none; color:#aaa; font-size:22px; cursor:pointer; line-height:1;">&times;</button>
    </div>

    <div style="padding:20px; display:flex; flex-direction:column; align-items:center; gap:16px;">
      <div id="cropViewport" style="position:relative; width:100%; max-width:428px; aspect-ratio:428/380; overflow:hidden; background:#090909; border:1px solid rgba(214,173,98,0.6); border-radius:4px; cursor:grab; touch-action:none; user-select:none;">
        <canvas id="cropCanvas" style="width:100%; height:100%; display:block;"></canvas>
        <!-- Garis bantu rule-of-thirds -->
        <div style="position:absolute; inset:0; pointer-events:none; background-image:linear-gradient(to right, rgba(255,255,255,0.14) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.14) 1px, transparent 1px); background-size:33.333% 33.333%;"></div>
        <!-- Simulasi area caption di bagian bawah -->
        <div style="position:absolute; left:0; right:0; bottom:0; padding:14px 16px; background:linear-gradient(180deg, rgba(9,9,9,0) 0%, rgba(9,9,9,0.75) 100%); pointer-events:none;">
          <div style="font-size:7px; letter-spacing:2px; color:#f0cf8b;">CREATIVE DEVELOPER</div>
          <div style="font-size:14px; font-weight:700; color:#f4f1eb; line-height:1.25;">Building ideas<br>into reality.</div>
        </div>
      </div>

      <div style="width:100%; max-width:428px; display:flex; align-items:center; gap:12px;">
        <span style="font-size:12px; color:var(--muted); white-space:nowrap;">Zoom</span>
        <input type="range" id="cropZoom" min="1" max="3" step="0.01" value="1" oninput="updateCropZoom(this.value)" style="flex:1; accent-color:#d6ad62;">
        <span id="cropZoomVal" style="font-size:12px; color:#d6ad62; min-width:38px; text-align:right;">100%</span>
        <button type="button" class="btn btn-sm btn-outline" onclick="resetCropTransform()">Reset</button>
      </div>
    </div>

    <div style="padding:14px 20px; border-top:1px solid var(--border); display:flex; justify-content:flex-end; gap:10px; background:#10100e;">
      <button type="button" class="btn btn-outline" onclick="closeCropModal(false)">Batal</button>
      <button type="button" class="btn btn-gold" onclick="applyCrop()">Gunakan Hasil Crop <span>✓</span></button>
    </div>
  </div>
</div>

<script>
function setContactUrlPreset(type) {
  const emailInput = document.getElementById('contact_email');
  const urlInput = document.getElementById('contact_btn_url');
  const email = (emailInput && emailInput.value.trim()) ? emailInput.value.trim() : 'rifansyah178@gmail.com';

  if (type === 'gmail') {
    urlInput.value = 'https://mail.google.com/mail/?view=cm&fs=1&to=' + encodeURIComponent(email);
  } else if (type === 'whatsapp') {
    const phone = prompt('Masukkan nomor WhatsApp Anda (contoh: 081234567890):', '08');
    if (phone) {
      let clean = phone.replace(/[^0-9]/g, '');
      if (clean.startsWith('0')) clean = '62' + clean.slice(1);
      urlInput.value = 'https://wa.me/' + clean;
    }
  } else if (type === 'mailto') {
    urlInput.value = 'mailto:' + email;
  }
}

// === FITUR CROP FOTO PROFIL (HTML5 Canvas) ===
const CROP_OUT_W = 856;
const CROP_OUT_H = 760;

let cropImage = null;
let cropOriginalSrc = '';
let cropBaseScale = 1;
let cropZoomFactor = 1;
let cropOffsetX = 0;
let cropOffsetY = 0;
let cropDragging = false;
let cropDragStartX = 0;
let cropDragStartY = 0;
let cropStartOffsetX = 0;
let cropStartOffsetY = 0;
let cropOpenedFromNewFile = false;

const cropModal = document.getElementById('cropModal');
const cropViewport = document.getElementById('cropViewport');
const cropCanvas = document.getElementById('cropCanvas');
const cropCtx = cropCanvas.getContext('2d');
const cropZoomInput = document.getElementById('cropZoom');
const cropZoomVal = document.getElementById('cropZoomVal');

function handleProfilePhotoSelect(input) {
  if (!input.files || !input.files[0]) return;
  const file = input.files[0];
  if (file.size > 5 * 1024 * 1024) {
    alert('Ukuran foto profil maksimal 5MB.');
    input.value = '';
    return;
  }
  const reader = new FileReader();
  reader.onload = function(e) {
    cropOpenedFromNewFile = true;
    cropOriginalSrc = e.target.result;
    loadCropImage(cropOriginalSrc);
  };
  reader.readAsDataURL(file);
}

function openCropModalFromCurrent() {
  const previewImg = document.getElementById('profilePhotoPreviewImg');
  const src = cropOriginalSrc || (previewImg && previewImg.src ? previewImg.src : '');
  if (!src) return;
  cropOpenedFromNewFile = false;
  loadCropImage(src);
}

function loadCropImage(src) {
  const img = new Image();
  img.crossOrigin = 'anonymous';
  img.onload = function() {
    cropImage = img;
    cropModal.style.display = 'flex';
    document.body.style.overflow = 'hidden';

    cropCanvas.width = CROP_OUT_W;
    cropCanvas.height = CROP_OUT_H;

    resetCropTransform();
  };
  img.onerror = function() {
    alert('Gagal memuat gambar untuk di-crop.');
  };
  img.src = src;
}

function resetCropTransform() {
  if (!cropImage) return;
  const scaleX = CROP_OUT_W / cropImage.naturalWidth;
  const scaleY = CROP_OUT_H / cropImage.naturalHeight;
  cropBaseScale = Math.max(scaleX, scaleY);
  cropZoomFactor = 1;
  cropZoomInput.value = '1';
  cropZoomVal.textContent = '100%';
  cropOffsetX = 0;
  cropOffsetY = 0;
  clampCropOffset();
  renderCropCanvas();
}

function updateCropZoom(val) {
  cropZoomFactor = parseFloat(val) || 1;
  cropZoomVal.textContent = Math.round(cropZoomFactor * 100) + '%';
  clampCropOffset();
  renderCropCanvas();
}

function clampCropOffset() {
  if (!cropImage) return;
  const drawW = cropImage.naturalWidth * cropBaseScale * cropZoomFactor;
  const drawH = cropImage.naturalHeight * cropBaseScale * cropZoomFactor;
  const maxX = Math.max(0, (drawW - CROP_OUT_W) / 2);
  const maxY = Math.max(0, (drawH - CROP_OUT_H) / 2);
  cropOffsetX = Math.max(-maxX, Math.min(maxX, cropOffsetX));
  cropOffsetY = Math.max(-maxY, Math.min(maxY, cropOffsetY));
}

function renderCropCanvas() {
  if (!cropImage) return;
  cropCtx.clearRect(0, 0, CROP_OUT_W, CROP_OUT_H);
  cropCtx.fillStyle = '#090909';
  cropCtx.fillRect(0, 0, CROP_OUT_W, CROP_OUT_H);

  const drawW = cropImage.naturalWidth * cropBaseScale * cropZoomFactor;
  const drawH = cropImage.naturalHeight * cropBaseScale * cropZoomFactor;
  const drawX = (CROP_OUT_W - drawW) / 2 + cropOffsetX;
  const drawY = (CROP_OUT_H - drawH) / 2 + cropOffsetY;

  cropCtx.imageSmoothingEnabled = true;
  cropCtx.imageSmoothingQuality = 'high';
  cropCtx.drawImage(cropImage, drawX, drawY, drawW, drawH);
}

function closeCropModal(applied) {
  cropModal.style.display = 'none';
  document.body.style.overflow = '';
  if (!applied && cropOpenedFromNewFile) {
    const fileInput = document.getElementById('profile_photo');
    if (fileInput) fileInput.value = '';
    cropOpenedFromNewFile = false;
  }
}

function applyCrop() {
  if (!cropImage) return;
  renderCropCanvas();
  const dataUrl = cropCanvas.toDataURL('image/jpeg', 0.92);

  document.getElementById('profilePhotoCroppedInput').value = dataUrl;
  const previewImg = document.getElementById('profilePhotoPreviewImg');
  const placeholder = document.getElementById('profilePhotoPlaceholder');
  const openCropBtn = document.getElementById('openCropBtn');
  const croppedBadge = document.getElementById('croppedBadge');
  const fileInput = document.getElementById('profile_photo');

  previewImg.src = dataUrl;
  previewImg.style.display = 'block';
  if (placeholder) placeholder.style.display = 'none';
  if (openCropBtn) openCropBtn.style.display = 'inline-flex';
  if (croppedBadge) croppedBadge.style.display = 'inline';

  if (fileInput) fileInput.value = '';

  const removeCheckbox = document.querySelector('input[name="remove_profile_photo"]');
  if (removeCheckbox) removeCheckbox.checked = false;

  closeCropModal(true);
}

function getPointerPos(e) {
  if (e.touches && e.touches.length > 0) {
    return { x: e.touches[0].clientX, y: e.touches[0].clientY };
  }
  return { x: e.clientX, y: e.clientY };
}

function startCropDrag(e) {
  if (!cropImage) return;
  cropDragging = true;
  cropViewport.style.cursor = 'grabbing';
  const pos = getPointerPos(e);
  cropDragStartX = pos.x;
  cropDragStartY = pos.y;
  cropStartOffsetX = cropOffsetX;
  cropStartOffsetY = cropOffsetY;
}

function moveCropDrag(e) {
  if (!cropDragging || !cropImage) return;
  e.preventDefault();
  const rect = cropViewport.getBoundingClientRect();
  const ratioX = CROP_OUT_W / rect.width;
  const ratioY = CROP_OUT_H / rect.height;
  const pos = getPointerPos(e);
  cropOffsetX = cropStartOffsetX + (pos.x - cropDragStartX) * ratioX;
  cropOffsetY = cropStartOffsetY + (pos.y - cropDragStartY) * ratioY;
  clampCropOffset();
  renderCropCanvas();
}

function endCropDrag() {
  cropDragging = false;
  cropViewport.style.cursor = 'grab';
}

cropViewport.addEventListener('mousedown', startCropDrag);
window.addEventListener('mousemove', moveCropDrag);
window.addEventListener('mouseup', endCropDrag);
cropViewport.addEventListener('touchstart', startCropDrag, { passive: true });
window.addEventListener('touchmove', moveCropDrag, { passive: false });
window.addEventListener('touchend', endCropDrag);

cropViewport.addEventListener('wheel', function(e) {
  if (!cropImage) return;
  e.preventDefault();
  const delta = e.deltaY < 0 ? 0.08 : -0.08;
  const next = Math.max(1, Math.min(3, cropZoomFactor + delta));
  cropZoomInput.value = next.toFixed(2);
  updateCropZoom(next);
}, { passive: false });
</script>

<?php require_once __DIR__ . '/footer.php'; ?>

