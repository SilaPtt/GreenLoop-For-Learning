<?php
require_once __DIR__ . '/../init.php';

$u = me();
if(!$u) go('../login.php' , 'เข้าสู่ระบบก่อน' , 'danger');

$uId = (int) $u['id'];


$products = $db->query("SELECT * FROM products WHERE is_active = 1 ORDER BY created_at DESC")->fetch_all(1);

$userStatus = $db->query("SELECT o.status , o.order_number , ot.product_name, u.name,
(SELECT COALESCE(unit_price * quantity - discount)  FROM orders_items WHERE order_id = o.id) AS total
FROM orders o JOIN orders_items ot ON o.id = ot.order_id
JOIN users u ON o.user_id = u.id WHERE u.id = $uId")->fetch_all(1);

?>