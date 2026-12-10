<?php
/**
 * ArtSpotlight — Public Site Header Template
 * File: includes/header.php
 */
if (!isset($base_path)) {
    $base_path = '';
}
if (!isset($page_title)) {
    $page_title = 'ArtSpotlight — Artist Information Portal';
}
if (!isset($current_page)) {
    $current_page = '';
}
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo sanitize($page_title); ?></title>
  <meta name="description" content="ArtSpotlight — Discover verified local artists, vocalists, painters, dancers, and musicians. Real-time updates and portfolio curation.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo (!empty($base_path) ? rtrim($base_path, '/') . '/' : ''); ?>assets/css/style.css">
  <link rel="icon" type="image/svg+xml" href="<?php echo (!empty($base_path) ? rtrim($base_path, '/') . '/' : ''); ?>assets/images/logo.svg">
</head>
<body>

<header class="site-header">
  <div class="container navbar">
    <!-- Brand Logo -->
    <a href="<?php echo $base_path; ?>index.php" class="brand-logo" style="text-decoration:none;">
      <div style="width:40px; height:40px; border-radius:12px; background:linear-gradient(135deg, #7c3aed, #4f46e5, #0ea5e9); display:flex; align-items:center; justify-content:center; color:#fde047; font-size:20px; font-weight:900; box-shadow:0 4px 12px rgba(124,58,237,0.25);">
        ✦
      </div>
      <div>
        <div style="font-size:20px; font-weight:900; color:#0f172a; letter-spacing:-0.5px; line-height:1.1;">
          Art<span style="color:#7c3aed;">Spotlight</span>
        </div>
        <div style="font-size:9px; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#64748b;">
          Discover Talent &bull; Explore Art
        </div>
      </div>
    </a>

    <!-- Mobile Hamburger Toggle -->
    <button class="mobile-toggle" id="mobileMenuToggle" aria-label="Toggle navigation">
      ☰
    </button>

    <!-- Main Navigation Links -->
    <ul class="nav-links" id="navLinks">
      <li>
        <a href="<?php echo $base_path; ?>index.php" class="nav-link <?php echo ($current_page === 'home') ? 'active' : ''; ?>">
          Home
        </a>
      </li>
      <li>
        <a href="<?php echo $base_path; ?>artists.php" class="nav-link <?php echo ($current_page === 'artists') ? 'active' : ''; ?>">
          Explore Artists
        </a>
      </li>
      <li>
        <a href="<?php echo $base_path; ?>index.php#categories" class="nav-link">
          Categories
        </a>
      </li>
      <li>
        <a href="<?php echo $base_path; ?>about.php" class="nav-link <?php echo ($current_page === 'about') ? 'active' : ''; ?>">
          How It Works
        </a>
      </li>
      <li>
        <a href="<?php echo $base_path; ?>contact.php" class="nav-link <?php echo ($current_page === 'contact') ? 'active' : ''; ?>">
          Contact Desk
        </a>
      </li>
      
      <!-- Artist Portal Link -->
      <li>
        <?php if (isset($_SESSION['artist_logged_in']) && $_SESSION['artist_logged_in'] === true): ?>
          <a href="<?php echo $base_path; ?>artist/dashboard.php" class="nav-link" style="color:#7c3aed; font-weight:700; background:#f5f3ff;">
            ✦ Artist: <?php echo sanitize($_SESSION['artist_name'] ?? 'Dashboard'); ?>
          </a>
        <?php else: ?>
          <a href="<?php echo $base_path; ?>artist/login.php" class="nav-link" style="font-weight:600;">
            Artist Portal
          </a>
        <?php endif; ?>
      </li>

      <!-- Admin Login Link -->
      <li>
        <?php if (is_admin_logged_in()): ?>
          <a href="<?php echo $base_path; ?>admin/dashboard.php" class="btn-admin-nav">
            ★ Admin Control
          </a>
        <?php else: ?>
          <a href="<?php echo $base_path; ?>admin/login.php" class="btn-admin-nav">
            Admin Login
          </a>
        <?php endif; ?>
      </li>
    </ul>
  </div>
</header>
<main>
