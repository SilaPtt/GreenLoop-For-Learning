<?php 
require 'init.php';
    head('เข้าสู่ระบบ');
?>
<div class="container py-4">
    <form action="controller/login.php" class="card card-body mx-auto" method="post" style="max-width: 540px;">
        <label for="" class="form-label">อีเมล</label>
            <input type="email" class="form-control mb-2" name="email" required>
        <label for="" class="form-label">รหัสผ่าน</label>
            <input type="password" class="form-control mb-2" name="password" minlength="8" id="1" required>
        <button class="btn btn-success mt-4" type="submit">เข้าสู่ระบบ</button>
        <div class="mt-2 d-flex justify-content-between">
            <a href="forgot.php">ลืมรหัสผ่าน</a>
            <a href="register.php">สมัครสมาชิก</a>
        </div>
    </form>
</div>