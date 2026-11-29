<?php
require_once __DIR__ . '/../init.php';

$email = $_POST['email'];
$name = $_POST['name'];
$password = $_POST['password'];
$answer = $_POST['answer'];
$phone = $_POST['phone'];
$question = $_POST['question'];

$ph = password_hash($password , PASSWORD_DEFAULT);
$ah = password_hash($answer , PASSWORD_DEFAULT);

$db->query("INSERT INTO users (email , name , password , answer , phone , question) VALUES ('$email' , '$name' , '$ph' , '$ah' , '$phone' , '$question')");

$nameHash = $db->real_escape_string($name); 
$db->query("INSERT INTO notifications (user_id , message , title ) SELECT id , '$nameHash สมัครสมาชิก' , 'สมาชิกใหม่' FROM users WHERE role = 'admin'");
go('../login.php' , 'สมัครสมาชิกสำเร็จ');   

?>