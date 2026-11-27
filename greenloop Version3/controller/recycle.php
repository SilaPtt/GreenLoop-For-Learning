<?php
require_once __DIR__ . '/../init.php';

$u = me();
if(!$u) go('../login.php' , 'เข้าสุ่ระบบก่อน' , 'danger');


$uId = (int) $u['id'];
$user = $db->query("SELECT * FROM users WHERE id = $uId")->fetch_assoc();

$u['points'] = (int) $user['points'];
$_SESSION['user']['points'] = $u['points'];
$cats = $db->query("SELECT * FROM categories ORDER BY id DESC")->fetch_all(1);

if($_POST){
    $deli = $_POST['delivery_type'];
    $item = $_POST['item_name'];
    $address = $_POST['address'];
    $cateId = $_POST['category_id'];
    $weight = $_POST['weight_kg'];
    $img = upload('image');

    $db->query("INSERT INTO recycles (item_name , category_id , user_id , delivery_type,address , weight_kg , image ) 
    VALUES ('$item' , $cateId , $uId , '$deli' ,'$address', '$weight' , '$img')");

    go('recycle.php#recycle-form' , 'ส่งคำขอ');
}

$row = $db->query("SELECT COALESCE(sum(weight_kg), 0) AS total FROM recycles WHERE user_id = $uId AND status = 'done'")->fetch_row()['total']?? null;