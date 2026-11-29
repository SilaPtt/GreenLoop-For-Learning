<?php 
require '../init.php';
require '../controller/admin_content.php';
    head('จัดการข้อมูลเนื้อหา');
    if(!empty($_GET['edit'])){
        $id = (int) $_GET['edit'];
        $row = $db->query("SELECT * FROM contents WHERE id = $id")->fetch_assoc();
?>
<div class="contianer py-4">
    <form action="" method="post" class="card card-body mx-auto">
        <h4><?= $row['id'] ? 'แก้ไขเนื้อหา' : 'เพิ่มเนื้อหา'?></h4>
        <input type="hidden" name="id" value="<?= $row['id']?>">
        <label for="" class="form-label mt-2">หัวข้อ</label>
            <input type="text" name="title" class="form-control mb-2" value="<?= e($row['title'])?>" required>
        <label for="" class="form-label mt-2">เนื้อหา</label>
            <textarea name="body" id="" class="form-control mb-2" maxlength="500" rows="3" required><?= e($row['body'])?></textarea>
        <div class="row">
            <div class="col-6">
                <label for="" class="form-label">เริ่มแสดง</label>
                <input type="datetime-local" name="start_at" class="form-control mb-2" value="<?= e($local($row['start_at']))?>" required>
            </div>
            <div class="col-6">
                <label for="" class="form-label">สิ้นสุดการแสดง</label>
                <input type="datetime-local" name="end_at" class="form-control mb-2" value="<?= e($local($row['end_at']))?>" required>
            </div>
            <input type="hidden" name="Id" value="<?= $id?>">
        </div>
        <div class="mt-2">
            <button class="btn btn-success" name="editId">บันทึก</button>
            <a href="admin/content.php" class="btn btn-outline-danger">ล้างฟอร์ม</a>
        </div>
    </form>
<?php
}else{
?>
    <form action="" method="post" class="card card-body mx-auto">
        <h4><?= $edit['id'] ? 'แก้ไขเนื้อหา' : 'เพิ่มเนื้อหา'?></h4>
        <input type="hidden" name="id" value="<?= $edit['id']?>">
        <label for="" class="form-label mt-2">หัวข้อ</label>
            <input type="text" name="title" class="form-control mb-2" value="<?= e($edit['title'])?>" required>
        <label for="" class="form-label mt-2">เนื้อหา</label>
            <textarea name="body" id="" class="form-control mb-2" maxlength="500" rows="3" required><?= e($edit['body'])?></textarea>
        <div class="row">
            <div class="col-6">
                <label for="" class="form-label">เริ่มแสดง</label>
                <input type="datetime-local" name="start_at" class="form-control mb-2" value="<?= e($local($edit['start_at']))?>" required>
            </div>
            <div class="col-6">
                <label for="" class="form-label">สิ้นสุดการแสดง</label>
                <input type="datetime-local" name="end_at" class="form-control mb-2" value="<?= e($local($edit['end_at']))?>" required>
            </div>
            <input type="hidden" name="Id" value="<?= $id?>">
        </div>
        <div class="mt-2">
            <button class="btn btn-success" name="editId">บันทึก</button>
            <a href="admin/content.php" class="btn btn-outline-danger">ล้างฟอร์ม</a>
        </div>
    </form>
<?php
}
?>
</div>
<div class="card card-body">
    <table class="table table-stripped bg-white text-middle" id="content-table">
        <thead>
            <tr>
                <th>หัวข้อ</th>
                <th>เริ่มแสดง</th>
                <th>สิ้นสุดการแสดง</th>
                <th>สถานะ</th>
                <th>แก้ไขเนืิ้อหา</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($rows as $r): ?>
                <tr>
                    <td><?= e($r['title'])?></td>
                    <td><?= $r['start_at'] ? date('d/m/Y H:i', strtotime($r['start_at'])) : ''?></td>
                    <td><?= $r['end_at'] ? date('d/m/Y H:i', strtotime($r['end_at'])) : ''?></td>
                    <td><?= e($r['live'])?></td>
                    <td>
                        <form action="" method="post">
                            <input type="hidden"  name="id" value="<?= $r['id']?>">
                            <a href="admin/content.php?edit=<?= $r['id']?>" name="edit" type="button" class="btn btn-outline-success">แก้ไข</a>
                            <button class="btn btn-outline-danger" name="delete" onclick="return confirm('ยืนยันที่จะลบเนื้อหานี้?')">ลบ</button>
                        </form>    
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script>
    $(document).ready(function(){
        const table = $('#content_table').DataTable();
    });
</script>
<?php
    foot()
?>