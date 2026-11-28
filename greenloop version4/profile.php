<?php
require 'init.php';
require 'controller/profile.php';
head("โปรไฟล์");

?>
<div class="row g-3">
    <div class="col-6">
        <form action="" method="post" class="card card-body mx-auto">
        <label for="" class="form-label">ฃื่อ - นามสกุล</label>
            <input type="text" name="name" class="form-control mb-2" value="<?= e($u['name'])?>"required>
        <label for="" class="form-label">อีเมล</label>
            <input type="email" name="email" class="form-control mb-2" value="<?= e($u['email'])?>"required>
        <label for="" class="form-label">เบอร์โทรศัพท์</label>
            <input type="tel" name="phone" class="form-control mb-2" pattern="0[0-9]{9}" title="ตัวเลช 10 หลัก ขึ้นต้นด้วย 0" value="<?= e($u['phone'])?>"required>
        <button class="btn btn-success mt-4" name="save" type="submit">บันทึก</button>
        </form>
    </div>
    <div class="col-6">
        <form action="" method="post" class="card card-body mx-auto" onsubmit="return checkPasword()">
        <label for="" class="form-label">รหัสผ่านปัจจุบัน</label>
            <input type="password" name="current" minlength="8" class="form-control mb-2" required>
        <label for="" class="form-label">รหัสผ่านใหม่</label>
            <input type="password" name="password1" id="1" minlength="8" class="form-control mb-2" required>
        <label for="" class="form-label">ยืนยันรหัสผ่านใหม่</label>
            <input type="password" name="password2" id="2" minlength="8" class="form-control mb-2" required>
        <button class="btn btn-outline-success mt-4" name="change" type="change">เปลี่ยนรหัสผ่าน</button>
        </form>
    </div>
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