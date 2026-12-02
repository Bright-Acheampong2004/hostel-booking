<?php
require_once '../config/database.php';require_once '../includes/auth.php';require_role('admin');
$hostels=$pdo->query('SELECT hostel_id, hostel_name FROM hostels ORDER BY hostel_name')->fetchAll();if(!$hostels){header('Location: hostels.php');exit;}
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT)?:0;$d=['hostel_id'=>'','room_number'=>'','room_type'=>'Single','capacity'=>1,'price'=>'','status'=>'Available'];
if($id){$q=$pdo->prepare('SELECT * FROM rooms WHERE id=?');$q->execute([$id]);$d=$q->fetch();if(!$d)exit('Room not found.');}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$hid=(int)($_POST['hostel_id']??0);$no=trim($_POST['room_number']??'');$type=trim($_POST['room_type']??'');$cap=(int)($_POST['capacity']??0);$price=$_POST['price']??'';$status=$_POST['status']??'Available';
if(!$hid||$no===''||$type===''||$cap<1||!is_numeric($price)||(float)$price<0||!in_array($status,['Available','Unavailable'],true))$error='Enter valid room details.';
else{try{if($id){$q=$pdo->prepare('UPDATE rooms SET hostel_id=?,room_number=?,room_type=?,capacity=?,price=?,status=? WHERE id=?');$q->execute([$hid,$no,$type,$cap,$price,$status,$id]);}else{$q=$pdo->prepare('INSERT INTO rooms(hostel_id,room_number,room_type,capacity,price,status) VALUES(?,?,?,?,?,?)');$q->execute([$hid,$no,$type,$cap,$price,$status]);}header('Location: rooms.php?saved=1');exit;}catch(PDOException $e){$error='Unable to save. This room number may already exist in that hostel.';}}
$d=['hostel_id'=>$hid,'room_number'=>$no,'room_type'=>$type,'capacity'=>$cap,'price'=>$price,'status'=>$status];}
$page_title='Room Form';$base_path='../';require '../includes/header.php'; ?>
<section class="card"><h1><?= $id?'Edit Room':'Add Room' ?></h1><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Hostel</label><select name="hostel_id" required><option value="">Choose hostel</option><?php foreach($hostels as $h): ?><option value="<?= (int)$h['hostel_id'] ?>" <?= (string)$d['hostel_id']===(string)$h['hostel_id']?'selected':'' ?>><?= e($h['hostel_name']) ?></option><?php endforeach; ?></select>
<label>Room number</label><input name="room_number" value="<?= e($d['room_number']) ?>" required>
<label>Room type</label><select name="room_type"><?php foreach(['Single','Double','Shared','Suite'] as $t): ?><option <?= $d['room_type']===$t?'selected':'' ?>><?= e($t) ?></option><?php endforeach; ?></select>
<label>Capacity</label><input type="number" min="1" name="capacity" value="<?= e($d['capacity']) ?>" required>
<label>Price (GH₵)</label><input type="number" min="0" step="0.01" name="price" value="<?= e($d['price']) ?>" required>
<label>Status</label><select name="status"><option <?= $d['status']==='Available'?'selected':'' ?>>Available</option><option <?= $d['status']==='Unavailable'?'selected':'' ?>>Unavailable</option></select>
<button>Save Room</button> <a class="btn secondary" href="rooms.php">Cancel</a></form></section><?php require '../includes/footer.php'; ?>
