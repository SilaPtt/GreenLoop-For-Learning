<?php

$u = me();
if(!$u) go('../login.php' , 'เข้าสู่ระบบ' , 'danger');

$uId = (int) $u['id'];
$user = $db->query("SELECT points from users where id = $uId ")->fetch_assoc();

$u['points'] = (int) $user['points'];
$_SESSION['user']['points'] = $u['points'];

$products = $db->query("SELECT * FROM products WHERE is_active = 1 ORDER BY created_at DESC")->fetch_all(1);