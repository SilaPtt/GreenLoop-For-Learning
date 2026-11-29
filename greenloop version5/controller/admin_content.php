<?php
require_once __DIR__ . '/../init.php';

$admin = me();
if(!$admin) go('../login.php' , 'เข้าสู่ระบบ' , 'danger');
if($admin['role'] !== 'admin') go('../index.php' , 'สำหรับหน้าแอดมิน' , 'danger');


if(isset($_POST['delete'])){
    $id = (int) $_POST['id'];
    $db->query("DELETE FROM contents WHERE id = $id");
    go('content.php' , 'ลบ' , 'danger');
}

if($_POST){
    $startAt = $_POST['start_at'];
    $endAt = $_POST['end_at'];
    $title = $_POST['title'];
    $body = $_POST['body'];
    $uId = (int) $_POST['id'];
    
   
    if($uId > 0){
        $db->query("UPDATE contents SET title = '$title' , body = '$body' , start_at = '$startAt' , end_at = '$endAt' WHERE id = $uId");
    } else {
        $adminId = (int) $admin['id'];
        $db->query("INSERT INTO contents (user_id , title , body , start_at , end_at) VALUES ($adminId , '$title' , '$body' , '$startAt' , '$endAt')");
    }
    go('content.php' , 'อัพเดท');
}
$edit = [
    'id' => '',
    'title' => '',
    'body' => '',
    'start_at' => '',
    'end_at' => ''
    ];
    $rows = $db->query("SELECT * , IF(start_at > NOW(), 'รอแสดงผล' , IF(end_at < NOW() , 'หมดเวลา' , 'กำลังแสดง')) AS live FROM contents ORDER BY start_at DESC")->fetch_all(1);

    $local = function($q){
        return $q ? date('Y-m-i' , strtotime($q)): null;
    }
?>