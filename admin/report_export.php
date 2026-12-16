<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
require_role('admin');

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="hostel-bookings-report.csv"');

$out = fopen('php://output', 'w');
fputcsv($out, ['Booking ID', 'Student', 'Email', 'Hostel', 'Room', 'Check-in', 'Check-out', 'Status']);

$q = $pdo->query("SELECT b.booking_id, u.full_name, u.email, h.name, r.room_number, b.check_in, b.check_out, b.status
                  FROM bookings b
                  JOIN users u ON u.user_id = b.user_id
                  JOIN rooms r ON r.room_id = b.room_id
                  JOIN hostels h ON h.hostel_id = r.hostel_id
                  ORDER BY b.created_at DESC");

while ($r = $q->fetch(PDO::FETCH_NUM)) {
    fputcsv($out, $r);
}
fclose($out);
exit;