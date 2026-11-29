<?php
require_once __DIR__ . '/../init.php';

$u = me();
if(!$u) go('../login.php' , 'เข้าสู่ระบบก่อน' , 'danger');



$sumRecycles = $db->query("SELECT COUNT(*) as n , COALESCE(sum(weight_kg) , 0) AS kg , COALESCE(sum(co2_kg) , 0) AS co2 FROM recycles WHERE status = 'done'")->fetch_assoc();
$userPoints = $db->query("SELECT id,name,points FROM users WHERE role = 'user' AND status = 'active' ORDER BY points DESC")->fetch_all(1);