<?php
require_once __DIR__ . '/../init.php';
$admin = me();
if(!$admin) go('../login.php' , 'เข้าสู่ระบบก่อน' , 'danger');
if($admin['role'] !== 'admin') go('../index.php' , 'ไม่สามารถเข้าหน้าแอดมินได้' , 'danger');

if(isset($_POST['T'])){
    $id = $_POST['id'];
    if($id > 0){
        $db->query("UPDATE users SET status = IF(status = 'active' , 'suspended' , 'active') WHERE role = 'user' AND id = $id");
    }
    go('user.php' , 'อัพเดท');
}

$rows = $db->query("SELECT * FROM users WHERE role = 'user' ORDER BY id DESC")->fetch_all(1);