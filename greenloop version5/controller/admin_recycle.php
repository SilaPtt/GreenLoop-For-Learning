<?php
require_once __DIR__ . '/../init.php';

$admin = me();
if(!$admin) go('../login.php' , 'เข้าสู่ระบบ' , 'danger');
if($admin['role'] !== 'admin') go('../index.php' , 'สำหรับหน้าแอดมิน' , 'danger');

if(isset($_POST['rejected'])){
    $uid = $_POST['id'];
    $db->query("UPDATE recycles SET status = 'rejected' WHERE id = $uid");
    $db->commit();
    go('recycle.php' , 'ปฏิเสธ' , 'danger');

}
if(isset($_POST['approve'])){
    $rId = $_POST['id'];

    $r = $db->query("SELECT r.weight_kg , r.user_id , c.co2_per_kg FROM recycles r JOIN categories c ON r.category_id = c.id WHERE r.status = 'pending' ")->fetch_assoc();

    $points = round($r['weight_kg'] * 20);
    $co2 = $r['weight_kg'] * $r['co2_per_kg'];
    $userId = $r['user_id'];

    $db->query("UPDATE recycles SET points = $points , co2_kg = $co2 , status = 'done' WHERE id = $rId");
    $db->query("UPDATE users SET points = points + $points WHERE id = $userId");
    $db->commit();
    go('recycle.php' , "ได้รับ $points");
}

$row = $db->query("SELECT r.id , r. item_name ,r.status , r.address , r.status , r.delivery_type , r.image,r.weight_kg , u.name AS member FROM recycles r JOIN users u WHERE r.user_id = u.id ORDER BY id DESC")->fetch_all(1);




?>