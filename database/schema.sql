-- Schema Database Portofolio Luxury Black & Gold (MySQL)
-- Gunakan file ini jika meng-host pada hosting berbasis MySQL / cPanel phpMyAdmin

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `settings` (
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `projects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `category` varchar(50) NOT NULL DEFAULT 'web',
  `category_label` varchar(100) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text,
  `tags` varchar(255) DEFAULT NULL,
  `link_url` varchar(255) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `skills` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `percentage` int(11) DEFAULT 75,
  `symbol` varchar(50) DEFAULT '⌘',
  `display_order` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Default Admin: username: admin, password: admin123
INSERT INTO `users` (`id`, `username`, `password`, `email`) VALUES
(1, 'admin', '$2y$10$bY/2Hq9p5Jv.d8JbH4y6teMvPjS90Dk5wN7b3s6kQy9L1W1rZfHym', 'hello@example.com')
ON DUPLICATE KEY UPDATE `username`=`username`;

-- Seed Settings
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_title', 'Rifansyah — Web Developer Portfolio'),
('meta_description', 'Portofolio Rifansyah — Web Developer & Full Stack Developer.'),
('brand_name', 'rifan.'),
('brand_mark', 'R'),
('status_text', 'AVAILABLE FOR OPPORTUNITIES'),
('hero_overline', 'HELLO, I\'M'),
('hero_name', 'Rifansyah'),
('hero_roles', 'Web Developer, Full Stack Developer, Problem Solver'),
('hero_description', 'Saya membangun pengalaman digital yang fungsional, responsif, dan berorientasi pada kebutuhan pengguna. Tertarik mengubah ide menjadi produk web yang berdampak.'),
('hero_github', 'https://github.com/'),
('hero_linkedin', 'https://linkedin.com/'),
('hero_email', 'hello@example.com'),
('hero_year', 'PORTFOLIO / 2026'),
('hero_location', 'BASED IN INDONESIA'),
('note_title', 'Clean code.'),
('note_subtitle', 'Meaningful design.'),
('stat_projects_count', '3'),
('stat_projects_label', 'Featured Projects'),
('stat_tech_count', '5'),
('stat_tech_label', 'Technologies'),
('stat_curiosity', '∞'),
('stat_curiosity_label', 'Curiosity to Learn'),
('stat_passion', '100%'),
('stat_passion_label', 'Passion to Build'),
('about_overline', 'GET TO KNOW ME'),
('about_title', 'About Me'),
('about_statement', 'I turn complex problems into simple digital experiences.'),
('about_p1', 'Saya adalah individu yang memiliki ketertarikan pada pengembangan aplikasi web, teknologi, dan pemecahan masalah. Saya menikmati proses membangun aplikasi dari perencanaan, pengembangan antarmuka, hingga pengolahan data di sisi backend.'),
('about_p2', 'Fokus saya adalah terus mengembangkan kemampuan sebagai Web Developer / Full Stack Developer melalui proyek nyata dan pembelajaran berkelanjutan.'),
('about_education', 'Teknik Informatika'),
('about_location', 'Indonesia'),
('contact_overline', 'HAVE A PROJECT IN MIND?'),
('contact_title', 'Let\'s build something great together.'),
('contact_subtitle', 'Punya ide, peluang kolaborasi, atau ingin berdiskusi? Saya terbuka untuk terhubung.'),
('contact_email', 'hello@example.com'),
('contact_btn_text', 'Get In Touch'),
('contact_btn_url', ''),
('footer_copyright', 'RIFANSYAH. ALL RIGHTS RESERVED.')
ON DUPLICATE KEY UPDATE `setting_value`=VALUES(`setting_value`);

-- Seed Skills
INSERT INTO `skills` (`id`, `category`, `description`, `percentage`, `symbol`, `display_order`) VALUES
(1, 'Frontend', 'HTML5 · CSS3 · JavaScript · Bootstrap', 85, '⌘', 1),
(2, 'Backend', 'PHP · Laravel · REST API', 75, '〈/〉', 2),
(3, 'Database', 'MySQL · Database Design', 75, '▤', 3),
(4, 'Tools & Others', 'Git · GitHub · Python · TensorFlow', 70, '✳', 4)
ON DUPLICATE KEY UPDATE `category`=VALUES(`category`);

-- Seed Projects
INSERT INTO `projects` (`id`, `title`, `category`, `category_label`, `subtitle`, `description`, `tags`, `link_url`, `image_url`, `display_order`, `is_active`) VALUES
(1, 'Sistem Informasi Kelurahan Awipari', 'web', '01 / WEB APP', 'Web Application · Complaint Management', 'Aplikasi informasi kelurahan dengan fitur pengaduan masyarakat dan pengelolaan status laporan.', 'PHP, MySQL, Bootstrap', '#contact', '', 1, 1),
(2, 'Analisis Topik Keluhan Shopee', 'ai', '02 / DATA SCIENCE', 'Natural Language Processing · Topic Modeling', 'Eksplorasi ulasan pengguna untuk menemukan pola topik keluhan menggunakan metode Latent Dirichlet Allocation.', 'Python, LDA, NLP', '#contact', '', 2, 1),
(3, 'Deteksi Kondisi Serat Kaos', 'ai', '03 / MACHINE LEARNING', 'Computer Vision · Desktop App', 'Aplikasi desktop untuk melakukan klasifikasi kondisi serat kain menggunakan model CNN / EfficientNet.', 'Python, TensorFlow, Tkinter', '#contact', '', 3, 1)
ON DUPLICATE KEY UPDATE `title`=VALUES(`title`);

