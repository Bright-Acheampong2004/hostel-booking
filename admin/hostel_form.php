<?php
require_once '../config/database.php'; require_once '../includes/auth.php'; require_role('admin');
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT)?:0; $data=['hostel_name'=>'','location'=>'','description'=>''];
if($id){$q=$pdo->prepare('SELECT * FROM hostels WHERE hostel_id=?');$q->execute([$id]);$data=$q->fetch();if(!$data)exit('Hostel not found.');}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$name=trim($_POST['hostel_name']??'');$loc=trim($_POST['location']??'');$desc=trim($_POST['description']??'');
if($name===''||$loc==='')$error='Name and location are required.';else{if($id){$q=$pdo->prepare('UPDATE hostels SET hostel_name=?,location=?,description=? WHERE hostel_id=?');$q->execute([$name,$loc,$desc,$id]);}else{$q=$pdo->prepare('INSERT INTO hostels (hostel_name, location, description) VALUES(?,?,?)');$q->execute([$name,$loc,$desc]);}header('Location: hostels.php?saved=1');exit;}
$data=['hostel_name'=>$name,'location'=>$loc,'description'=>$desc];}
$page_title='Hostel Form';$base_path='../';require '../includes/header.php'; ?>
<section class="card"><h1><?= $id?'Edit Hostel':'Add Hostel' ?></h1><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Hostel name</label><input name="hostel_name" value="<?= e($data['hostel_name']) ?>" required>
<label>Location</label><input name="location" value="<?= e($data['location']) ?>" required>
<label>Description</label><textarea name="description"><?= e($data['description']) ?></textarea><button>Save Hostel</button> <a class="btn secondary" href="hostels.php">Cancel</a></form></section><?php require '../includes/footer.php'; ?>
