<?php
require_once '../config/database.php';require_once '../includes/auth.php';require_role('admin');
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: hostels.php');exit;}verify_csrf();
$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);if($id){try{$q=$pdo->prepare('DELETE FROM hostels WHERE id=?');$q->execute([$id]);}catch(PDOException $e){exit('Cannot delete a hostel with existing bookings.');}}
header('Location: hostels.php?deleted=1');exit;
