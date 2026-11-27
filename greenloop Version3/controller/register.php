<?php

require_once __DIR__ . '/../init.php';


$email = $_POST['email'];
$name = $_POST['name'];
$password = $_POST['password'];
$answer = $_POST['answer'];
$question = $_POST['question'];
$phone = $_POST['phone'];

$ph = password_hash($password , PASSWORD_DEFAULT);
$ah = password_hash($answer , PASSWORD_DEFAULT);

$db->query("INSERT INTO users (email , name , password , answer , question  ,phone) 
VALUES ('$email' , '$name' , '$ph' , '$ah' , '$question'  , '$phone')");

$nameHash = $db->real_escape_string($name);
$db->query("INSERT INTO notifications (user_id , message , title) SELECT id , '$nameHash สมัครสมาชิก','สมาชิกใหม่' FROM users WHERE role = 'admin'");
go('../login.php' , 'สมัครสมาชิกสำเร็จ');


?>