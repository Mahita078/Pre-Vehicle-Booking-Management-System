<?php
require_once 'includes/db.php';
$id=(int)($_GET['vehicle_id']??$_POST['vehicle_id']??0);
$stmt=$pdo->prepare("SELECT * FROM vehicles WHERE id=? AND status='Available'");$stmt->execute([$id]);$vehicle=$stmt->fetch();
if(!$vehicle){http_response_code(404);include 'includes/header.php';echo '<div class="form-wrap"><div class="panel">Vehicle not found or unavailable. <a href="index.php">Return home</a></div></div>';include 'includes/footer.php';exit;}
$error='';$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
$name=trim($_POST['customer_name']??'');$phone=trim($_POST['phone']??'');$email=trim($_POST['email']??'');$start=$_POST['start_date']??'';$end=$_POST['end_date']??'';$pickup=trim($_POST['pickup_location']??'');
if(!$name||!preg_match('/^[0-9+\-\s]{8,15}$/',$phone)||!filter_var($email,FILTER_VALIDATE_EMAIL)||!$start||!$end||$end<$start||!$pickup){$error='Please enter valid details and ensure the return date is not before the pickup date.';}
else{$a=new DateTime($start);$b=new DateTime($end);$days=max(1,$a->diff($b)->days+1);$total=$days*(float)$vehicle['price_per_day'];$q=$pdo->prepare("INSERT INTO bookings(vehicle_id,customer_name,phone,email,start_date,end_date,pickup_location,total_amount,status) VALUES(?,?,?,?,?,?,?,?, 'Pending')");$q->execute([$id,$name,$phone,$email,$start,$end,$pickup,$total]);$success='Booking request submitted! Your booking ID is #'.$pdo->lastInsertId().'. Status: Pending.';}
}
include 'includes/header.php';?>
<div class="form-wrap"><div class="panel"><p class="eyebrow">RESERVE IN ADVANCE</p><h1>Book <?=htmlspecialchars($vehicle['name'])?></h1><p class="muted"><?=htmlspecialchars($vehicle['vehicle_type'])?> · ₹<?=number_format($vehicle['price_per_day'],2)?> per day</p>
<?php if($error):?><div class="notice error"><?=htmlspecialchars($error)?></div><?php endif;?><?php if($success):?><div class="notice"><?=htmlspecialchars($success)?></div><?php endif;?>
<form method="post"><input type="hidden" name="vehicle_id" value="<?=$id?>"><div class="grid"><div class="field"><label>Customer name</label><input name="customer_name" required maxlength="100"></div><div class="field"><label>Phone number</label><input name="phone" required maxlength="15"></div><div class="field"><label>Email</label><input type="email" name="email" required></div><div class="field"><label>Pickup location</label><input name="pickup_location" required></div><div class="field"><label>Pickup date</label><input type="date" name="start_date" min="<?=date('Y-m-d')?>" required></div><div class="field"><label>Return date</label><input type="date" name="end_date" min="<?=date('Y-m-d')?>" required></div></div><button class="btn" type="submit">Submit booking request</button></form></div></div>
<?php include 'includes/footer.php';?>