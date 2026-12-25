<?php
/**
 * Koneksi Database & Query Helpers (PDO)
 */
require_once __DIR__ . '/config.php';

function get_db() {
    static $pdo = null;

    if ($pdo === null) {
        try {
            if (DB_TYPE === 'sqlite') {
                $dbPath = SQLITE_FILE;
                $isNew = !file_exists($dbPath);
                $pdo = new PDO('sqlite:' . $dbPath);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

                if ($isNew || filesize($dbPath) === 0) {
                    init_sqlite_database($pdo);
                }
            } else {
                $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
                $pdo = new PDO($dsn, DB_USER, DB_PASS);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            }
        } catch (PDOException $e) {
            die('Gagal terhubung ke database: ' . htmlspecialchars($e->getMessage()));
        }
    }

    return $pdo;
}

/**
 * Inisialisasi tabel dan seed data awal jika menggunakan SQLite
 */
function init_sqlite_database($pdo) {
    // Tabel Pengguna (Admin)
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            username TEXT UNIQUE NOT NULL,
            password TEXT NOT NULL,
            email TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
    ");

    // Tabel Pengaturan / Profil
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS settings (
            setting_key TEXT PRIMARY KEY,
            setting_value TEXT
        );
    ");

    // Tabel Proyek
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS projects (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            category TEXT NOT NULL,
            category_label TEXT,
            subtitle TEXT,
            description TEXT,
            tags TEXT,
            link_url TEXT,
            image_url TEXT,
            display_order INTEGER DEFAULT 0,
            is_active INTEGER DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        );
    ");

    // Tabel Skills
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS skills (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            category TEXT NOT NULL,
            description TEXT NOT NULL,
            percentage INTEGER DEFAULT 75,
            symbol TEXT DEFAULT '⌘',
            display_order INTEGER DEFAULT 0
        );
    ");

    // Seed Admin Default: user = admin, pass = admin123
    $defaultPassHash = password_hash('admin123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT OR IGNORE INTO users (username, password, email) VALUES (?, ?, ?)");
    $stmt->execute(['admin', $defaultPassHash, 'hello@example.com']);

    // Seed Settings
    $defaultSettings = [
        'site_title' => 'Rifansyah — Web Developer Portfolio',
        'meta_description' => 'Portofolio Rifansyah — Web Developer & Full Stack Developer.',
        'brand_name' => 'rifan.',
        'brand_mark' => 'R',
        'status_text' => 'AVAILABLE FOR OPPORTUNITIES',
        'hero_overline' => "HELLO, I'M",
        'hero_name' => 'Rifansyah',
        'hero_roles' => 'Web Developer, Full Stack Developer, Problem Solver',
        'hero_description' => 'Saya membangun pengalaman digital yang fungsional, responsif, dan berorientasi pada kebutuhan pengguna. Tertarik mengubah ide menjadi produk web yang berdampak.',
        'hero_github' => 'https://github.com/',
        'hero_linkedin' => 'https://linkedin.com/',
        'hero_email' => 'hello@example.com',
        'hero_year' => 'PORTFOLIO / 2026',
        'hero_location' => 'BASED IN INDONESIA',
        'note_title' => 'Clean code.',
        'note_subtitle' => 'Meaningful design.',
        
        // Stats
        'stat_projects_count' => '3',
        'stat_projects_label' => 'Featured Projects',
        'stat_tech_count' => '5',
        'stat_tech_label' => 'Technologies',
        'stat_curiosity' => '∞',
        'stat_curiosity_label' => 'Curiosity to Learn',
        'stat_passion' => '100%',
        'stat_passion_label' => 'Passion to Build',

        // About section
        'about_overline' => 'GET TO KNOW ME',
        'about_title' => 'About Me',
        'about_statement' => 'I turn complex problems into simple digital experiences.',
        'about_p1' => 'Saya adalah individu yang memiliki ketertarikan pada pengembangan aplikasi web, teknologi, dan pemecahan masalah. Saya menikmati proses membangun aplikasi dari perencanaan, pengembangan antarmuka, hingga pengolahan data di sisi backend.',
        'about_p2' => 'Fokus saya adalah terus mengembangkan kemampuan sebagai Web Developer / Full Stack Developer melalui proyek nyata dan pembelajaran berkelanjutan.',
        'about_education' => 'Teknik Informatika',
        'about_location' => 'Indonesia',

        // Contact section
        'contact_overline' => 'HAVE A PROJECT IN MIND?',
        'contact_title' => "Let's build something great together.",
        'contact_subtitle' => 'Punya ide, peluang kolaborasi, atau ingin berdiskusi? Saya terbuka untuk terhubung.',
        'contact_email' => 'hello@example.com',
        'contact_btn_text' => 'Get In Touch',
        'contact_btn_url' => '',
        'footer_copyright' => 'RIFANSYAH. ALL RIGHTS RESERVED.'
    ];

    $insertSetting = $pdo->prepare("INSERT OR REPLACE INTO settings (setting_key, setting_value) VALUES (?, ?)");
    foreach ($defaultSettings as $k => $v) {
        $insertSetting->execute([$k, $v]);
    }

    // Seed Skills
    $defaultSkills = [
        ['category' => 'Frontend', 'description' => 'HTML5 · CSS3 · JavaScript · Bootstrap', 'percentage' => 85, 'symbol' => '⌘', 'display_order' => 1],
        ['category' => 'Backend', 'description' => 'PHP · Laravel · REST API', 'percentage' => 75, 'symbol' => '〈/〉', 'display_order' => 2],
        ['category' => 'Database', 'description' => 'MySQL · Database Design', 'percentage' => 75, 'symbol' => '▤', 'display_order' => 3],
        ['category' => 'Tools & Others', 'description' => 'Git · GitHub · Python · TensorFlow', 'percentage' => 70, 'symbol' => '✳', 'display_order' => 4],
    ];

    $insertSkill = $pdo->prepare("INSERT INTO skills (category, description, percentage, symbol, display_order) VALUES (?, ?, ?, ?, ?)");
    foreach ($defaultSkills as $s) {
        $insertSkill->execute([$s['category'], $s['description'], $s['percentage'], $s['symbol'], $s['display_order']]);
    }

    // Seed Projects
    $defaultProjects = [
        [
            'title' => 'Sistem Informasi Kelurahan Awipari',
            'category' => 'web',
            'category_label' => '01 / WEB APP',
            'subtitle' => 'Web Application · Complaint Management',
            'description' => 'Aplikasi informasi kelurahan dengan fitur pengaduan masyarakat dan pengelolaan status laporan.',
            'tags' => 'PHP, MySQL, Bootstrap',
            'link_url' => '#contact',
            'image_url' => '',
            'display_order' => 1,
            'is_active' => 1
        ],
        [
            'title' => 'Analisis Topik Keluhan Shopee',
            'category' => 'ai',
            'category_label' => '02 / DATA SCIENCE',
            'subtitle' => 'Natural Language Processing · Topic Modeling',
            'description' => 'Eksplorasi ulasan pengguna untuk menemukan pola topik keluhan menggunakan metode Latent Dirichlet Allocation.',
            'tags' => 'Python, LDA, NLP',
            'link_url' => '#contact',
            'image_url' => '',
            'display_order' => 2,
            'is_active' => 1
        ],
        [
            'title' => 'Deteksi Kondisi Serat Kaos',
            'category' => 'ai',
            'category_label' => '03 / MACHINE LEARNING',
            'subtitle' => 'Computer Vision · Desktop App',
            'description' => 'Aplikasi desktop untuk melakukan klasifikasi kondisi serat kain menggunakan model CNN / EfficientNet.',
            'tags' => 'Python, TensorFlow, Tkinter',
            'link_url' => '#contact',
            'image_url' => '',
            'display_order' => 3,
            'is_active' => 1
        ]
    ];

    $insertProject = $pdo->prepare("INSERT INTO projects (title, category, category_label, subtitle, description, tags, link_url, image_url, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    foreach ($defaultProjects as $p) {
        $insertProject->execute([
            $p['title'],
            $p['category'],
            $p['category_label'],
            $p['subtitle'],
            $p['description'],
            $p['tags'],
            $p['link_url'],
            $p['image_url'],
            $p['display_order'],
            $p['is_active']
        ]);
    }
}

/**
 * Mengambil semua setting dalam bentuk associative array [key => value]
 */
function get_all_settings() {
    $db = get_db();
    $stmt = $db->query("SELECT setting_key, setting_value FROM settings");
    $settings = [];
    while ($row = $stmt->fetch()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    return $settings;
}

/**
 * Mengambil 1 setting spesifik
 */
function get_setting($key, $default = '') {
    $db = get_db();
    $stmt = $db->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
    $stmt->execute([$key]);
    $res = $stmt->fetchColumn();
    return ($res !== false) ? $res : $default;
}

/**
 * Update 1 setting
 */
function update_setting($key, $value) {
    $db = get_db();
    $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON CONFLICT(setting_key) DO UPDATE SET setting_value = excluded.setting_value");
    // Fallback if MySQL
    if (DB_TYPE === 'mysql') {
        $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
    }
    return $stmt->execute([$key, $value]);
}

/**
 * Ambil semua proyek (untuk frontend atau admin)
 */
function get_all_projects($only_active = true) {
    $db = get_db();
    $sql = "SELECT * FROM projects";
    if ($only_active) {
        $sql .= " WHERE is_active = 1";
    }
    $sql .= " ORDER BY display_order ASC, id DESC";
    return $db->query($sql)->fetchAll();
}

/**
 * Ambil proyek berdasarkan ID
 */
function get_project_by_id($id) {
    $db = get_db();
    $stmt = $db->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Ambil semua skill
 */
function get_all_skills() {
    $db = get_db();
    return $db->query("SELECT * FROM skills ORDER BY display_order ASC, id ASC")->fetchAll();
}

