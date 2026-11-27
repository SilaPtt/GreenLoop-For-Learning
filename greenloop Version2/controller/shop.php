<?php

$u = me();

if(!$u) go('../login.php' , 'กรุณาเข้าสู่ระบบ' , 'danger');


$uId = (int) $u['id'];
$user = $db->query("SELECT points FROM users WHERE id = $uId")->fetch_assoc();

$_SESSION['user']['points'] = $user['points'];

$product = $db->query("SELECT * FROM products WHERE is_active = 1 ORDER BY created_at DESC")->fetch_all(1);


?>