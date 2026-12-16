<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_role('admin');

$sql = "SELECT b.booking_id, b.check_in, b.check_out, b.total_amount, b.status, b.created_at,
               u.full_name, u.email, r.room_number, r.room_type, h.name AS hostel_name
        FROM bookings b
        INNER JOIN users u ON u.user_id = b.user_id
        INNER JOIN rooms r ON r.room_id = b.room_id
        INNER JOIN hostels h ON h.hostel_id = r.hostel_id
        ORDER BY CASE WHEN LOWER(TRIM(b.status)) = 'pending' THEN 0 ELSE 1 END, b.created_at DESC";
$bookings = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Manage Bookings';
$base_path = '../';
require '../includes/header.php';
?>
<div class="page-heading">
  <h1>Manage Booking Requests</h1>
</div>

<?php if (isset($_GET['updated'])): ?><div class="alert alert-success">Booking status updated successfully.</div><?php endif; ?>
<?php if (isset($_GET['conflict'])): ?><div class="alert alert-danger">This room already has an approved booking that overlaps these dates. The request was not approved.</div><?php endif; ?>

<div class="panel table-wrap">
  <table>
    <thead>
      <tr><th>Student</th><th>Hostel / Room</th><th>Dates</th><th>Total</th><th>Status</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php foreach ($bookings as $booking): ?>
        <tr>
          <td data-label="Student">
            <div>
              <strong><?= e($booking['full_name']) ?></strong><br>
              <small class="text-muted"><?= e($booking['email']) ?></small>
            </div>
          </td>
          <td data-label="Hostel / Room">
            <div>
              <strong><?= e($booking['hostel_name']) ?></strong><br>
              <small class="text-muted">Room <?= e($booking['room_number']) ?> (<?= e($booking['room_type']) ?>)</small>
            </div>
          </td>
          <td data-label="Dates"><?= e($booking['check_in']) ?> → <?= e($booking['check_out']) ?></td>
          <td data-label="Total">GH₵ <?= number_format((float)$booking['total_amount'], 2) ?></td>
          <td data-label="Status"><span class="badge status-<?= strtolower(e($booking['status'])) ?>"><?= e(ucfirst($booking['status'])) ?></span></td>
          <td data-label="Actions">
            <?php if (strtolower(trim($booking['status'])) === 'pending'): ?>
              <div class="actions">
                <form method="POST" action="booking_action.php" class="inline-form" onsubmit="return confirm('Approve this booking request?');">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="booking_id" value="<?= (int)$booking['booking_id'] ?>">
                  <input type="hidden" name="action" value="approve">
                  <button type="submit" class="btn btn-success btn-sm">Approve</button>
                </form>
                <form method="POST" action="booking_action.php" class="inline-form" onsubmit="return confirm('Reject this booking request?');">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="booking_id" value="<?= (int)$booking['booking_id'] ?>">
                  <input type="hidden" name="action" value="reject">
                  <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                </form>
              </div>
            <?php else: ?>
              <span class="text-muted">No action available</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$bookings): ?><tr><td colspan="6" class="text-center text-muted">There are no booking requests yet.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?php require '../includes/footer.php'; ?>