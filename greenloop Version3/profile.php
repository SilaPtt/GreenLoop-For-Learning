<?php
require 'init.php';
require 'controller/profile.php';
head('check');

?>
<div class="container py-4">
    <div class="row g-3">
        <div class="col-6">
            <form action="" method="post" class="card card-body mx-auto">
                <label for="" class="form-label mt-2">ชื่อ - นามสกุล</label>
                    <input type="text" class="form-control mb-2" name="name" value="<?= e($u['name'])?>" required> 
                <label for="" class="form-label mt-2">อีเมล</label>
                    <input type="email" class="form-control mb-2" name="email" value="<?= e($u['email'])?>" required>
                <label for="" class="form-label mt-2">เบอร์โทรศัพท์</label>
                    <input type="tel" class="form-control mb-2" name="phone" pattern="0[0-9]{9}" title="ตัวเลข 10 หลักขึ้นต้นด้วย 0" value="<?= e($u['phone'])?>" required>
                <button class="btn btn-success mt-4" type="submit" name="save">บันทึก</button>
            </form>
        </div>
        <div class="col-6">
            <form action="" class="card card-body mx-auto" method="post">
            <label for="" class="form-label mt-2">รหัสผ่านปัจจุบัน</label>
                <input type="password" class="form-control mb-2" name="current" minlength="8" id="" required>
            <label for="" class="form-label mt-2">รหัสผ่านใหม่</label>
                <input type="password" class="form-control mb-2" name="password1" minlength="8" id="1" required>
            <label for="" class="form-label mt-2">ยืนยันรหัสผ่านใหม่</label>
                <input type="password" class="form-control mb-2" name="password2" minlength="8" id="2" required>
                <button class="btn btn-outline-success mt-4" type="submit" name="change">เปลี่ยนรหัสผาน</button>
            </form>
        </div>
    </div>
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