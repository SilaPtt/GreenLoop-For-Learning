<?php
require_once __DIR__ . '/../init.php';

$u = me();
if(!$u) go('../login.php' , 'เข้าสุ่ระบบก่อน' , 'danger');

$uId = (int) $u['id'];
$user = $db->query("SELECT * FROM users WHERE id = $uId")->fetch_assoc();

$_SESSION['user']['points'] = $user['points'];


$product = $db->query("SELECT * FROM products WHERE is_active = 1 ORDER BY created_at")->fetch_all(1);