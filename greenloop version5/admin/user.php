<?php 
require '../init.php';
require '../controller/admin_users.php';
    head('จัดการข้อมูลผู้ใช้')
?>
<div class="card card-body">
    <table class="table table-stripped bg-white text-middle" id="user_table">
        <thead>
            <tr>
                <th>ชื่อ</th>
                <th>เบอร์</th>
                <th>แต้ม</th>
                <th>สถานะ</th>
                <th>จัดการสถานะผู้ใช้</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($row as $r): ?>
                <tr>
                    <td><?= e($r['name'])?></td>
                    <td><?= e($r['phone'])?></td>
                    <td><?= e($r['points'])?></td>
                    <td><?= $r['status'] === 'active' ? 'ใช้งานได้' : 'ระงับสิทธ์'?></td>
                    <td>
                        <form action="" method="post">
                            <input type="hidden" name="id" value="<?= $r['id']?>">
                            <button value="1" name="T" class="btn btn-outline-<?= $r['status'] == 'active' ? 'danger' : 'success'?>" onclick="return confirm('ยืนยันการเปลี่ยนสถานะผู้ใช้หรือไม่?')">
                                <?= $r['status'] == 'active' ? 'ระงับสิทธ์ผู้ใช้' : 'ยกเลิกการระงับสิทธ์ผู้ใช้'?>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script>
    $(document).ready(function(){
        const table = $('#user_table').DataTable();
    });
</script>
<?php
    foot()
?>