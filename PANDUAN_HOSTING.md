# 📖 PANDUAN LENGKAP PORTOFOLIO LUXURY BLACK & GOLD (PHP VERSION)

Portofolio ini telah dirombak menjadi website dinamis berbasis **PHP** dengan **Panel Admin modern** yang mendukung pengelolaan konten (deskripsi profil, hero, skills, kontak) dan manajemen proyek (tambah, edit, hapus, upload screenshot).

---

## 🚀 1. Cara Menjalankan di Komputer Lokal (Localhost)

Anda tidak wajib menginstall XAMPP jika sudah memiliki PHP di terminal/CMD:

1. Buka folder ini di terminal atau VS Code.
2. Jalankan perintah server bawaan PHP:
   ```bash
   php -S localhost:8000
   ```
3. Buka browser:
   - **Website Portofolio:** [http://localhost:8000](http://localhost:8000)
   - **Halaman Admin:** [http://localhost:8000/admin](http://localhost:8000/admin)

> **Kredensial Default Admin:**
> - **Username:** `admin`
> - **Password:** `admin123`
> *(Segera ubah password di menu "Akun & Password" setelah login demi keamanan)*

---

## 🌐 2. Panduan Upload ke Hosting (cPanel / Shared Hosting)

### Opsi A: Menggunakan SQLite (Paling Mudah, Tanpa Setup Database)
Secara default, website ini menggunakan **SQLite** (`database/portfolio.sqlite`).
1. Kompres semua file di dalam folder ini menjadi `.zip`.
2. Buka **cPanel** -> **File Manager** -> masuk ke folder `public_html`.
3. Upload file `.zip` lalu **Extract**.
4. Selesai! Website langsung aktif dan berjalan otomatis tanpa perlu membuat database atau user di cPanel.

### Opsi B: Menggunakan MySQL (Opsional jika ingin database MySQL)
Jika Anda lebih memilih database MySQL di cPanel:
1. Buat database baru di cPanel (**MySQL Databases**).
2. Buka **phpMyAdmin**, pilih database tersebut, lalu klik tab **Import** dan upload file:
   `database/schema.sql`
3. Buka file `includes/config.php`, ubah bagian:
   ```php
   define('DB_TYPE', 'mysql');
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'nama_database_anda');
   define('DB_USER', 'user_database_anda');
   define('DB_PASS', 'password_database_anda');
   ```

---

## 🛠️ 3. Fitur Halaman Admin (`/admin`)

1. **Dashboard:**
   - Ringkasan total proyek, status proyek aktif/nonaktif, jumlah skill, dan status ketersediaan.
   - Tabel proyek terkini dengan aksi cepat (Edit & Hapus).

2. **Kelola Proyek (`projects.php` & `project-form.php`):**
   - **Tambah Proyek Baru:** Masukkan judul, kategori (`Web App`, `AI / Data`, `Mobile`, dll), subjudul, deskripsi, tag teknologi, dan tautan demo/github.
   - **Upload Screenshot:** Upload gambar hasil karya (JPG, PNG, WEBP). Jika tidak diupload, website otomatis menggunakan artwork grafis bawaan Luxury Black & Gold.
   - **Edit & Hapus Proyek:** Perbarui informasi atau hapus proyek kapan saja.
   - **Urutan & Status:** Tentukan urutan tampil dan toggle aktif/nonaktif.

3. **Profil & Deskripsi (`profile.php`):**
   - Mengubah nama lengkap, logo brand, inisial bulatan emas.
   - Mengubah teks sapaan (Overline), badge status ketersediaan.
   - Mengubah teks animasi profesi yang mengetik otomatis (bisa ditambah/diubah sesuka hati, dipisahkan koma).
   - Mengubah deskripsi profil hero dan link sosial media (GitHub, LinkedIn, Email).
   - Mengubah teks pernyataan utama (Quote Statement), paragraf deskripsi tentang saya, riwayat pendidikan, dan lokasi.
   - Mengubah kontak & teks hak cipta (footer).

4. **Kelola Skills (`skills.php`):**
   - Tambah atau edit kategori keahlian (Frontend, Backend, Database, Tools, AI, dll).
   - Atur persentase penguasaan (0 - 100%) dan simbol/ikon kartu.

5. **Akun & Keamanan (`password.php`):**
   - Mengubah username dan email admin.
   - Mengubah kata sandi (password) admin dengan verifikasi password lama & hashing bcrypt yang aman.
   - Dilengkapi proteksi CSRF Token pada setiap formulir.

---

## 📁 Struktur Direktori

```text
├── admin/                      # Halaman Panel Admin
│   ├── css/admin.css          # Desain antarmuka admin Black & Gold
│   ├── footer.php             # Komponen footer admin
│   ├── header.php             # Navigasi & layout admin
│   ├── index.php              # Dashboard ringkasan
│   ├── login.php              # Halaman login aman
│   ├── logout.php             # Logout session
│   ├── password.php           # Pengaturan username & password
│   ├── profile.php            # Edit deskripsi & konten profil
│   ├── project-form.php       # Form tambah & edit proyek + upload gambar
│   ├── projects.php           # Daftar & manajemen proyek
│   └── skills.php             # Manajemen kartu skills
├── database/                   # Direktori Database
│   ├── .htaccess              # Perlindungan akses langsung file database
│   ├── portfolio.sqlite       # Database SQLite (siap pakai)
│   └── schema.sql             # SQL Dump untuk pengguna MySQL
├── includes/                   # Core Helpers & Konfigurasi
│   ├── auth.php               # Otentikasi & session guard
│   ├── config.php             # Pengaturan DB, path upload, CSRF helper
│   └── db.php                 # Koneksi PDO & query functions
├── uploads/projects/           # Tempat file screenshot proyek tersimpan
├── .htaccess                   # Konfigurasi Apache / Litespeed
├── index.php                   # Halaman Utama Portofolio Dinamis
├── style.css                   # Gaya CSS Utama Luxury Black & Gold
├── script.js                   # Interaksi scroll, animasi ketik, dan filter
└── PANDUAN_HOSTING.md          # Panduan ini
```

