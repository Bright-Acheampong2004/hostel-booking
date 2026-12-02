<?php
require_once '../config/database.php';require_once '../includes/auth.php';require_role('admin');
$rows=$pdo->query('SELECT r.*,h.hostel_name FROM rooms r JOIN hostels h ON h.hostel_id=r.hostel_id ORDER BY h.hostel_name,r.room_number')->fetchAll();
$page_title='Manage Rooms';$base_path='../';require '../includes/header.php'; ?>
<div class="page-heading"><h1>Manage Rooms</h1><a class="btn" href="room_form.php">+ Add Room</a></div>
<?php if(isset($_GET['saved'])):?><div class="alert">Room saved.</div><?php endif; ?><?php if(isset($_GET['deleted'])):?><div class="alert">Room deleted.</div><?php endif; ?>
<div class="card table-wrap"><table><tr><th>Hostel</th><th>Room</th><th>Type</th><th>Capacity</th><th>Price</th><th>Status</th><th>Action</th></tr>
<?php foreach($rows as $r): ?><tr><td><?= e($r['hostel_name']) ?></td><td><?= e($r['room_number']) ?></td><td><?= e($r['room_type']) ?></td><td><?= (int)$r['capacity'] ?></td><td>GH₵ <?= number_format((float)$r['price'],2) ?></td><td><?= e($r['status']) ?></td><td><a class="btn small" href="room_form.php?id=<?= (int)$r['hostel_id'] ?>">Edit</a>
<form class="inline-form" method="post" action="room_delete.php" onsubmit="return confirm('Delete this room?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="hostel_id" value="<?= (int)$r['hostel_id'] ?>"><button class="btn danger small">Delete</button></form></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="7">No rooms added yet.</td></tr><?php endif; ?></table></div><?php require '../includes/footer.php'; ?>
