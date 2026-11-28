<?php
require_once __DIR__ . '/../init.php';

$u = me();
if(!$u) go('../login.php' , 'เข้าสู่ระบบก่อน' , 'danger');

$uId = (int) $u['id'];
$user = $db->query("SELECT points FROM users WHERE id = $uId");

$_SESSION['user']['points'] = $u['points'];
$cats = $db->query("SELECT * FROM categories ORDER BY id DESC")->fetch_all(1);

if($_POST){
    $deli = $_POST['delivery_type'];
    $item = $_POST['item_name'];
    $address = $_POST['address'];
    $cateId = $_POST['category_id'];
    $weight = $_POST['weight_kg'];

    $img = upload('image');

    $db->query("INSERT INTO recycles (user_id , category_id , item_name , delivery_type , weight_kg , image , address) 
    VALUES ($uId , $cateId , '$item ', '$deli' , '$weight' , '$img' , '$address'  )");
    go('recycle.php#recycle-form' , 'ส่งคำขอ');
}
$row = $db->query("SELECT COALESCE(SUM(weight_kg), 0) AS total FROM recycles WHERE user_id = $uId AND status = 'done'")->fetch_row()['total'] ?? null;
?>