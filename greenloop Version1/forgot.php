<?php
require 'init.php';
require 'controller/forgot.php'; 
    head('ลืมรหัสผ่าน');
?>
<div class="container py-4">
    <form action="" class="card card-body mx-auto" method="post" onsubmit="return checkPassword()" style="max-width: 540px;">
        <label for="" class="form-label">อีเมล</label>
            <input type="email" class="form-control mb-2" name="email">
        <label for="" class="form-label">เลือกคำถามกันลืมรหัสผาน</label>
        <select name="question" id="" class="form-select mb-2">
            <option value="">เลือกคำถาม</option>
            <option value="สัตว์เลี้ยง">สัตว์เลี้ยวตัวแรกชื่ออะไร</option>
        </select>
        <label for="" class="form-label">คำตอบเมือลืมรหัสผ่าน</label>
        <input type="text" name="answer" class="form-control mb-2">
        <label for="" class="form-label">รหัสผ่าน</label>
            <input type="password" class="form-control mb-2" name="password" minlength="8" id="1">
        <label for="" class="form-label">ยืนยันรหัสผ่าน</label>
            <input type="password" class="form-control mb-2" name="password2" minlength="8" id="2">
        <button class="btn btn-success mt-4" type="submit" name="change">เปลี่ยนรหัสผาน</button>
    </form>
</div>
<script>
    function checkPassword() {
        if ($('#1').val() !== $('#2').val()) {
            alert('รหัสผ่านไม่ตรงกัน โปรดกรอกใหม่');
            return false
        }
        return true;
    }
</script>