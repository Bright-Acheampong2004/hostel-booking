<?php
require_once '../config/database.php';require_once '../includes/auth.php';require_role('admin');
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: rooms.php');exit;}verify_csrf();$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
if($id){try{$q=$pdo->prepare('DELETE FROM rooms WHERE id=?');$q->execute([$id]);}catch(PDOException $e){exit('Cannot delete a room that has existing bookings.');}}
header('Location: rooms.php?deleted=1');exit;
