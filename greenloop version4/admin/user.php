<?php
require '../init.php';
require '../controller/admin_user.php';
head("จัดการข้อมูลผู้ใช้");

?>
<div class="card card-body">
    <table class="table table-stripped bg-white" id="user_table">
        <thead>
            <tr>
                <th>ฃื่อ</th>
                <th>เบอร์</th>
                <th>แต้ม</th>
                <th>สถานะ</th>
                <th class="text-middle">จัดการข้อมูลผู้ใช้</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($rowUser as $r): ?>
                <tr>
                    <td><?= e($r['name'])?></td>
                    <td><?= e($r['phone'])?></td>
                    <td><?= e($r['points'])?></td>
                    <td><?= $r['status'] == 'active' ? 'ใช้งานได้' : 'ระงับสิทธ์'?></td>
                    <td class="text-middle">
                        <form action="" method="post">
                            <input type="hidden" value="<?= $r['id']?>" name="id">
                            <button name="T" value="1" onclick="return confirm('ยืนยันการเปลี่ยนสิทธ์ผู้ใช้คนนี้?')"class="btn btn-outline-<?= $r['status'] == 'active' ? 'danger' : 'success'?>">
                                <?= $r['status'] == 'active' ? 'ระงับสิทธ์' : 'ยกเลิกระงับสิทธิ์' ?>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script>
    $(document).ready(function() {
        const table = $('#user_table').DataTable();
    });
</script>