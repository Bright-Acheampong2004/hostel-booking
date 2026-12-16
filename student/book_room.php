<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_role('student');

$rid = filter_input(INPUT_GET, 'room_id', FILTER_VALIDATE_INT);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rid = filter_input(INPUT_POST, 'room_id', FILTER_VALIDATE_INT);
}
$q = $pdo->prepare("SELECT r.*, h.name AS hostel_name, h.location FROM rooms r JOIN hostels h ON h.hostel_id = r.hostel_id WHERE r.room_id = ? AND r.status = 'available'");
$q->execute([$rid]);
$room = $q->fetch();
if (!$room) {
    http_response_code(404);
    exit('Room unavailable. <a href="rooms.php">Back</a>');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $in = $_POST['check_in'] ?? '';
    $out = $_POST['check_out'] ?? '';
    if (!$in || !$out || $in < date('Y-m-d') || $out <= $in) {
        $error = 'Enter valid dates. Check-in must be today or later and check-out must be after check-in.';
    } else {
        $q = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE room_id = ? AND status IN ('pending','approved') AND check_in < ? AND check_out > ?");
        $q->execute([$rid, $out, $in]);
        if ((int)$q->fetchColumn()) {
            $error = 'This room already has a pending or approved booking during those dates.';
        } else {
            $days = max(1, (int)((strtotime($out) - strtotime($in)) / 86400));
            $total = $days * (float)$room['price'];
            $q = $pdo->prepare("INSERT INTO bookings (user_id, room_id, check_in, check_out, total_amount, status) VALUES (?, ?, ?, ?, ?, 'pending')");
            $q->execute([$_SESSION['user_id'], $rid, $in, $out, $total]);
            header('Location: bookings.php?requested=1');
            exit;
        }
    }
}

$page_title = 'Request Booking';
$base_path = '../';
require '../includes/header.php';
?>
<div class="auth-wrap" style="min-height:auto; background:none; padding-top:10px;">
  <div class="auth-card" style="max-width:540px;">
    <h1 class="auth-title" style="font-size:1.5rem;">Request a Booking</h1>
    <p class="auth-sub" style="margin-bottom:20px;"><?= e($room['hostel_name']) ?> — Room <?= e($room['room_number']) ?></p>

    <div class="panel mb-3" style="padding:14px 16px; background:var(--surface-soft); box-shadow:none;">
      <p style="margin:0; font-size:.9rem;">
        📍 <?= e($room['location']) ?> &nbsp;·&nbsp; <?= e($room['room_type']) ?> &nbsp;·&nbsp;
        <strong>GH₵ <?= number_format((float)$room['price'], 2) ?>/night</strong>
      </p>
    </div>

    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="room_id" value="<?= (int)$room['room_id'] ?>">

      <div class="mb-3">
        <label class="form-label">Check-in date</label>
        <input type="date" name="check_in" min="<?= e(date('Y-m-d')) ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Check-out date</label>
        <input type="date" name="check_out" min="<?= e(date('Y-m-d', strtotime('+1 day'))) ?>" required>
      </div>

      <button type="submit" class="btn btn-primary w-100">Submit Request</button>
      <a class="btn btn-secondary w-100 mt-3" href="rooms.php">Cancel</a>
    </form>
    <p class="auth-footer">Your request remains <strong>Pending</strong> until an administrator reviews it.</p>
  </div>
</div>
<?php require '../includes/footer.php'; ?>