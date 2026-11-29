<?php
require_once __DIR__ . '/../init.php';

$u = me();
if(!$u) go('../login.php' , 'เข้าสู่ระบบก่อน' , 'danger');

$uId = (int) $u['id'];

if(isset($_POST['save'])){
    $email = $_POST['email'];
    $name = $_POST['name'];
    $phone = $_POI['phone'];

    $db->query("UPDATE users SET email = '$email' , name = '$name' , phone = '$phone' WHERE id = $uId");

    $_SESSION['user']['name'] = trim($_POST['name']);
    $_SESSION['user']['email'] = trim($_POST['email']);
    $_SESSION['user']['phone'] = trim($_POST['phone']);

    go('profile.php' , 'แก้ไขข้อมูลส่วนตัว');

}

if(isset($_POST['change'])){
    $curr = $_POST['current'];
    $password1 = $_POST['password'];
    $password2 = $_POST['password2'];

    if($password1 !== $password2){
        go('profile.php' , 'รหัสผ่านไม่ถูกต้อง' , 'danger');
    }
    if($password1 === '' || $curr === '' || $password2 === ''){
        go('profile.php' , 'รหัสผ่านห้ามว่าง' , 'danger');
    }
    $user = $db->query("SELECT password FROM users WHERE id = $uId")->fetch_assoc();

    if(!$user || !password_verify($curr , $user['password'])){
        go('profile.php' , 'รหัสปัจจุบันไม่ถูต้อง' ,'danger');
    }
    $ph = password_hash($password1 , PASSWORD_DEFAULT);
    if(!$db->query("UPDATE users SET password = '$ph' WHERE id = $uId")){
        go('profile.php' , 'รหัสผ่านใหม่ไม่ถูกต้อง' , 'danger');
    }
    go('profile.php' , 'แก้ไขรหัสผ่าน');
}

?>