<?php
require_once __DIR__ . '/../init.php';

$admin = me();
$adminId = $admin['id'];
if(!$admin) go('../login.php' , 'เข้าสู่ระบบก่อน' , 'danger');
if($admin['role'] !== 'admin')  go('../index.php' , 'สำหรับแอดมิน' , 'danger');

if(isset($_POST['reject'])){
    $uId = $_POST['id'];
    $db->query("UPDATE recycles SET status = 'rejected' WHERE id = '$uId'");
    $db->commit();
    go('recycle.php' , 'ปฏิเสธ' , 'danger');
}
if(isset($_POST['approve'])){
    $rId = $_POST['id'];

    $r = $db->query("SELECT r.weight_kg , r.user_id , c.co2_per_kg FROM recycles r JOIN categories c ON r.category_id = c.id WHERE r.id = $rId AND r.status = 'pending'")->fetch_assoc();

    $points = round($r['weight_kg'] * 20);
    $co3 = $r['co2_per_kg'] * $r['weight_kg'];
    $uId = $r['user_id'];

    $db->query("UPDATE recycles SET points = $points , co2_kg = $co3 , status = 'done' WHERE id = $rId ");
    $db->query("UPDATE users SET points = points + $points WHERE id = $uId");

    $db->commit();
    go('recycle.php' , "ได้รับ $points");
}

$row = $db->query("SELECT r.id , r.weight_kg , r.item_name , r.delivery_type , r.status , r.address , r.image , u.name AS member FROM recycles r JOIN users u WHERE u.id = r.user_id ORDER BY id DESC")->fetch_all(1);



?>