<?php 
    require 'init.php';
    head('สมัครสมาฃิก');
?>
<div class="container py-4">
    <form action="controller/register.php" method="post" class="card card-body mx-auto" onsubmit="return checkPassword()">
        <label for="" class="form-label">ฃื่อ-นามสกุล</label>
            <input type="text" class="form-control mb-2" name="name">
        <label for="" class="form-label">อีเมล</label>
            <input type="email" class="form-control mb-2" name="email">
        <label for="" class="form-label">เบอร์โทรศัพท์</label>
            <input type="tel" class="form-control mb-2" name="phone" pattern="0[0-9]{9}" title="ตัวเลข 10 หลักขึ้นต้นด้วย 0">
        <label for="" class="form-label">รหัสผ่าน</label>
            <input type="password" class="form-control mb-2" name="password" minlength="8" id="1">
        <label for="" class="form-label">ยืนยันรหัสผ่าน</label>
            <input type="password" class="form-control mb-2" name="password2" minlength="8" id="2">
        <label for="" class="form-label">เลือกคำถามกันลืมรหัสผาน</label>
        <select name="question" id="" class="form-select mb-2">
            <option value="">เลือกคำถาม</option>
            <option value="สัตว์เลี้ยง">สัตว์เลี้ยวตัวแรกชื่ออะไร</option>
        </select>
        <label for="" class="form-label">คำตอบเมือลืมรหัสผ่าน</label>
        <input type="text" name = "answer" class="form-control mb-2">
        <button class="btn btn-success mt-4" type="submit">สมัครสมาชิก</button>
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