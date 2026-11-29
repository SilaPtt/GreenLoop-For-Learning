<?php 
require 'init.php';

    head('สมัครสมาชิก');
?>
<div class="container py-4">
    <form action="controller/register.php" class="card card-body mx-auto" method="post" onsubmit="return checkPassword()" style="max-width: 540px;">
        <label for="" class="form-label mt-2">ชื่อ - นามสกุล</label>
         <input type="text" name="name" class="form-control mb-2" required>
        <label for="" class="form-label mt-2">อีเมล</label>
         <input type="email" name="email" class="form-control mb-2" required>
        <label for="" class="form-label mt-2">เบอร์โทรศัพท์</label>
         <input type="tel" name="phone" class="form-control mb-2" pattern="0[0-9]{9}" title="ตัวเลข 10 หลักขึ้นต้นด้วย 0" required>
        <label for="" class="form-label mt-2">รหัสผ่าน</label>
         <input type="password" name="password" id="1" class="form-control mb-2" minlength="8" required>
        <label for="" class="form-label mt-2">ยืนยันรหัสผ่าน</label>
         <input type="password" name="password2" id="2" class="form-control mb-2" minlength="8" required>
        <label for="" class="form-label mt-2">คำถามกันลืมรหัสผ่าน</label>
         <select name="question" id="" class="form-select mb-2">
            <option value="">เลือกคำถาม</option>
            <option value="สัตว์เลี้ยง">สัตว์เลี้ยงตัวแรกชื่อว่าอะไร</option>
         </select>
        <label for="" class="form-label mt-2">คำตอบกันลืมรหัสผาน</label>
         <input type="text" name="answer" class="form-control mb-2" required>
        <button class="btn btn-success mt-2" type="submit">สมัครสมาชิก</button>
    </form>
</div>
<script>
    function checkPassword() {
        if($('#1').val() !== $('#2').val()) {
            alert('รหัสผ่านไม่ตรงกันโปรดกรอกใหม่');
            return false;
        }
            return true;
    }
</script>
<?php
    foot()
?>