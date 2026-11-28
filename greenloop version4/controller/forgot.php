<?php
require_once __DIR__ . '/../init.php';

if(isset($_POST['change'])){
    $email = $_POST['email'];
    $question = $_POST['question'];
    $answer = $_POST['answer'];
    $password1 = $_POST['password1'];
    $password2 = $_POST['password2'];

    if($password1 !== $password2){
        go('forgot.php' , 'รหัสไม่ตรง' , 'danger');
    }
    
    $emailHash = $db->real_escape_string($email);
    $user = $db->query("SELECT question,answer,id FROM users WHERE email = '$emailHash'")->fetch_assoc();

    if(!$user || $question !== $user['question']  || !password_verify($answer , $user['answer'])){
        go('forgot.php' , 'คำถามหรือคำตอบไม่ถูกต้อง' , 'danger');
    }

    $ph = password_hash($password1 , PASSWORD_DEFAULT);
    $ah = password_hash($answer , PASSWORD_DEFAULT);

    $uId = (int) $user['id'];
    if(!$db->query("UPDATE users SET password = '$ph' , answer = '$ah' WHERE id = $uId ")){
        go('forgot.php' , 'เปลี่ยนรหัสผ่านไม่สำเร็จ' , 'danger');
    }
    go('login.php' , 'เปลี่ยนรหัสผ่านสำเร็จ');
}


?>