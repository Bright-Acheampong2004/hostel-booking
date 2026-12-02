<?php
// Admin page: view booking requests and approve or reject them.
require_once '../config/database.php';
require_once '../includes/auth.php';

require_role('admin');

$sql = "SELECT
            b.booking_id,
            b.check_in,
            b.check_out,
            b.status,
            b.booking_date,
            u.full_name,
            u.email,
            r.room_number,
            r.room_type,
            h.hostel_name AS hostel_name
        FROM bookings b
        INNER JOIN users u ON u.user_id = b.user_id
        INNER JOIN rooms r ON r.room_id = b.room_id
        INNER JOIN hostels h ON h.hostel_id = r.hostel_id
        ORDER BY
            CASE WHEN LOWER(TRIM(b.status)) = 'pending' THEN 0 ELSE 1 END,
            b.booking_date DESC";

$bookings = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'Manage Bookings';
$base_path = '../';
require '../includes/header.php';
?>

<h1>Manage Booking Requests</h1>

<?php if (isset($_GET['updated'])): ?>
    <div class="alert">Booking status updated successfully.</div>
<?php endif; ?>

<?php if (isset($_GET['conflict'])): ?>
    <div class="alert error">
        This room already has an approved booking that overlaps these dates.
        The request was not approved.
    </div>
<?php endif; ?>

<div class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Student</th>
                <th>Hostel / Room</th>
                <th>Booking Dates</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($bookings as $booking): ?>
            <tr>
                <td>
                    <?= e($booking['full_name']) ?><br>
                    <small><?= e($booking['email']) ?></small>
                </td>
                <td>
                    <?= e($booking['hostel_name']) ?><br>
                    Room <?= e($booking['room_number']) ?>
                    (<?= e($booking['room_type']) ?>)
                </td>
                <td>
                    <?= e($booking['check_in']) ?> to
                    <?= e($booking['check_out']) ?>
                </td>
                <td>
                    <span class="badge"><?= e($booking['status']) ?></span>
                </td>
                <td>
                    <?php if (strtolower(trim($booking['status'])) === 'pending'): ?>
                        <form method="POST" action="booking_action.php" class="inline-form"
                              onsubmit="return confirm('Approve this booking request?');">
                            <input type="hidden" name="csrf_token"
                                   value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="booking_id"
                                   value="<?= (int) $booking['booking_id'] ?>">
                            <input type="hidden" name="action" value="approve">
                            <button type="submit" class="btn small">Approve</button>
                        </form>

                        <form method="POST" action="booking_action.php" class="inline-form"
                              onsubmit="return confirm('Reject this booking request?');">
                            <input type="hidden" name="csrf_token"
                                   value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="booking_id"
                                   value="<?= (int) $booking['booking_id'] ?>">
                            <input type="hidden" name="action" value="reject">
                            <button type="submit" class="btn danger small">Reject</button>
                        </form>
                    <?php else: ?>
                        <span class="muted">No action available</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>

        <?php if (!$bookings): ?>
            <tr>
                <td colspan="5">There are no booking requests yet.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require '../includes/footer.php'; ?>
