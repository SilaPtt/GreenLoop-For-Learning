<?php
require_once __DIR__ . '/../init.php';

$name = trim($_POST['name']?? '');
$email = trim($_POST['email']?? '');
$phone = trim($_POST['phone']?? '');
$password = $_POST['password']?? '';
$question = $_POST['question']?? '';
$answer = trim($_POST['answer']?? '');


$ph = password_hash($password , PASSWORD_DEFAULT);
$AH = password_hash($answer , PASSWORD_DEFAULT);

$db->query("INSERT INTO users (name , email , phone , password , answer , question) VALUES ('$name' , '$email' , '$phone' , '$ph' , '$AH' ,'$question')");

$nameH = $db->real_escape_string($name);
$db->query("INSERT INTO notifications (user_id , title , message ) SELECT id , 'สมาชิกใหม่','$nameH สมัครสมาชิก' FROM users WHERE role = 'admin' ");
go('../login.php' , 'สมัครสมาชิกสำเร็จ');

?>