<?php
require_once '../config/database.php'; require_once '../includes/auth.php'; require_role('student');
$rooms=$pdo->query("SELECT r.*,h.hostel_name,h.location FROM rooms r JOIN hostels h ON h.hostel_id=r.hostel_id WHERE r.status='Available' ORDER BY h.hostel_name,r.room_number")->fetchAll();
$page_title='Available Rooms'; $base_path='../'; require '../includes/header.php'; ?>
<div class="page-heading"><h1>Available Rooms</h1><a class="btn secondary" href="bookings.php">My Bookings</a></div>
<p>Choose a room to submit a booking request. It is not confirmed until approved by an administrator.</p>
<div class="grid"><?php foreach($rooms as $r): ?><section class="card"><h2><?= e($r['hostel_name']) ?> — Room <?= e($r['room_number']) ?></h2><p><?= e($r['location']) ?></p><p>Type: <?= e($r['room_type']) ?> | Capacity: <?= (int)$r['capacity'] ?></p><p>Price: GH₵ <?= number_format((float)$r['price'],2) ?></p><a class="btn" href="book_room.php?room_id=<?= (int)$r['hostel_id'] ?>">Request Booking</a></section><?php endforeach; ?>
<?php if(!$rooms): ?><section class="card">No available rooms at the moment.</section><?php endif; ?></div><?php require '../includes/footer.php'; ?>
