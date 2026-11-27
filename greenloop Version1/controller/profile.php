<?php

$u = me();
if(!$u) go('../login.php' , 'เข้าสู่ระบบ' , 'danger');

if(isset($_POST['save'])){
    $uId = (int) $u['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $db->query("UPDATE users SET email = '$email' , name = '$name' , phone = '$phone' WHERE id = $uId");

    $_SESSION['user']['name'] = trim($_POST['name']);
    $_SESSION['user']['email'] = trim($_POST['email']);
    $_SESSION['user']['phone'] = trim($_POST['phone']);

    go('profile.php' , 'อัพเดท');

}
if(isset($_POST['change'])){
    $uId = (int) $u['id'];
    $current = $_POST['current'] ?? '';
    $password1 = $_POST['password1'] ?? '';
    $password2 = $_POST['password2']?? '';

    if($current === '' || $password1 === '' || $password2 === ''){
        go('profile.php' , 'กรอกข้อมูลให้ครบถ้วน' , 'danger');
    }

    if(mb_strlen($password1) < 8){
            go('profile.php' , 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร' , 'danger');
    }

    if($password1 !== $password2){
    go('profile.php' , 'รหัสผ่านไม่ตรงกัน' , 'danger');
}
$accout = $db->query("SELECT password FROM users WHERE id = $uId")->fetch_assoc();

if(!$accout || !password_verify($current, $accout['password'])){
    go('profile.php' , 'รหัสผ่านไม่ถูกต้อง' , 'danger');
}

    $ph = password_hash($password1 , PASSWORD_DEFAULT);
    $pSave = $db->real_escape_string($ph);

    if(!$db->query("UPDATE users SET password = '$pSave' WHERE id = $uId")){
        go('profile.php' ,'เปลี่ยนรหัสผ่านไม่สำเร็จ' , 'danger');
    }
    go('profile.php' , 'สำเร็จ');
}
?>