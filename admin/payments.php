<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_role('admin');

$rows = $pdo->query("SELECT p.*, u.full_name, u.email, r.room_number, h.name AS hostel_name, b.check_in, b.check_out
                     FROM payments p
                     JOIN bookings b ON b.booking_id = p.booking_id
                     JOIN users u ON u.user_id = b.user_id
                     JOIN rooms r ON r.room_id = b.room_id
                     JOIN hostels h ON h.hostel_id = r.hostel_id
                     ORDER BY (p.status = 'pending') DESC, p.payment_id DESC")->fetchAll();

$page_title = 'Manage Payments';
$base_path = '../';
require '../includes/header.php';
?>
<div class="page-heading">
  <h1>Manage Payments</h1>
</div>
<p class="text-muted mb-3">Verify that money was actually received before marking a payment paid.</p>

<?php if (isset($_GET['updated'])): ?><div class="alert alert-success">Payment status updated.</div><?php endif; ?>

<div class="panel table-wrap">
  <table>
    <thead>
      <tr><th>Student</th><th>Booking</th><th>Amount</th><th>Date</th><th>Status</th><th>Action</th></tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td data-label="Student">
            <div>
              <strong><?= e($r['full_name']) ?></strong><br>
              <small class="text-muted"><?= e($r['email']) ?></small>
            </div>
          </td>
          <td data-label="Booking">
            <div>
              <strong><?= e($r['hostel_name']) ?></strong> / Room <?= e($r['room_number']) ?><br>
              <small class="text-muted"><?= e($r['check_in']) ?> → <?= e($r['check_out']) ?></small>
            </div>
          </td>
          <td data-label="Amount">GH₵ <?= number_format((float)$r['amount'], 2) ?></td>
          <td data-label="Date"><?= e($r['paid_at'] ?? '—') ?></td>
          <td data-label="Status"><span class="badge status-<?= strtolower(e($r['status'])) ?>"><?= e(ucfirst($r['status'])) ?></span></td>
          <td data-label="Action">
            <?php if (strtolower($r['status']) === 'pending'): ?>
              <div class="actions">
                <form method="post" action="payment_action.php" class="inline-form">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="payment_id" value="<?= (int)$r['payment_id'] ?>">
                  <input type="hidden" name="action" value="paid">
                  <button class="btn btn-success btn-sm">Mark Paid</button>
                </form>
                <form method="post" action="payment_action.php" class="inline-form">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="payment_id" value="<?= (int)$r['payment_id'] ?>">
                  <input type="hidden" name="action" value="failed">
                  <button class="btn btn-danger btn-sm">Mark Failed</button>
                </form>
              </div>
            <?php else: ?>
              <span class="text-muted">—</span>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="6" class="text-center text-muted">No payment records.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?php require '../includes/footer.php'; ?>