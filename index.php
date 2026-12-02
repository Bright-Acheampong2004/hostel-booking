<?php
session_start();
$pageTitle = 'Welcome';
require 'includes/header.php';
?>
<section class="hero text-center">
    <h1 class="display-5 fw-bold">Find your place to stay</h1>
    <p class="lead text-muted mt-3">View hostel rooms, request accommodation and manage your bookings online.</p>
    <div class="mt-4">
        <?php if (!empty($_SESSION['user_id'])): ?>
            <a class="btn btn-primary btn-lg" href="<?= $_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'student/dashboard.php' ?>">Go to Dashboard</a>
        <?php else: ?>
            <a class="btn btn-primary btn-lg me-2" href="register.php">Create Student Account</a>
            <a class="btn btn-outline-primary btn-lg" href="login.php">Sign In</a>
        <?php endif; ?>
    </div>
</section>
<?php require 'includes/footer.php'; ?>
