<?php
require_once __DIR__ . '/../init.php';
$admin = me();

if(!$admin) go('../login.php' , 'กรูณาล็อกอิน' , 'warning');
if($admin['role'] !== 'admin') go('../index.php' , 'สำหรับแอดมิน' , 'danger');

if($_POST && isset($_POST['order_action'])){
    $orderId = filter_var($_POST['order_id']?? '', FILTER_VALIDATE_INT);
    $action = $_POST['order_action'];

     $db->begin_transaction();
     $order = $db->query("SELECT * FROM orders WHERE id = $orderId FOR UPDATE ")->fetch_assoc();


    $db->query("UPDATE orders SET status = 'approved' WHERE id = $orderId AND status = 'pending' ");

    $db->commit();
    go('store.php' , 'อนุมัติการชำระเงิน');  
}

$order = $db->query("SELECT o.* , u.name ,
(SELECT GROUP_CONCAT(CONCAT(product_name, 'x' , quantity)) FROM orders_items WHERE order_id = o.id) AS item_list,
(SELECT COALESCE(SUM(unit_price * quantity), 0) FROM orders_items WHERE order_id = o.id) - o.discount_amount AS total_after_points
 FROM orders o JOIN users u ON o.user_id = u.id WHERE o.status = 'pending' ORDER BY created_at")->fetch_all(1);
?>