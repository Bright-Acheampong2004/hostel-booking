<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_role('student');

$rooms = $pdo->query("SELECT r.*, h.name AS hostel_name, h.location FROM rooms r JOIN hostels h ON h.hostel_id = r.hostel_id WHERE r.status = 'available' ORDER BY h.name, r.room_number")->fetchAll();

$page_title = 'Available Rooms';
$base_path = '../';
require '../includes/header.php';
?>
<div class="page-heading">
  <div>
    <h1>Available Rooms</h1>
    <p class="text-muted">Choose a room to submit a booking request. Approval is required from an administrator.</p>
  </div>
  <a class="btn btn-secondary" href="bookings.php">My Bookings</a>
</div>

<?php if (!$rooms): ?>
  <div class="panel"><p class="text-muted">No available rooms at the moment.</p></div>
<?php else: ?>
  <div class="grid grid-3">
    <?php foreach ($rooms as $r): ?>
      <section class="card room-card">
        <div class="room-card-body">
          <div class="room-badge">Available</div>
          <h2 class="room-card-title"><?= e($r['hostel_name']) ?></h2>
          <p class="room-card-meta">📍 <?= e($r['location']) ?></p>
          <p class="room-card-meta">Room <?= e($r['room_number']) ?> · <?= e($r['room_type']) ?> · Up to <?= (int)$r['capacity'] ?> people</p>
          <div class="room-card-price">GH₵ <?= number_format((float)$r['price'], 2) ?></div>
        </div>
        <div class="room-card-footer">
          <a class="btn btn-primary w-100" href="book_room.php?room_id=<?= (int)$r['room_id'] ?>">Request Booking</a>
        </div>
      </section>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php require '../includes/footer.php'; ?>