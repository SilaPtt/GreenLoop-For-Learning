<?php
require_once __DIR__ . '/../init.php';

$u = me();
if(!$u) go('../login.php' , 'เข้าสู่ระบบก่อน' , 'danger');

$uId = (int) $u['id'];


if($_POST && isset($_POST['buy_now'])){
    $productId = filter_var($_POST['product_id']?? '' , FILTER_VALIDATE_INT);
    $quantity = filter_var($_POST['quantity']?? '' , FILTER_VALIDATE_INT);
    $pointsUsed = filter_var($_POST['points_to_use']?? '' , FILTER_VALIDATE_INT);
    $address = trim($_POST['shipping_address']?? '');

    $products = $db->query("SELECT * FROM products WHERE id = $productId AND is_active = 1")->fetch_assoc();

    $orderNum = date('Ymd') .random_int(100,999);
    $uPrice = (int) ((float) $products['price_thb'] * 100);

    $subtotal = $uPrice * $quantity;
    $discount = $pointsUsed * 10;
    $amount = $subtotal - $discount;
    $sub = number_format($subtotal / 100 , 2 , '.' . '');
    $dis = number_format($discount / 100 , 2 , '.' . '');

    $status = $amount > 0 ? 'pending' : 'approved';
    $slipname = upload('payment_slip');
    $slip = 'upload/' . $slipname;

    $db->query("INSERT INTO orders (order_number , subtotal , discount , points_used , status , shipping_address , payment_slip_path , user_id)
    VALUES ($orderNum , '$sub' , '$dis' , $pointsUsed , '$status' , '$address' , '$slip' , $uId)");

    $orderId = $db->insert_id;
    $name = $db->real_escape_string($products['name']);
    $impact = $db->real_escape_string($products['eco_impact']);
    $price = number_format($uPrice / 100 , 2 , '.' . '');

    $db->query("INSERT INTO orders_items (order_id , product_id , product_name , quantity , eco_impact , unit_price)
    VALUES ($orderId , $productId ,'$name' , '$quantity' , '$impact' , '$price')");

    $db->query("UPDATE products SET stock = stock - '$quantity' WHERE id = $productId AND stock >= '$quantity'");

    if($pointsUsed > 0){
        $db->query("UPDATE users SET points = points - $pointsUsed WHERE id = $uId AND points >= $pointsUsed");
    }
    $db->commit();
    go('store.php' , "ส่งเลขที่ $orderNum");

}

$productId = filter_var($_GET['product']?? '' , FILTER_VALIDATE_INT);
$product = $db->query("SELECT * FROM products WHERE id = $productId AND is_active = 1")->fetch_assoc();

$userPoints = (int) $db->query("SELECT points FROM users WHERE id = $uId")->fetch_assoc()['points'];




?>