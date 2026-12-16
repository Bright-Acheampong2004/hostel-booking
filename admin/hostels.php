<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_role('admin');

$rows = $pdo->query("SELECT h.*, (SELECT COUNT(*) FROM rooms r WHERE r.hostel_id = h.hostel_id) AS room_count FROM hostels h ORDER BY h.hostel_id DESC")->fetchAll();

$page_title = 'Manage Hostels';
$base_path = '../';
require '../includes/header.php';
?>
<div class="page-heading">
  <h1>Manage Hostels</h1>
  <a class="btn btn-primary" href="hostel_form.php">+ Add Hostel</a>
</div>

<?php if (isset($_GET['saved'])): ?><div class="alert alert-success">Hostel saved.</div><?php endif; ?>
<?php if (isset($_GET['deleted'])): ?><div class="alert alert-success">Hostel deleted.</div><?php endif; ?>

<div class="panel table-wrap">
  <table>
    <thead>
      <tr><th>Name</th><th>Location</th><th>Rooms</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php foreach ($rows as $h): ?>
        <tr>
          <td data-label="Name">
            <div>
              <strong><?= e($h['name']) ?></strong>
              <?php if (!empty($h['description'])): ?><br><small class="text-muted"><?= e($h['description']) ?></small><?php endif; ?>
            </div>
          </td>
          <td data-label="Location"><?= e($h['location']) ?></td>
          <td data-label="Rooms"><?= (int)$h['room_count'] ?></td>
          <td data-label="Actions">
            <div class="actions">
              <a class="btn btn-secondary btn-sm" href="hostel_form.php?id=<?= (int)$h['hostel_id'] ?>">Edit</a>
              <form class="inline-form" method="post" action="hostel_delete.php" onsubmit="return confirm('Delete this hostel and its rooms?')">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="id" value="<?= (int)$h['hostel_id'] ?>">
                <button class="btn btn-danger btn-sm">Delete</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?><tr><td colspan="4" class="text-center text-muted">No hostels added yet.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?php require '../includes/footer.php'; ?>