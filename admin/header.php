<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

$currentUser = get_logged_in_user();
$currentPage = basename($_SERVER['PHP_SELF']);
$flash = get_flash();
$siteBrandName = get_setting('brand_name', 'rifan.');
$siteBrandMark = get_setting('brand_mark', 'R');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? e($pageTitle) . ' — ' : '' ?>Admin Portfolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/admin.css">
</head>
<body>
  <div class="admin-layout">
    <!-- SIDEBAR -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <aside class="admin-sidebar" id="adminSidebar">
      <div class="sidebar-header">
        <a href="index.php" class="brand">
          <span class="brand-mark"><?= e($siteBrandMark) ?></span>
          <span><?= e(rtrim($siteBrandName, '.')) ?><span class="gold">.admin</span></span>
        </a>
      </div>

      <nav class="admin-nav">
        <a href="index.php" class="nav-item <?= $currentPage === 'index.php' ? 'active' : '' ?>">
          <span class="nav-item-icon">⌘</span>
          <span>Dashboard</span>
        </a>
        <a href="projects.php" class="nav-item <?= ($currentPage === 'projects.php' || $currentPage === 'project-form.php') ? 'active' : '' ?>">
          <span class="nav-item-icon">⚡</span>
          <span>Kelola Proyek</span>
        </a>
        <a href="profile.php" class="nav-item <?= $currentPage === 'profile.php' ? 'active' : '' ?>">
          <span class="nav-item-icon">✦</span>
          <span>Profil & Deskripsi</span>
        </a>
        <a href="skills.php" class="nav-item <?= $currentPage === 'skills.php' ? 'active' : '' ?>">
          <span class="nav-item-icon">✳</span>
          <span>Kelola Skills</span>
        </a>
        <a href="password.php" class="nav-item <?= $currentPage === 'password.php' ? 'active' : '' ?>">
          <span class="nav-item-icon">🔒</span>
          <span>Akun & Password</span>
        </a>
      </nav>

      <div class="sidebar-footer">
        <div class="user-info">
          <span class="user-name"><?= e($currentUser['username'] ?? 'Admin') ?></span>
          <span class="user-role">SUPER ADMIN</span>
        </div>
        <a href="logout.php" class="logout-btn" title="Keluar / Logout" onclick="return confirm('Apakah Anda yakin ingin keluar?')">⏻</a>
      </div>
    </aside>

    <!-- MAIN WRAPPER -->
    <div class="admin-main">
      <header class="admin-topbar">
        <div style="display:flex; align-items:center; gap:16px;">
          <button class="menu-toggle-btn" id="sidebarToggle" aria-label="Toggle Sidebar">☰</button>
          <h1 class="page-title"><?= isset($pageTitle) ? e($pageTitle) : 'Admin Panel' ?></h1>
        </div>
        <div class="topbar-actions">
          <a href="../index.php" target="_blank" class="view-site-link">
            <span>Lihat Website</span>
            <span>↗</span>
          </a>
        </div>
      </header>

      <main class="admin-content">
        <?php if ($flash): ?>
          <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
            <span><?= $flash['type'] === 'success' ? '✓' : '⚠' ?></span>
            <span><?= e($flash['message']) ?></span>
          </div>
        <?php endif; ?>

