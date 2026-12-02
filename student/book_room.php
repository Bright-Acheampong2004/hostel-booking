<?php
require_once '../config/database.php'; require_once '../includes/auth.php'; require_role('student');
$rid=filter_input(INPUT_GET,'room_id',FILTER_VALIDATE_INT); if($_SERVER['REQUEST_METHOD']==='POST')$rid=filter_input(INPUT_POST,'room_id',FILTER_VALIDATE_INT);
$q=$pdo->prepare("SELECT r.*,h.hostel_name,h.location FROM rooms r JOIN hostels h ON h.hostel_id=r.hostel_id WHERE r.room_id=? AND r.status='Available'");$q->execute([$rid]);$room=$q->fetch();
if(!$room){http_response_code(404);exit('Room unavailable. <a href="rooms.php">Back</a>');}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$in=$_POST['check_in']??'';$out=$_POST['check_out']??'';
if(!$in||!$out||$in<date('Y-m-d')||$out<=$in)$error='Enter valid dates. Check-in must be today or later and check-out must be after check-in.';
else{$q=$pdo->prepare("SELECT COUNT(*) FROM bookings WHERE room_id=? AND status IN ('Pending','Approved') AND check_in < ? AND check_out > ?");$q->execute([$rid,$out,$in]);
if((int)$q->fetchColumn())$error='This room already has a pending or approved booking during those dates.';
else{$q=$pdo->prepare("INSERT INTO bookings(user_id,room_id,check_in,check_out,status) VALUES(?,?,?,?,'Pending')");$q->execute([$_SESSION['user_id'],$rid,$in,$out]);header('Location: bookings.php?requested=1');exit;}}}
$page_title='Request Booking';$base_path='../';require '../includes/header.php'; ?>
<section class="card"><h1>Request a Booking</h1><h3><?= e($room['hostel_name']) ?> — Room <?= e($room['room_number']) ?></h3><p><?= e($room['location']) ?> | <?= e($room['room_type']) ?> | GH₵ <?= number_format((float)$room['price'],2) ?></p>
<?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="room_id" value="<?= (int)$room['room_id'] ?>">
<label>Check-in date</label><input type="date" name="check_in" min="<?= e(date('Y-m-d')) ?>" required>
<label>Check-out date</label><input type="date" name="check_out" min="<?= e(date('Y-m-d',strtotime('+1 day'))) ?>" required>
<button>Submit Request</button> <a class="btn secondary" href="rooms.php">Cancel</a></form><p class="muted">Your request remains Pending until an administrator reviews it.</p></section><?php require '../includes/footer.php'; ?>
