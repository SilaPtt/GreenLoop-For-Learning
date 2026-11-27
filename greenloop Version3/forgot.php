<?php
require 'init.php';
require 'controller/forgot.php';
head('check');

?>

<div class="container py-4">
    <form action="" method="post"class="card card-body mx-auto" onsubmit="return checkPassword()" style="max-widtth: 540px;">
        <label for="" class="form-label mt-2">อีเมล</label>
            <input type="email" class="form-control mb-2" name="email" required>
        <label for="" class="form-label mt-2">เลือกคำถามกันลืมรหัสผ่าน</label>
            <select name="question"  class="form-select mb-2" id="">
                <option value="">เลือกคำถาม</option>
                <option value="สัตว์เลี้ยง">สัตว์เลี้ยงตัวแรก</option>
            </select>
        <label for="" class="form-label mt-2">คำตอบกันลืมรหัสผ่าน</label>
            <input type="text" class="form-control mb-2" name="answer" required>
        <label for="" class="form-label mt-2">รหัสผ่าน</label>
            <input type="password" class="form-control mb-2" name="password" minlength="8" id="1" required>
        <label for="" class="form-label mt-2">ยืนยันรหัสผ่าน</label>
            <input type="password" class="form-control mb-2" name="password2" minlength="8" id="2" required>
        <button class="btn btn-success mt-4" type="submit" name="change">สมัครสมาชิก</button>
    </form>
</div>
<script>
    function checkPassword() {
        if ($('#1').val() !== $('#2').val()) {
            alert('รหัสผ่านไม่ตรงกันรบกวรกรอกใหม่');
            return false;
        }
            return true;
    }
</script>