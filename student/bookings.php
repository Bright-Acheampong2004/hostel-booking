<?php
require_once '../config/database.php';require_once '../includes/auth.php';require_role('student');
$q=$pdo->prepare("SELECT b.*,r.room_number,r.room_type,r.price,h.hostel_name FROM bookings b JOIN rooms r ON r.room_id=b.room_id JOIN hostels h ON h.hostel_id=r.hostel_id WHERE b.user_id=? ORDER BY b.booking_date DESC");$q->execute([$_SESSION['user_id']]);$rows=$q->fetchAll();
$page_title='My Bookings';$base_path='../';require '../includes/header.php'; ?>
<div class="page-heading"><h1>My Bookings</h1><a class="btn" href="rooms.php">Browse Rooms</a></div>
<?php if(isset($_GET['requested'])):?><div class="alert">Your booking request was submitted and is awaiting approval.</div><?php endif; ?>
<div class="card table-wrap"><table><tr><th>Hostel / Room</th><th>Dates</th><th>Price</th><th>Status</th></tr>
<?php foreach($rows as $b): ?><tr><td><?= e($b['hostel_name']) ?> / <?= e($b['room_number']) ?> (<?= e($b['room_type']) ?>)</td><td><?= e($b['check_in']) ?> to <?= e($b['check_out']) ?></td><td>GH₵ <?= number_format((float)$b['price'],2) ?></td><td><span class="badge"><?= e($b['status']) ?></span></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="4">You have not made any booking requests yet.</td></tr><?php endif; ?></table></div><?php require '../includes/footer.php'; ?>
