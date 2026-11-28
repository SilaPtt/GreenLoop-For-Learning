<?php
require_once __DIR__ . '/../init.php';

$admin = me();
$adminId = $admin['id'];
if(!$admin) go('../login.php' , 'เข้าสู่ระบบก่อน' , 'danger');
if($admin['role'] !== 'admin')  go('../index.php' , 'สำหรับแอดมิน' , 'danger');

if(isset($_POST['order_action'])){
    $orderId = filter_var($_POST['order_id']?? '' , FILTER_VALIDATE_INT);

    $db->query("UPDATE orders SET status = 'approved' WHERE id = $orderId AND status = 'pending'");
    $db->commit();
    go('store.php' , 'ตรวจรับ');
}

$order = $db->query("SELECT o.* , u.name , (SELECT GROUP_CONCAT(CONCAT(product_name , 'x' , quantity)) FROM orders_items WHERE order_id = o.id) AS item, (SELECT COALESCE(unit_price * quantity) FROM orders_items WHERE order_id = o.id) AS total FROM orders o JOIN users u ON o.user_id = u.id WHERE o.status = 'pending' ORDER BY created_at")->fetch_all(1);
?>