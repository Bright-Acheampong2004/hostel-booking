<?php
// Processes administrator approval/rejection actions securely.
require_once '../config/database.php';
require_once '../includes/auth.php';

require_role('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: bookings.php');
    exit;
}

verify_csrf();

$bookingId = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT);
$action = $_POST['action'] ?? '';

if (!$bookingId || !in_array($action, ['approve', 'reject'], true)) {
    header('Location: bookings.php');
    exit;
}

try {
    $pdo->beginTransaction();

    // Lock the selected pending booking.
    $stmt = $pdo->prepare(
        "SELECT booking_id, room_id, check_in, check_out
         FROM bookings
         WHERE booking_id = ? AND LOWER(TRIM(status)) = 'pending'
         FOR UPDATE"
    );
    $stmt->execute([$bookingId]);
    $booking = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$booking) {
        $pdo->rollBack();
        header('Location: bookings.php');
        exit;
    }

    if ($action === 'approve') {
        // Lock the room row to serialize approvals for the same room.
        $roomLock = $pdo->prepare(
            "SELECT room_id FROM rooms WHERE room_id = ? FOR UPDATE"
        );
        $roomLock->execute([$booking['room_id']]);

        // Do not approve overlapping bookings for the same room.
        $conflict = $pdo->prepare(
            "SELECT COUNT(*)
             FROM bookings
             WHERE room_id = ?
               AND booking_id <> ?
               AND LOWER(TRIM(status)) = 'approved'
               AND check_in < ?
               AND check_out > ?"
        );
        $conflict->execute([
            $booking['room_id'],
            $bookingId,
            $booking['check_out'],
            $booking['check_in']
        ]);

        if ((int) $conflict->fetchColumn() > 0) {
            $pdo->rollBack();
            header('Location: bookings.php?conflict=1');
            exit;
        }

        $newStatus = 'Approved';
    } else {
        $newStatus = 'Rejected';
    }

    $update = $pdo->prepare(
        "UPDATE bookings
         SET status = ?
         WHERE booking_id = ?
           AND LOWER(TRIM(status)) = 'pending'"
    );
    $update->execute([$newStatus, $bookingId]);

    if ($update->rowCount() !== 1) {
        $pdo->rollBack();
        header('Location: bookings.php');
        exit;
    }

    $pdo->commit();

    header('Location: bookings.php?updated=1');
    exit;

} catch (Throwable $error) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('Booking action failed: ' . $error->getMessage());
    http_response_code(500);
    exit('Unable to update this booking. Check the PHP error log.');
}
