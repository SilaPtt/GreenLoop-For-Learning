<?php
require_once __DIR__ . '/../init.php';

$u = me();

$uId = (int) $u['id'];


if($_POST && isset($_POST['buy_now'])){
    $productId = filter_var($_POST['product_id']?? '' , FILTER_VALIDATE_INT);
    $quantity = filter_var($_POST['quantity']?? '' , FILTER_VALIDATE_INT);
    $pointsUsed = filter_var($_POST['points_to_use']?? '' , FILTER_VALIDATE_INT);
    $address = trim($_POST['shipping_address']?? '');

    $s = $db->query("SELECT * FROM products WHERE id = $productId AND is_active = 1")->fetch_assoc();   

    $uPrice = (int)((float) $s['price_thb'] * 100);

    $orderNum = date('Ymd') . random_int(100 , 999);
    
    $subtotal = $uPrice * $quantity;
    $discount = $pointsUsed * 10;
    $amount = $subtotal - $discount;

    $sub = number_format($subtotal / 100 , 2, '.' . '');
    $dis = number_format($discount / 100 , 2 , '.' . '');
    $status = $amount > 0 ? 'pending' : 'approved';

    $slipname = upload('payment_slip');
    $slip = 'upload/' . $slipname;

    $db->query("INSERT INTO orders (order_number , user_id , subtotal , points_used , discount_amount , shipping_address , status , payment_slip_path)
    VALUES ($orderNum , $uId , '$sub'  , $pointsUsed , '$dis'  , '$address' , '$status' , '$slip')");

    $orderId = $db->insert_id;
    $name = $db->real_escape_string($s['name']);
    $impact = $db->real_escape_string($s['eco_impact']);
    $price = number_format($uPrice / 100 , 2 , '.' . '');

    $db->query("INSERT INTO orders_items (order_id , product_id , product_name , quantity , unit_price , eco_impact ) 
    VALUES ($orderId , $productId , '$name' , '$quantity' , '$price' , '$impact')");

    $db->query("UPDATE products SET stock = stock - '$quantity' WHERE  id = $productId AND stock >= '$quantity'");

    if($pointsUsed > 0){
        $db->query("UPDATE users SET points = points - $pointsUsed where id = $uId AND points >= $pointsUsed");
    }
    $db->commit();
    go('store.php' , "เลขที่ $orderNum");

}

$productId = filter_var($_GET['product']?? '' ,FILTER_VALIDATE_INT);
$product = $db->query("SELECT * FROM products WHERE id = $productId AND is_active = 1")->fetch_assoc();   

$userPoints = (int) $db->query("SELECT points FROM users WHERE id = $uId")->fetch_assoc()['points']?? 0;

?>