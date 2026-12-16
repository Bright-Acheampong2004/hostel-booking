<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_role('admin');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$data = ['name' => '', 'location' => '', 'description' => '', 'gender' => 'mixed'];
if ($id) {
    $q = $pdo->prepare('SELECT * FROM hostels WHERE hostel_id = ?');
    $q->execute([$id]);
    $data = $q->fetch();
    if (!$data) exit('Hostel not found.');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $loc  = trim($_POST['location'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $gender = in_array($_POST['gender'] ?? 'mixed', ['male', 'female', 'mixed'], true) ? $_POST['gender'] : 'mixed';
    if ($name === '' || $loc === '') {
        $error = 'Name and location are required.';
    } else {
        if ($id) {
            $q = $pdo->prepare('UPDATE hostels SET name = ?, location = ?, description = ?, gender = ? WHERE hostel_id = ?');
            $q->execute([$name, $loc, $desc, $gender, $id]);
        } else {
            $q = $pdo->prepare('INSERT INTO hostels (name, location, description, gender) VALUES (?, ?, ?, ?)');
            $q->execute([$name, $loc, $desc, $gender]);
        }
        header('Location: hostels.php?saved=1');
        exit;
    }
    $data = ['name' => $name, 'location' => $loc, 'description' => $desc, 'gender' => $gender];
}

$page_title = 'Hostel Form';
$base_path = '../';
require '../includes/header.php';
?>
<div class="auth-wrap" style="min-height:auto;background:none;padding-top:10px;">
  <div class="auth-card" style="max-width:560px;">
    <h1 class="auth-title" style="font-size:1.45rem;"><?= $id ? 'Edit Hostel' : 'Add Hostel' ?></h1>
    <p class="auth-sub" style="margin-bottom:20px;">Fill in the hostel details below.</p>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <div class="field"><label>Hostel name</label><input name="name" value="<?= e($data['name']) ?>" required></div>
      <div class="field"><label>Location</label><input name="location" value="<?= e($data['location']) ?>" required></div>
      <div class="field"><label>Gender</label>
        <select name="gender">
          <?php foreach (['mixed' => 'Mixed', 'male' => 'Male', 'female' => 'Female'] as $val => $label): ?>
            <option value="<?= $val ?>" <?= ($data['gender'] ?? 'mixed') === $val ? 'selected' : '' ?>><?= $label ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field"><label>Description</label><textarea name="description"><?= e($data['description']) ?></textarea></div>
      <button class="btn btn-primary w-100">Save Hostel</button>
      <a class="btn btn-secondary w-100 mt-3" href="hostels.php">Cancel</a>
    </form>
  </div>
</div>
<?php require '../includes/footer.php'; ?>