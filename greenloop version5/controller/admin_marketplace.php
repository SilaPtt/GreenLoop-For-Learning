<?php
require_once __DIR__ . '/../init.php';

$admin = me();
if(!$admin) go('../login.php' , 'เข้าสู่ระบบ' , 'danger');
if($admin['role'] !== 'admin') go('../index.php' , 'สำหรับหน้าแอดมิน' , 'danger');



if(isset($_POST['order_action'])){
    $orderId  = filter_var($_POST['order_id']?? '', FILTER_VALIDATE_INT);

    $db->query("UPDATE orders SET status = 'approved' WHERE id = $orderId AND status = 'pending'");

    $db->commit();
    go('store.php' , 'ตรวจรับคำขอสั่งซื้อ');
}
$order = $db->query("SELECT o.* , u.name ,
(SELECT GROUP_CONCAT(CONCAT(product_name , 'x' , quantity)) FROM orders_items WHERE order_id = o.id) AS item,
(SELECT COALESCE(unit_price * quantity) FROM orders_items WHERE order_id = o.id) AS total
FROM orders o JOIN users u WHERE o.user_id = u.id AND o.status = 'pending' ORDER BY created_at")->fetch_all(1);


?>