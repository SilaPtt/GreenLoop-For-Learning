<?php 
require 'init.php';
require 'controller/profile.php';
    head('โปรไฟล์');
?>
<div class="container py-4">
    <div class="row g-3">
        <div class="col-lg-6">
            <form action="" class="card card-body mx-auto" method="post">
                <div class="text-center">
                    <span class="fs-1">🫂</span>
                </div>
            <label for="" class="form-label">ฃื่อ-นามสกุล</label>
                <input type="text" class="form-control mb-2" name="name" value="<?= e($u['name'])?>"> 
            <label for="" class="form-label">อีเมล</label>
                <input type="email" class="form-control mb-2" name="email" value="<?= e($u['email'])?>">
            <label for="" class="form-label">เบอร์โทรศัพท์</label>
                <input type="tel" class="form-control mb-2" name="phone" pattern="0[0-9]{9}" title="ตัวเลข 10 หลักขึ้นต้นด้วย 0" value="<?= e($u['phone'])?>">
            <button class="btn btn-success mt-4" name="save">บันทึก</button>
            </form>
        </div>
        <div class="col-lg-6">
            <form action="" class="card card-body mx-auto" method="post" onsubmit="return checkPassword()">      
                <label for="" class="form-label mt-4">รหัสผ่านผ่านปัจจุบีน</label>
                    <input type="password" class="form-control mb-2" name="current" minlength="8" id="">
                <label for="" class="form-label">รหัสผ่านที่ต้องการเปลี่ยน</label>
                    <input type="password" class="form-control mb-2" name="password1" minlength="8" id="1">
                <label for="" class="form-label">ยืนยันรหัสผ่านใหม่</label>
                    <input type="password" class="form-control mb-2" name="password2" minlength="8" id="2">
                <button class="btn btn-outline-success mt-4" name="change" type="submit">เปลี่ยนรหัสผ่าน</button>
            </form>
        </div>
    </div>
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