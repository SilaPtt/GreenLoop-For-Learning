<?php
require_once __DIR__ . '/../init.php';

if(isset($_POST['change'])){
    
$email = trim($_POST['email']?? '');

$password = $_POST['password']?? '';
$password2 = $_POST['password2']?? '';
$question = $_POST['question']?? '';
$answer = trim($_POST['answer']?? '');

if($email === '' || $question === '' || $answer === '' || $password === '' || $password2 === ''){
    go('forgot.php' , 'กรอกข้อมูลให้ครบถ้วน' , 'danger');
}
if($password !== $password2){
    go('forgot.php' , 'รหัสผ่านไม่ตรงกัน' , 'danger');
}
if(mb_strlen($password) < 8){
    go('forgot.php' , 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร' , 'danger');
}
$emailH = $db->real_escape_string($email);
$user = $db->query("SELECT id,question,answer FROM users WHERE email = '$emailH'")->fetch_assoc();


if(!$user || $user['question'] !== $question || !password_verify($answer , $user['answer'])){
    go('forgot.php' , 'คำถามหรือคำตอบไม่ถูกต้อง' , 'danger');
}

$ph = password_hash($password , PASSWORD_DEFAULT);
$ah = password_hash($answer , PASSWORD_DEFAULT);


$id = (int) $user['id'];
if(!$db->query("UPDATE users SET password = '$ph' , answer = '$ah' WHERE id = $id")){
    go('forgot.php' , 'รหัสผ่านไม่ถูกต้อง' , 'danger');
}
go('../login.php' , 'เปลี่ยนรหัสผ่านสำเร็จ');
}
?>