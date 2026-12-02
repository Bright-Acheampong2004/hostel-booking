<?php
require_once '../config/database.php'; require_once '../header.php'; require_role('admin');
$rows=$pdo->query("SELECT h.*, (SELECT COUNT(*) FROM rooms r WHERE r.hostel_id=h.hostel_id) room_count FROM hostels h ORDER BY h.hostel_id DESC")->fetchAll();
$page_title='Manage Hostels'; $base_path='../'; require '../header.php'; ?>
<div class="page-heading"><h1>Manage Hostels</h1><a class="btn" href="hostel_form.php">+ Add Hostel</a></div>
<?php if(isset($_GET['saved'])):?><div class="alert">Hostel saved.</div><?php endif; ?><?php if(isset($_GET['deleted'])):?><div class="alert">Hostel deleted.</div><?php endif; ?>
<div class="card table-wrap"><table><tr><th>Name</th><th>Location</th><th>Rooms</th><th>Actions</th></tr>
<?php foreach($rows as $h): ?><tr><td><?= e($h['hostel_name']) ?><br><small><?= e($h['description']) ?></small></td><td><?= e($h['location']) ?></td><td><?= (int)$h['room_count'] ?></td><td><a class="btn small" href="hostel_form.php?id=<?= (int)$h['hostel_id'] ?>">Edit</a>
<form class="inline-form" method="post" action="hostel_delete.php" onsubmit="return confirm('Delete this hostel and its rooms?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$h['hostel_id'] ?>"><button class="btn danger small">Delete</button></form></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="4">No hostels added yet.</td></tr><?php endif; ?></table></div><?php require '../includes/footer.php'; ?>
