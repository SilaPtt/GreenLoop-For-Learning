<?php
require_once __DIR__ . '/../init.php';
$admin = me();
if(!$admin) go('../login.php' , 'เข้าสู่ระบบก่อน' , 'danger');
if($admin['role'] !== 'admin') go('../index.php' , 'ไม่สามารถเข้าหน้าแอดมินได้' , 'danger');


if(isset($_POST['reject'])){
    $id = $_POST['id'];
    $db->query("UPDATE recycles SET status = 'rejected' WHERE id = $id");
    $db->commit();
    go('recycle.php' , 'ปฏิเสธ'  , ' danger');
}
if(isset($_POST['approved'])){
    $rid = $_POST['id'];

    $r = $db->query("SELECT r.weight_kg , r.user_id , c.co2_per_kg FROM recycles r JOIN categories c ON c.id = r.category_id WHERE r.id = $rid AND status = 'pending'")->fetch_assoc();

    $points = round($r['weight_kg'] * 20);
    $co2 = $r['weight_kg'] * $r['co2_per_kg'];
    $userId = $r['user_id'];

    $db->query("UPDATE recycles SET status = 'done' , points = $points , co2_kg = $co2 WHERE id = $rid");
    $db->query("UPDATE users SET points = points + $points WHERE id = $userId");

    $db->commit();
    go('recycle.php' , "ได้รับ $points");
}
$row = $db->query("SELECT r.id , r.item_name , r.weight_kg , r.status , r.delivery_type , r.address,r.image , u.name AS member FROM recycles r JOIN users u WHERE r.user_id = u.id ORDER BY id DESC")->fetch_all(1);


?>