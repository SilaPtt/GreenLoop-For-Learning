<?php
require 'init.php';
require 'controller/forgot.php';
head("ลืมรหัสผ่าน");

?>
<div class="container py-4">
    <form action="" method="post" class="card card-body mx-auto" style="max-width: 540px;" onsubmit="return checkPasword()">
        <label for="" class="form-label">อีเมล</label>
            <input type="email" name="email" class="form-control mb-2" required>
        <label for="" class="form-label">เลือกคำถามกันลืมรหัสผ่าน</label>
            <select name="question" class="form-select mb-2" id="" required>
                <option value="">เลือกคำถาม</option>
                <option value="สัตว์เลี้ยง">สัตว์เลี้ยงตัวแรกชื่อว่าอะไร?</option>
            </select>
            <label for="" class="form-label">คำตอบกันลืมรหัสผ่าน</label>
                <input type="text" name="answer" class="form-control mb-2" required>
        <label for="" class="form-label">รหัสผ่านใหม่</label>
            <input type="password" name="password1" id="1" minlength="8" class="form-control mb-2" required>
        <label for="" class="form-label">ยืนยันรหัสผ่านใหม่</label>
            <input type="password" name="password2" id="2" minlength="8" class="form-control mb-2" required>
        <button class="btn btn-success mb-2" name="change" type="submit">เปลี่ยนรหัสผ่าน</button>            
    </form>
</div>
<script>
    function checkPassword() {
        if ($('#1').val() !== $('#2').val()) {
            alert('รหัสผ่านไม่ตรงกันโปรดกรอกใหม่');
            return false;
        }
            return true;
    }
</script>