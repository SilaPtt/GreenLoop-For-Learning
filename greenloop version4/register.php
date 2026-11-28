<?php
require 'init.php';

head("สมัครสมาชิก");

?>
<div class="container py-4">
    <form action="controller/register.php" class="card card-body mx-auto" method="post" style="max-width: 540px;" onsubmit="return checkPasword()">
        <label for="" class="form-label">ฃื่อ - นามสกุล</label>
            <input type="text" name="name" class="form-control mb-2" required>
        <label for="" class="form-label">อีเมล</label>
            <input type="email" name="email" class="form-control mb-2" required>
        <label for="" class="form-label">เบอร์โทรศัพท์</label>
            <input type="tel" name="phone" class="form-control mb-2" pattern="0[0-9]{9}" title="ตัวเลช 10 หลัก ขึ้นต้นด้วย 0"required>
        <label for="" class="form-label">รหัสผ่าน</label>
            <input type="password" name="password" id="1" minlength="8" class="form-control mb-2" required>
        <label for="" class="form-label">ยืนยันรหัสผ่าน</label>
            <input type="password" name="password2" id="2" minlength="8" class="form-control mb-2" required>
        <label for="" class="form-label">เลือกคำถามกันลืมรหัสผ่าน</label>
            <select name="question" class="form-select mb-2"id="" required>
                <option value="">เลือกคำถาม</option>
                <option value="สัตว์เลี้ยง">สัตว์เลี้ยงตัวแรกชื่อว่าอะไร?</option>
            </select>
        <label for="" class="form-label">คำตอบกันลืมรหัสผ่าน</label>
            <input type="text" name="answer" class="form-control mb-2" required>
        <button class="btn btn-success mt-2" type="submit">สมัครสมาชิก</button>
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