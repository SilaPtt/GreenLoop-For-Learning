<?php
require_once __DIR__ . '/../init.php';
$admin = me();

if(!$admin) go('../login.php' , 'กรูณาล็อกอิน' , 'warning');
if($admin['role'] !== 'admin') go('../index.php' , 'สำหรับแอดมิน' , 'danger');

if(isset($_POST['reject '])){
    $db->query("UPDATE recycles SET status = 'rejected'");
    $db->commit();
    go('recycle.php' , 'ปฏิเสธ' , 'danger');
}
if(isset($_POST['approve'])){
    $rId = (int) $_POST['id']?? 0;

    $r = $db->query("SELECT r.weight_kg, r.user_id, c.co2_per_kg FROM recycles r JOIN categories c ON c.id = r.category_id WHERE r.id = $rId AND r.status = 'pending' ")->fetch_assoc();

    // var_dump($r);exit;
    $points = round($r['weight_kg'] * 20);
    $co2 = $r['weight_kg'] * $r['co2_per_kg'];
    $uId = $r['user_id'];

    $db->query("UPDATE recycles SET status = 'done' ,points = $points , co2_kg = $co2  where id = $rId");
    $db->query("UPDATE users SET points = points + $points WHERE id = $uId");
    $db->commit();

    go('recycle.php' , "ได้รับ $points แต้ม");
} 
$rows = $db->query("SELECT r.id , r.item_name , r.image , r.weight_kg , r.status , r.delivery_type , r.address , u.name AS member FROM recycles r JOIN users u ON u.id = r.user_id ORDER BY id DESC")->fetch_all(1);


