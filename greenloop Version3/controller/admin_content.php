<?php
require_once __DIR__ . '/../init.php';
$admin = me();
if(!$admin) go('../login.php' , 'เข้าสู่ระบบก่อน' , 'danger');
if($admin['role'] !== 'admin') go('../index.php' , 'ไม่สามารถเข้าหน้าแอดมินได้' , 'danger');

if(isset($_POST['delete'])){
    $id = $_POST['id'];
    $db->query("DELETE FROM contents WHERE id = $id ");
    go('content.php' , 'ลบ' , 'danger');
}
if($_POST){
    $startAt = $_POST['start_at'];
    $endAt = $_POST['end_at'];
    $title = $_POST['title'];
    $body = $_POST['body'];
    $id = $_POST['id'];

    if($id > 0){
        $db->query("UPDATE contents SET title = '$title' , body = '$body' , start_at = '$startAt' , end_at = '$endAt'");
    } else {
        $adminId = (int) $admin['id'];
        $db->query("INSERT INTO contents (title , body , start_at , end_at , user_id) VALUES ('$title' , '$body' , '$startAt' , '$endAt' , $adminId)");
    }
    go('content.php' , 'อัพเดท');

}

$edit = [
    'id' => '',
    'title' => '',
    'body' => '',
    'start_at' => '' , 
    'end_at' => ''
];
$rows = $db->query("SELECT * , IF(start_at > NOW() , 'รอแสดงผล', IF(end_at < NOW() , 'หมดเวลา' , 'กำลังแสดง')) AS live FROM contents ORDER BY start_at DESc")->fetch_all(1);

$local = function($q){
    return $q ? date('Y-m-d' , strtotime($q)): null;
}

?>