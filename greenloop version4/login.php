<?php
require 'init.php';
head("เข้าสู่ระบบ");

?>
<div class="container py-4">
    <form action="controller/login.php" class="card card-body mx-auto" method="post" style="max-width: 540px;">
        <label for="" class="form-label">อีเมล</label>
            <input type="email" name="email" class="form-control mb-2" required>
        <label for="" class="form-label">รหัสผ่าน</label>
            <input type="password" name="password" id="1" minlength="8" class="form-control mb-2" required>
        <button class="btn btn-success mt-2" type="submit">สมัครสมาชิก</button>
        <div class="d-flex justify-content-between mt-2">
            <a href="forgot.php">ลืมรหัสผ่าน</a>
            <a href="register.php">สมัครสมาชิก</a>
        </div>
    </form>
</div>