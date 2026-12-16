<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_role('student');

$q = $pdo->prepare("SELECT b.*, r.room_number, r.room_type, r.price, h.name AS hostel_name FROM bookings b JOIN rooms r ON r.room_id = b.room_id JOIN hostels h ON h.hostel_id = r.hostel_id WHERE b.user_id = ? ORDER BY b.created_at DESC");
$q->execute([$_SESSION['user_id']]);
$rows = $q->fetchAll();

$page_title = 'My Bookings';
$base_path = '../';
require '../includes/header.php';
?>
<div class="page-heading">
  <h1>My Bookings</h1>
  <a class="btn btn-primary" href="rooms.php">Browse Rooms</a>
</div>

<?php if (isset($_GET['requested'])): ?>
  <div class="alert alert-success">Your booking request was submitted and is awaiting approval.</div>
<?php endif; ?>

<div class="panel table-wrap">
  <table>
    <thead>
      <tr><th>Hostel / Room</th><th>Dates</th><th>Total</th><th>Status</th></tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $b): ?>
        <tr>
          <td data-label="Hostel / Room">
            <div>
              <strong><?= e($b['hostel_name']) ?></strong><br>
              <small class="text-muted">Room <?= e($b['room_number']) ?> (<?= e($b['room_type']) ?>)</small>
            </div>
          </td>
          <td data-label="Dates"><?= e($b['check_in']) ?> → <?= e($b['check_out']) ?></td>
          <td data-label="Total">GH₵ <?= number_format((float)$b['total_amount'], 2) ?></td>
          <td data-label="Status">
            <span class="badge status-<?= strtolower(e($b['status'])) ?>"><?= e(ucfirst($b['status'])) ?></span>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="4" class="text-center text-muted">You have not made any booking requests yet.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php require '../includes/footer.php'; ?>