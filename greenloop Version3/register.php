<?php
require 'init.php';

head('check');

?>

<div class="contianer py-4">
    <form action="controller/register.php" method="post" class="card card-body mx-auto" onsubmit="return checkPassword()" style="max-width: 540px;">
        <label for="" class="form-label mt-2">ชื่อ - นามสกุล</label>
            <input type="text" class="form-control mb-2" name="name" required> 
        <label for="" class="form-label mt-2">อีเมล</label>
            <input type="email" class="form-control mb-2" name="email" required>
        <label for="" class="form-label mt-2">เบอร์โทรศัพท์</label>
            <input type="tel" class="form-control mb-2" name="phone" pattern="0[0-9]{9}" title="ตัวเลข 10 หลักขึ้นต้นด้วย 0"required>
        <label for="" class="form-label mt-2">รหัสผ่าน</label>
            <input type="password" class="form-control mb-2" name="password" minlength="8" id="1" required>
        <label for="" class="form-label mt-2">ยืนยันรหัสผ่าน</label>
            <input type="password" class="form-control mb-2" name="password2" minlength="8" id="2" required>
        <label for="" class="form-label mt-2">เลือกคำถามกันลืมรหัสผ่าน</label>
            <select name="question"  class="form-select mb-2" id="">
                <option value="">เลือกคำถาม</option>
                <option value="สัตว์เลี้ยง">สัตว์เลี้ยงตัวแรก</option>
            </select>
        <label for="" class="form-label mt-2">คำตอบกันลืมรหัสผ่าน</label>
            <input type="text" class="form-control mb-2" name="answer" required>
        <button class="btn btn-success mt-4" type="submit">สมัครสมาชิก</button>
    </form>
</div>
<script>
    function checkPassword() {
        if ($('#1').val() !== $('#2').val()) {
            alert('รหัสผ่านไม่ตรงกันรบกวณกรอกใหม่');
            return false;
        }
            return true;
    }
</script>