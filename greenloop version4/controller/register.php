<?php
require_once __DIR__ . '/../init.php';

$email = $_POST['email'];
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $answer = $_POST['answer'];
    $question = $_POST['question'];

    $ph = password_hash($password , PASSWORD_DEFAULT);
    $ah = password_hash($answer , PASSWORD_DEFAULT);
 
    $db->query("INSERT INTO users (email , name , phone , password , answer , question )
    VALUES ('$email' , '$name' , '$phone' , '$ph' , '$ah' , '$question')");

    $nameHash = $db->real_escape_string($name);
    $db->query("INSERT INTO notifications (user_id , title , message ) SELECT id , 'สมาชิกใหม่' , '$name สมัครสมาชิก' FROM users WHERE role = 'admin'");

    go('../login.php' ,'สมัครสมาชิกแล้ว');


?>