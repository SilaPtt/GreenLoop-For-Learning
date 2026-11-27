<?php
require_once __DIR__ . '/../init.php';
$admin = me();

if(!$admin) go('../login.php' , 'กรูณาล็อกอิน' , 'warning');
if($admin['role'] !== 'admin') go('../index.php' , 'สำหรับแอดมิน' , 'danger');

$sumRecycles = $db->query("SELECT COUNT(*) AS n , COALESCE(SUM(weight_kg), 0) AS kg, COALESCE(SUM(co2_kg), 0) AS co2 FROM recycles where STATUS = 'done'")->fetch_assoc();
$newContent = $db->query("SELECT * FROM contents WHERE start_at <= NOW() AND (end_at IS NULL OR end_at > NOW()) ORDER BY start_at DESC ")->fetch_all(1);

$MC = $db->query("SELECT COUNT(*) FROM users where role = 'user' AND status = 'active'")->fetch_row()[0];
$MCS = $db->query("SELECT COUNT(*) FROM users where role = 'user' AND status = 'suspended'")->fetch_row()[0];
$allReDone = $db->query("SELECT COUNT(*) FROM recycles where status = 'done'")->fetch_row()[0];
$allRepending = $db->query("SELECT COUNT(*) FROM recycles WHERE status = 'pending'")->fetch_row()[0];
$contentAll = $db->query("SELECT COUNT(*)FROM contents ORDER BY id DESC")->fetch_row()[0];
$notiNotread = $db->query("SELECT COUNT(*) FROM notifications where is_read = 0 order BY id DESC")->fetch_row()[0];

$byMonth = $db->query("SELECT DATE_FORMAT(created_at, '%Y-%m') AS m, COALESCE(SUM(co2_kg), 0) AS v FROM recycles WHERE status = 'done' GROUP BY m ORDER BY m")->fetch_all(1);
$byCat = $db->query("SELECT c.name AS m, COALESCE(SUM(r.weight_kg), 0) AS v FROM recycles r JOIN categories c ON c.id = r.category_id WHERE r.status = 'done' GROUP BY c.id, m ORDER BY m")->fetch_all(1);
