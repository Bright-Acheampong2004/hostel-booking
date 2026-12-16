<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_role('student');

$q = $pdo->prepare('SELECT COUNT(*) FROM bookings WHERE user_id = ?');
$q->execute([$_SESSION['user_id']]);
$totalBookings = (int)$q->fetchColumn();

$q = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ? AND status = 'pending'");
$q->execute([$_SESSION['user_id']]);
$pendingBookings = (int)$q->fetchColumn();

$q = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ? AND status = 'approved'");
$q->execute([$_SESSION['user_id']]);
$approvedBookings = (int)$q->fetchColumn();

$q = $pdo->prepare("SELECT COUNT(*) FROM payments p JOIN bookings b ON b.booking_id = p.booking_id WHERE b.user_id = ? AND p.status = 'paid'");
$q->execute([$_SESSION['user_id']]);
$paidCount = (int)$q->fetchColumn();

$page_title = 'Student Dashboard';
$base_path = '../';
require '../includes/header.php';
?>
<div class="page-heading">
  <div>
    <h1>Welcome, <?= e($_SESSION['full_name']) ?></h1>
    <p class="text-muted">Here's your accommodation overview.</p>
  </div>
  <a class="btn btn-primary" href="rooms.php">Browse Rooms</a>
</div>

<div class="grid grid-4 mb-4">
  <div class="stat-card pastel-lilac">
    <div class="stat-label">Total Requests</div>
    <div class="stat-value"><?= $totalBookings ?></div>
  </div>
  <div class="stat-card pastel-cream">
    <div class="stat-label">Pending</div>
    <div class="stat-value"><?= $pendingBookings ?></div>
  </div>
  <div class="stat-card pastel-mint">
    <div class="stat-label">Approved</div>
    <div class="stat-value"><?= $approvedBookings ?></div>
  </div>
  <div class="stat-card pastel-peach">
    <div class="stat-label">Paid Receipts</div>
    <div class="stat-value"><?= $paidCount ?></div>
  </div>
</div>

<section class="panel">
  <h2 class="h4 mb-3">Quick Actions</h2>
  <div class="grid grid-3">
    <a class="quick-tile" href="rooms.php">
      <span class="tile-icon">
        <svg viewBox="0 0 24 24"><path d="M3 10.5 12 3l9 7.5V21H3z"/><path d="M9 21v-6h6v6"/></svg>
      </span>
      <strong>Browse Rooms</strong>
      <small>Find available rooms</small>
    </a>
    <a class="quick-tile" href="bookings.php">
      <span class="tile-icon">
        <svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
      </span>
      <strong>My Bookings</strong>
      <small>Track your requests</small>
    </a>
    <a class="quick-tile" href="payments.php">
      <span class="tile-icon">
        <svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
      </span>
      <strong>My Payments</strong>
      <small>Submit &amp; view receipts</small>
    </a>
  </div>
</section>
<?php require '../includes/footer.php'; ?>