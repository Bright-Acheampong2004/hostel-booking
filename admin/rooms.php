<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_role('admin');

$rows = $pdo->query('SELECT r.*, h.name AS hostel_name FROM rooms r JOIN hostels h ON h.hostel_id = r.hostel_id ORDER BY h.name, r.room_number')->fetchAll();

$page_title = 'Manage Rooms';
$base_path = '../';
require '../includes/header.php';
?>
<div class="page-heading">
  <h1>Manage Rooms</h1>
  <a class="btn btn-primary" href="room_form.php">+ Add Room</a>
</div>

<?php if (isset($_GET['saved'])): ?><div class="alert alert-success">Room saved.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-success">Room deleted.</div><?php endif; ?>

<div class="panel table-wrap">
  <table>
    <thead>
      <tr><th>Hostel</th><th>Room</th><th>Type</th><th>Capacity</th><th>Price</th><th>Status</th><th>Action</th></tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td data-label="Hostel"><strong><?= e($r['hostel_name']) ?></strong></td>
          <td data-label="Room"><?= e($r['room_number']) ?></td>
          <td data-label="Type"><?= e($r['room_type']) ?></td>
          <td data-label="Capacity"><?= (int)$r['capacity'] ?></td>
          <td data-label="Price">GH₵ <?= number_format((float)$r['price'], 2) ?></td>
          <td data-label="Status"><span class="badge status-<?= strtolower(e($r['status'])) ?>"><?= e(ucfirst($r['status'])) ?></span></td>
          <td data-label="Action">
            <div class="actions">
              <a class="btn btn-secondary btn-sm" href="room_form.php?id=<?= (int)$r['room_id'] ?>">Edit</a>
              <form class="inline-form" method="post" action="room_delete.php" onsubmit="return confirm('Delete this room?')">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="room_id" value="<?= (int)$r['room_id'] ?>">
                <button class="btn btn-danger btn-sm">Delete</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="7" class="text-center text-muted">No rooms added yet.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?php require '../includes/footer.php'; ?>