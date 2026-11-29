<?php
require_once __DIR__ . '/../init.php';

$admin = me();
if(!$admin) go('../login.php' , 'เข้าสู่ระบบ' , 'danger');
if($admin['role'] !== 'admin') go('../index.php' , 'สำหรับหน้าแอดมิน' , 'danger');

$newContent = $db->query("SELECT * FROM contents WHERE start_at <= NOW() AND (end_at > NOW()) ORDER BY start_at DESC")->fetch_all(1);
$sumRecycles = $db->query("SELECT  COALESCE(sum(weight_kg) , 0) AS kg , COALESCE(sum(co2_kg) , 0) AS co2 FROM recycles WHERE status = 'done'")->fetch_assoc();

$MC = $db->query("SELECT COUNT(*) FROM users WHERE role = 'user' AND status = 'active'")->fetch_row()[0];
$SC = $db->query("SELECT COUNT(*) FROM products WHERE is_active = 1")->fetch_row()[0];
$RC = $db->query("SELECT COUNT(*) FROM recycles WHERE status = 'done'")->fetch_row()[0];
$NOTIC = $db->query("SELECT COUNT(*) FROM notifications WHERE is_read = 1")->fetch_row()[0];
$OC = $db->query("SELECT COUNT(*) FROM orders WHERE status = 'approved'")->fetch_row()[0];
$CC = $db->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetch_row()[0];
$FC = $db->query("SELECT COALESCE(sum(unit_price * quantity - discount)) AS total FROM orders_items JOIN orders o WHERE order_id = o.id")->fetch_row()[0];

$byMonth = $db->query("SELECT DATE_FORMAT(created_at , '%y-%m') AS m , COALESCE(sum(weight_kg), 0) AS v FROM recycles WHERE status = 'done' GROUP BY m ORDER BY m")->fetch_all(1);
$byCat = $db->query("SELECT c.name as m ,  COALESCE(sum(weight_kg), 0) AS v FROM recycles r JOIN categories c ON r.category_id = c.id WHERE r.status = 'done' GROUP BY r.id,m ORDER BY m")->fetch_all(1);



?>