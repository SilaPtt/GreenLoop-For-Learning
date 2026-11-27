<?php
require_once __DIR__ . '/../init.php';

$u = me();
if(!$u) go('../login.php' , 'เข้าสุ่ระบบก่อน' , 'danger');


if(isset($_POST['save'])){
    $uId = $u['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $db->query("UPDATE users SET name = '$name' , email = '$email' , phone = '$phone' WHERE id = $uId");

    $_SESSION['user']['name'] = $_POST['name'];
    $_SESSION['user']['email'] = $_POST['email'];
    $_SESSION['user']['phone'] = $_POST['phone'];

    go('profile.php' , 'แก้ไขโปรไฟล์');
}

if(isset($_POST['change'])){
    $uId = $u['id'];
    $cur = $_POST['current'];
    $password1 = $_POST['password1'];
    $password2 = $_POST['password2'];


    if($cur === '' || $password1 === '' || $password2 === ''){
        go('profile.php' , 'กรุณาใส่ค่า' , 'danger');
    }
    if($password1 !== $password2){
        go('profile.php' , 'รหัสผ่านไม่ตรง' , 'danger');
    }

    $acc = $db->query("SELECT password FROM users WHERE id = $uId")->fetch_assoc();

    if(!$acc || !password_verify($cur , $acc['password'])){
        go('profile.php' , 'รหัสผ่านไม่ถูกต้อง' , 'danger');
    }
    $ph = password_hash($password1 , PASSWORD_DEFAULT);
    if(!$db->query("UPDATE users SET password = '$ph' WHERE id = $uId")){
    go('profile.php' , 'เปลี่ยนรหัสผ่านไม่สำเร็จ' , 'danger');
    }

    go('profile.php' , 'สำเร็จ');
}






?>