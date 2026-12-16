<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_role('student');

$id = (int)($_GET['id'] ?? 0);
$q = $pdo->prepare("SELECT p.*, b.check_in, b.check_out, u.full_name, u.email, r.room_number, h.name AS hostel_name FROM payments p JOIN bookings b ON b.booking_id = p.booking_id JOIN users u ON u.user_id = b.user_id JOIN rooms r ON r.room_id = b.room_id JOIN hostels h ON h.hostel_id = r.hostel_id WHERE p.payment_id = ? AND b.user_id = ? AND p.status = 'paid'");
$q->execute([$id, $_SESSION['user_id']]);
$r = $q->fetch();
if (!$r) {
    exit('Paid receipt not found.');
}

$page_title = 'Receipt';
$base_path = '../';
require '../includes/header.php';
?>
<section class="panel" style="max-width:600px;margin:24px auto;">
  <div class="receipt-head">
    <div class="auth-badge" style="width:52px;height:52px;border-radius:14px;margin:0;">
      <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" style="width:26px;height:26px;">
        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>
      </svg>
    </div>
    <div>
      <h1 style="margin:0;font-size:1.4rem;">Payment Receipt</h1>
      <p class="text-muted" style="margin:0;font-size:.88rem;">Receipt No: #<?= (int)$r['payment_id'] ?></p>
    </div>
  </div>

  <hr style="border:none;border-top:1px solid var(--border);margin:18px 0;">

  <div class="receipt-row"><span>Student</span><strong><?= e($r['full_name']) ?></strong></div>
  <div class="receipt-row"><span>Email</span><strong><?= e($r['email']) ?></strong></div>
  <div class="receipt-row"><span>Hostel</span><strong><?= e($r['hostel_name']) ?> — Room <?= e($r['room_number']) ?></strong></div>
  <div class="receipt-row"><span>Stay</span><strong><?= e($r['check_in']) ?> → <?= e($r['check_out']) ?></strong></div>
  <div class="receipt-row"><span>Payment date</span><strong><?= e($r['paid_at'] ?? '—') ?></strong></div>
  <div class="receipt-row"><span>Status</span><span class="badge status-paid">PAID</span></div>

  <div class="receipt-total">
    <span>Amount Paid</span>
    <strong>GH₵ <?= number_format((float)$r['amount'], 2) ?></strong>
  </div>

  <div style="display:flex;gap:12px;margin-top:16px;">
    <button onclick="window.print()" class="btn btn-primary" style="flex:1;">Print Receipt</button>
    <a class="btn btn-secondary" href="payments.php" style="flex:1;">Back</a>
  </div>
</section>
<?php require '../includes/footer.php'; ?>