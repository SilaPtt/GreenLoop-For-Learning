<?php

require_once __DIR__ . '/../init.php';

if(isset($_POST['change'])){
$email = $_POST['email'];
$password = $_POST['password'];
$password2 = $_POST['password2'];
$question = $_POST['question'];
$answer = $_POST['answer'];

if($password !== $password2){
    go('forogot.php' , 'ยืนยันรหัสผ่านไม่ถูกต้อง' , 'danger');
}

$emailHash = $db->real_escape_string($email);
$user = $db->query("SELECT id,question,answer FROM users WHERE email = '$emailHash'")->fetch_assoc();

if(!$user || $question !== $user['question'] || !password_verify($answer , $user['answer'])){
    go('forgot.php' , 'คำถามหรือคำตอบไม่ถูกต้อง' , 'danger');
}

$ph = password_hash($password , PASSWORD_DEFAULT);
$ah = password_hash($answer , PASSWORD_DEFAULT);

$id = (int) $user['id'];
if(!$db->query("UPDATE users SET password = '$ph' , answer = '$ah' WHERE id = $id")){
    go('forogot.php' , 'รหัสผ่านหรือคำตอบไม่ถูกต้อง' , 'danger');
}
go('../login.php' , 'เปลี่ยนรหัสผ่านสำเร็จ');
}


?>