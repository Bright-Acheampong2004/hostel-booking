<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_role('admin');

$stats = [
  'Students'          => (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn(),
  'Hostels'           => (int)$pdo->query("SELECT COUNT(*) FROM hostels")->fetchColumn(),
  'Rooms'             => (int)$pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn(),
  'Bookings'          => (int)$pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn(),
  'Pending bookings'  => (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn(),
  'Approved bookings' => (int)$pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'approved'")->fetchColumn(),
  'Paid total (GH₵)'  => (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE status = 'paid'")->fetchColumn(),
];

$rows = $pdo->query("SELECT b.booking_id, u.full_name, h.name AS hostel_name, r.room_number, b.check_in, b.check_out, b.status
                     FROM bookings b
                     JOIN users u ON u.user_id = b.user_id
                     JOIN rooms r ON r.room_id = b.room_id
                     JOIN hostels h ON h.hostel_id = r.hostel_id
                     ORDER BY b.created_at DESC LIMIT 10")->fetchAll();

$page_title = 'Reports';
$base_path = '../';
require '../includes/header.php';
?>
<div class="page-heading">
  <h1>System Reports</h1>
  <a class="btn btn-primary" href="report_export.php">Export Bookings CSV</a>
</div>

<div class="grid grid-4 mb-4">
  <?php foreach ($stats as $k => $v): ?>
    <div class="stat-card pastel-lilac">
      <div class="stat-label"><?= e($k) ?></div>
      <div class="stat-value"><?= is_float($v) ? number_format($v, 2) : $v ?></div>
    </div>
  <?php endforeach; ?>
</div>

<section class="panel table-wrap">
  <h2 class="h4 mb-3">Recent Bookings</h2>
  <table>
    <thead><tr><th>ID</th><th>Student</th><th>Hostel / Room</th><th>Dates</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td data-label="ID">#<?= (int)$r['booking_id'] ?></td>
          <td data-label="Student"><?= e($r['full_name']) ?></td>
          <td data-label="Hostel / Room"><?= e($r['hostel_name']) ?> / <?= e($r['room_number']) ?></td>
          <td data-label="Dates"><?= e($r['check_in']) ?> → <?= e($r['check_out']) ?></td>
          <td data-label="Status"><span class="badge status-<?= strtolower(e($r['status'])) ?>"><?= e(ucfirst($r['status'])) ?></span></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="5" class="text-center text-muted">No bookings yet.</td></tr><?php endif; ?>
    </tbody>
  </table>
</section>
<?php require '../includes/footer.php'; ?>