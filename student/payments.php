<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_role('student');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $bid = (int)($_POST['booking_id'] ?? 0);
    $q = $pdo->prepare("SELECT b.booking_id, b.status, b.total_amount FROM bookings b WHERE b.booking_id = ? AND b.user_id = ?");
    $q->execute([$bid, $_SESSION['user_id']]);
    $b = $q->fetch();
    if (!$b || $b['status'] !== 'approved') {
        header('Location: payments.php?error=1');
        exit;
    }
    $q = $pdo->prepare("SELECT payment_id FROM payments WHERE booking_id = ? AND status IN ('pending','paid')");
    $q->execute([$bid]);
    if (!$q->fetch()) {
        $q = $pdo->prepare("INSERT INTO payments (booking_id, amount, method, status) VALUES (?, ?, 'cash', 'pending')");
        $q->execute([$bid, $b['total_amount']]);
    }
    header('Location: payments.php?created=1');
    exit;
}

$q = $pdo->prepare("SELECT b.booking_id, b.check_in, b.check_out, b.status AS booking_status, b.total_amount, r.room_number, h.name AS hostel_name, p.payment_id, p.status AS payment_status FROM bookings b JOIN rooms r ON r.room_id = b.room_id JOIN hostels h ON h.hostel_id = r.hostel_id LEFT JOIN payments p ON p.booking_id = b.booking_id WHERE b.user_id = ? ORDER BY b.created_at DESC");
$q->execute([$_SESSION['user_id']]);
$rows = $q->fetchAll();

$page_title = 'My Payments';
$base_path = '../';
require '../includes/header.php';
?>
<div class="page-heading">
  <h1>My Payments</h1>
  <a class="btn btn-secondary" href="bookings.php">My Bookings</a>
</div>

<?php if (isset($_GET['created'])): ?>
  <div class="alert alert-success">Payment record submitted for administrator verification.</div>
<?php endif; ?>
<?php if (isset($_GET['error'])): ?>
  <div class="alert alert-danger">Only approved bookings can be submitted.</div>
<?php endif; ?>

<div class="panel">
  <p class="text-muted mb-3">This is a payment-recording demonstration, not a live payment gateway. Pay using the method given by the hostel; an administrator must verify receipt.</p>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Booking</th><th>Dates</th><th>Amount</th><th>Payment Status</th><th>Action</th></tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td data-label="Booking">
              <div>
                <strong><?= e($r['hostel_name']) ?></strong><br>
                <small class="text-muted">Room <?= e($r['room_number']) ?></small>
              </div>
            </td>
            <td data-label="Dates"><?= e($r['check_in']) ?> → <?= e($r['check_out']) ?></td>
            <td data-label="Amount">GH₵ <?= number_format((float)$r['total_amount'], 2) ?></td>
            <td data-label="Payment Status">
              <span class="badge status-<?= strtolower(e($r['payment_status'] ?? 'none')) ?>"><?= e($r['payment_status'] ? ucfirst($r['payment_status']) : 'Not submitted') ?></span>
            </td>
            <td data-label="Action">
              <?php if ($r['booking_status'] === 'approved' && !$r['payment_id']): ?>
                <form method="post">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="booking_id" value="<?= (int)$r['booking_id'] ?>">
                  <button class="btn btn-primary btn-sm">Submit Payment</button>
                </form>
              <?php elseif ($r['payment_status'] === 'paid'): ?>
                <a class="btn btn-secondary btn-sm" href="receipt.php?id=<?= (int)$r['payment_id'] ?>">View Receipt</a>
              <?php else: ?>
                <span class="text-muted">—</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?>
          <tr><td colspan="5" class="text-center text-muted">No bookings found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require '../includes/footer.php'; ?>