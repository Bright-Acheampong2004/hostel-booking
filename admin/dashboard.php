<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_role('admin');

$stats = [
  'Hostels'          => (int)$pdo->query('SELECT COUNT(*) FROM hostels')->fetchColumn(),
  'Rooms'            => (int)$pdo->query('SELECT COUNT(*) FROM rooms')->fetchColumn(),
  'Students'         => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn(),
  'Bookings'         => (int)$pdo->query('SELECT COUNT(*) FROM bookings')->fetchColumn(),
  'Pending Bookings' => (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn(),
  'Pending Payments' => (int)$pdo->query("SELECT COUNT(*) FROM payments WHERE status = 'pending'")->fetchColumn(),
];

$page_title = 'Admin Dashboard';
$base_path = '../';
require '../includes/header.php';
?>
<div class="page-heading">
  <div>
    <h1>Admin Dashboard</h1>
    <p class="text-muted">Overview of hostels, rooms, bookings and payments.</p>
  </div>
  <a class="btn btn-primary" href="bookings.php">Review Bookings</a>
</div>

<?php
$pastels = ['pastel-lilac', 'pastel-cream', 'pastel-mint', 'pastel-peach', 'pastel-lilac', 'pastel-cream'];
$i = 0;
?>
<div class="grid grid-3 mb-4">
  <?php foreach ($stats as $k => $v): ?>
    <div class="stat-card <?= $pastels[$i++ % count($pastels)] ?>">
      <div class="stat-label"><?= e($k) ?></div>
      <div class="stat-value"><?= $v ?></div>
    </div>
  <?php endforeach; ?>
</div>

<section class="panel">
  <h2 class="h4 mb-3">Management</h2>
  <div class="grid grid-3">
    <a class="quick-tile" href="hostels.php">
      <span class="tile-icon">
        <svg viewBox="0 0 24 24"><path d="M3 10.5 12 3l9 7.5V21H3z"/><path d="M9 21v-6h6v6"/></svg>
      </span>
      <strong>Hostels</strong>
      <small>Add, edit or delete hostels</small>
    </a>
    <a class="quick-tile" href="rooms.php">
      <span class="tile-icon">
        <svg viewBox="0 0 24 24"><path d="M3 18v-6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v6"/><path d="M3 18h18M6 10V7a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/></svg>
      </span>
      <strong>Rooms</strong>
      <small>Manage room listings</small>
    </a>
    <a class="quick-tile" href="bookings.php">
      <span class="tile-icon">
        <svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
      </span>
      <strong>Bookings</strong>
      <small>Approve or reject requests</small>
    </a>
    <a class="quick-tile" href="payments.php">
      <span class="tile-icon">
        <svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/></svg>
      </span>
      <strong>Payments</strong>
      <small>Verify student payments</small>
    </a>
    <a class="quick-tile" href="reports.php">
      <span class="tile-icon">
        <svg viewBox="0 0 24 24"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg>
      </span>
      <strong>Reports</strong>
      <small>Summary stats &amp; export CSV</small>
    </a>
  </div>
</section>
<?php require '../includes/footer.php'; ?>