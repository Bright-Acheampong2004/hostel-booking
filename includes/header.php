<?php
require_once __DIR__ . '/auth.php';
$page_title = $page_title ?? ($pageTitle ?? 'Hostel Booking');
$base_path  = $base_path ?? '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= e($page_title) ?></title>
  <link rel="stylesheet" href="<?= $base_path ?>assets/css/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= $base_path ?>index.php">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <path d="M3 10.5 12 3l9 7.5V21H3z"/><path d="M9 21v-6h6v6"/>
    </svg>
    Hostel Booking
  </a>

  <button class="menu-toggle" id="menuToggle" type="button" aria-label="Toggle navigation" aria-expanded="false" aria-controls="main-nav">
    <svg class="icon-burger" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
      <path d="M4 7h16M4 12h16M4 17h16"/>
    </svg>
    <svg class="icon-close" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
      <path d="M6 6l12 12M18 6 6 18"/>
    </svg>
  </button>

  <nav id="main-nav" class="main-nav">
    <?php if (!empty($_SESSION['user_id'])): ?>
      <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
        <a href="<?= $base_path ?>admin/dashboard.php">Dashboard</a>
        <a href="<?= $base_path ?>admin/hostels.php">Hostels</a>
        <a href="<?= $base_path ?>admin/rooms.php">Rooms</a>
        <a href="<?= $base_path ?>admin/bookings.php">Bookings</a>
        <a href="<?= $base_path ?>admin/payments.php">Payments</a>
        <a href="<?= $base_path ?>admin/reports.php">Reports</a>
      <?php else: ?>
        <a href="<?= $base_path ?>student/dashboard.php">Dashboard</a>
        <a href="<?= $base_path ?>student/rooms.php">Rooms</a>
        <a href="<?= $base_path ?>student/bookings.php">My Bookings</a>
        <a href="<?= $base_path ?>student/payments.php">Payments</a>
      <?php endif; ?>
      <span class="nav-user">Hi, <?= e($_SESSION['full_name'] ?? 'User') ?></span>
      <a href="<?= $base_path ?>logout.php" class="nav-logout">Logout</a>
    <?php else: ?>
      <a href="<?= $base_path ?>login.php">Login</a>
      <a href="<?= $base_path ?>register.php">Register</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">