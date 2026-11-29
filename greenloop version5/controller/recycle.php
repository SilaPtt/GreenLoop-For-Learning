<?php
require_once __DIR__ . '/../init.php';

$u = me();
if(!$u) go('../login.php' , 'เข้าสู่ระบบก่อน' , 'danger');


$uId = $u['id'];
$cats  = $db->query("SELECT * FROM categories ORDER BY created_at DESC")->fetch_all(1);

if($_POST){
    $cateId = $_POST['category_id'];
    $item = $_POST['item_name'];
    $deli = $_POST['delivery_type'];
    $address = $_POST['address'];
    $weight = $_POST['weight_kg'];
    $image = upload('image');

    $db->query("INSERT INTO recycles (category_id , user_id , item_name , delivery_type , address , weight_kg , image) 
    VALUES ($cateId , $uId , '$item' , '$deli' , '$address' , '$weight' , '$image')");

    go('recycle.php#recycle-form' , 'ส่งคำขอ');
}

$row = $db->query("SELECT COALESCE(sum(weight_kg), 0) as total FROM recycles WHERE user_id = $uId AND status = 'done'")->fetch_row()['total']?? null;   