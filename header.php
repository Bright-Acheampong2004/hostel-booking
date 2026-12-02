<?php
require_once '../includes/auth.php';
?>
<?php $page_title=$page_title??'Hostel Booking'; $base_path=$base_path??''; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e($page_title) ?></title><link rel="stylesheet" href="<?= $base_path ?>assets/css/style.css"></head><body>
<header class="topbar"><a class="brand" href="<?= $base_path ?>index.php">Hostel Booking</a><nav><?php if(!empty($_SESSION['user_id'])): ?><span>Hello, <?= e($_SESSION['full_name']??'User') ?></span><a href="<?= $base_path ?>logout.php">Logout</a><?php else: ?><a href="<?= $base_path ?>login.php">Login</a><?php endif; ?></nav></header><main class="container">
