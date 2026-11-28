<?php
require_once __DIR__ . '/../init.php';

$u = me();
if(!$u) go('../login.php' , 'เข้าสู่ระบบก่อน' , 'danger');

$uId = (int) $u['id'];
$user = $db->query("SELECT points FROM users WHERE id = $uId");

$_SESSION['user']['points'] = $u['points'];

if(isset($_POST['save'])){
    $email = $_POST['email'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];

    $emailhash = $db->real_escape_string($email);
    $db->query("UPDATE users SET email = '$email' , name = '$name' , phone = '$phone' where id = $uId");

    $_SESSION['user']['email'] = trim($_POST['email']);
    $_SESSION['user']['name'] = trim($_POST['name']);
    $_SESSION['user']['phone'] = trim($_POST['phone']);

    go('profile.php' , 'แก้ไขข้อมูลส่วนตัว');
}

if(isset($_POST['change'])){
    $uId = (int) $u['id'];
    $cur = $_POST['current'];
    $password1 = $_POST['password1'];
    $password2 = $_POST['password2'];

    if($password1 !== $password2){
        go('profile.php' , 'รหัสผ่านใหม่ยืนยันไม่ถูกต้อง' , 'danger');
    }
    if($cur === '' || $password1 === '' || $password2 === ''){
        go('profile.php' , 'กรุณาใส่ค่า' , 'danger');
    }
    $acc = $db->query("SELECT password FROM users WHERE id = $uId")->fetch_assoc();

    if(!$acc || !password_verify($cur , $acc['password'])){
        go('profile.php' , 'รหัสผ่านปัจจุบันยืนยันไม่ถูกต้อง' , 'danger');
    }
    $ph = password_hash($password1 , PASSWORD_DEFAULT);
    if(!$db->query("UPDATE users SET password = '$ph' WHERE id = $uId")){
        go('profile.php' , 'เปลี่ยนรหัสผ่านไม่สำเร็จ' , 'danger');
    }
    go('profile.php' , 'แก้ไขรหัสผ่านสำเร็จ');
}