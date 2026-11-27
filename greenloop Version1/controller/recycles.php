
<?php

$u = me();
if(!$u) go('../login.php' , 'เข้าสู่ระบบ' , 'danger');

$cats = $db->query("SELECT * FROM categories ORDER BY id DESC")->fetch_all(1);
$uId = (int) $u['id'];

if($_POST){
    $cateId = $_POST['category_id'];
    $deli = $_POST['delivery_type'];
    $address = $_POST['address'];
    $item = $_POST['item_name'];
    $weight = $_POST['weight_kg'];

    $img = upload('image');

    $db->query("INSERT INTO recycles (item_name , delivery_type , address , weight_kg , category_id , user_id , image) VALUES ('$item' , '$deli' , '$address' , $weight , $cateId , $uId , '$img')");

    go('recycle.php#recycle-form' , 'ส่งคำขอ');
}

$rowRecycle = $db->query("SELECT COALESCE(sum(weight_kg), 0) AS total FROM recycles where user_id = $uId AND status = 'done'")->fetch_row()['total']?? null;
?>