<?php
require_once __DIR__ . '/../init.php';

$admin = me();
$adminId = $admin['id'];
if(!$admin) go('../login.php' , 'เข้าสู่ระบบก่อน' , 'danger');
if($admin['role'] !== 'admin')  go('../index.php' , 'สำหรับแอดมิน' , 'danger');

$byMonth = $db->query("SELECT DATE_FORMAT(created_at , '%Y - %M') AS m , COALESCE(SUM(weight_kg), 0) AS v FROM recycles WHERE status = 'done' GROUP BY m ORDER BY m")->fetch_all(1);
$byCat = $db->query("SELECT c.name AS m, COALESCE(SUM(weight_kg), 0) AS v FROM recycles r JOIN categories c ON r.category_id = c.id WHERE r.status = 'done' GROUP BY r.id , m ORDER BY m ")->fetch_all(1);




?>
