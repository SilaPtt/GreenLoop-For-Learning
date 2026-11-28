<?php
require_once __DIR__ . '/../init.php';
$admin = me();

if(!$admin) go('../login.php' , 'กรูณาล็อกอิน' , 'warning');
if($admin['role'] !== 'admin') go('../index.php' , 'สำหรับแอดมิน' , 'danger');

if(isset($_POST['delete'])){
    $uId = (int) $_POST['id'];
    $db->query("DELETE FROM contents WHERE id = $uId");
    go('content.php' , 'ลบ' , 'danger');
}


if($_POST){
    $uId = (int) $_POST['id'];
    $title = $_POST['title'];
    $body = $_POST['body'];
    $startAt = $_POST['start_at'];
    $endAt = $_POST['end_at'];

    if($uId > 0 ){
        $db->query("UPDATE contents SET title = '$title' , body = '$body' , start_at = '$startAt' , end_at = '$endAt' where id = $uId");
    } else {
        $adminId = $admin['id'];
        $db->query("INSERT INTO contents (title , body , start_at , end_at , user_id) VALUES ('$title' , '$body' , '$startAt' , '$endAt' , $adminId )");
    }
    go('content.php' , 'อัพเดทเนื้อหา');
}
$edit = [
    'id' => '',
    'title' => '',
    'body' => '',
    'start_at' => '',
    'end_at' => ''
];
$rows = $db->query("SELECT * , IF(start_at > NOW() , 'รอเผยแพร่' ,IF(end_at < NOW() , 'หมดเวลา' , 'กำลังแสดง')) AS live FROM contents ORDER BY start_at DESC")->fetch_all(1);

$local = function($q){
    return $q ? date('Y-m-i' ,  strtotime($q)): null;
}
?>