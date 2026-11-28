<?php
require_once __DIR__ . '/../init.php';

$u = me();
if(!$u) go('../login.php' , 'เข้าสู่ระบบก่อน' , 'danger');

$uId = (int) $u['id'];
$user = $db->query("SELECT points FROM users WHERE id = $uId");

$_SESSION['user']['points'] = $u['points'];

$product = $db->query("SELECT * from products WHERE is_active = 1 ORDER BY created_at")->fetch_all(1);


?>