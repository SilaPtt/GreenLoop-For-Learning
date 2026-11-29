<?php
require_once __DIR__ . '/../init.php';

$admin = me();
if(!$admin) go('../login.php' , 'เข้าสู่ระบบ' , 'danger');
if($admin['role'] !== 'admin') go('../index.php' , 'สำหรับหน้าแอดมิน' , 'danger');

if(isset($_POST['T'])){
    $id = $_POST['id'];
    if($id > 0){

        $db->query("UPDATE users SET status = IF(status = 'active' , 'suspended' , 'active') WHERE id = $id");
    }
    go('user.php' , 'อัพเดท');
}
$row = $db->query("SELECT * FROM users WHERE role ='user' ORDER BY id DESc")->fetch_all(1);



?>