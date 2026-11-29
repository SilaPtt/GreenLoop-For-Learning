<?php 
require 'init.php';
require 'controller/profile.php';
    head('โปรไฟล์');
?>
<div class="contianer py-4">
    <div class="row g-3">
        <div class="col-12 col-xl-6">
            <form action="" method="post" class="card card-body mx-auto">
                <label for="" class="form-label mt-2">ชื่อ - นามสกุล</label>
                 <input type="text" name="name" class="form-control mb-2" value="<?= e($u['name'])?>" required>
                <label for="" class="form-label mt-2">อีเมล</label>
                 <input type="email" name="email" class="form-control mb-2" value="<?= e($u['email'])?>" required>
                <label for="" class="form-label mt-2">เบอร์โทรศัพท์</label>
                 <input type="tel" name="phone" class="form-control mb-2" pattern="0[0-9]{9}" title="ตัวเลข 10 หลักขึ้นต้นด้วย 0" value="<?= e($u['phone'])?>" required>
                <button class="btn btn-success mt-2" type="submit" name="save">บันทึก</button>
            </form>
        </div>
        <div class="col-12 col-xl-6">
            <form action="" method="post" class="card card-body mx-auto" onsubmit="return checkPassword()">
                <label for="" class="form-label mt-2">รหัสผ่านปัจจุบัน</label>
                 <input type="password" name="current" id="" class="form-control mb-2" minlength="8" required>
                <label for="" class="form-label mt-2">รหัสผ่านใหม่</label>
                 <input type="password" name="password" id="1" class="form-control mb-2" minlength="8" required>
                <label for="" class="form-label mt-2">ยืนยันรหัสผ่านใหม่</label>
                 <input type="password" name="password2" id="2" class="form-control mb-2" minlength="8" required>
                <button class="btn btn-outline-success mt-2" type="submit" name="change">เปลี่ยนรหัสผ่าน</button>
            </form>
        </div>
    </div>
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