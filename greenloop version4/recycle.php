<?php
require 'init.php';
require 'controller/recycle.php';
head("รีไซเคิล");

?>
<div class="hero mb-3 d-flex justify-content-between">
    <div>
        <span class="text-bold text-uppercase opacity-75">RECYCLE &amp; MAKE A DIFFERENT</span>
        <p>🌍 คาร์บอนที่ลดได้</p>
        <h2> สะสมแล้ว <?= number_format($u['points'])?></h2>
    </div>
</div>
<form action="" class="card border-0 rounded-4 shadow-0" method="post" enctype="multipart/form-data">
    <div class="row g-3">
        <aside class="col-md-4 d-flex justify-content-center p-4 flex-column">
            <div class="fs-1">♻️</div>
            <p class="fw-uppercase fw-bold text-success">GIVE IT A NEW LIFE</p>
            <h3 class="text-uppercase fw-bold">เริ่มต้นจากสิ่งเล็กๆ</h3>
            <div class="d-block py-2 px-2 bg-white">✨ รับแต้มเมื่อรีไซเคิลสำเร็จ ✨</div>
        </aside>
        <div class="col-md-8 text-align-center">
            <h4 class="mt-2 fw-bold">แจ้งรายการรีไซเคิล</h4>
            <p class="text-muted">กรอกข้อมูลอุปกรณ์ที่ต้องการรีไซเคิล</p>
            <label for="" class="form-label mt-4">เลือกหมวด</label>
                <select name="category_id" id="recycle-category" class="form-select mb-2" required>
                    <option value="">เลือกหมวด</option>
                    <?php foreach($cats as $c):?>
                        <option value="<?= $c['id']?>" data-factor="<?= $c['co2_per_kg']?>">
                            <?= $c['name']?> (ลด <?= $c['co2_per_kg']?> kgCO2e ต่อ กก.)
                        </option>
                    <?php endforeach; ?>
                </select>
            <label for="" class="form-label">รายการ</label>
                <input type="text" name="item_name" class="form-control mb-2" required>
            <label for="" class="form-label">น้ำหนักที่รีไซเคิล</label>
                <input type="number" name="weight_kg" id="recycle-weight"class="form-control mb-2" required>
            <label for="" class="form-label">ประเภทการขนส่ง</label>
                <select name="delivery_type" id="" class="form-control mb-2" required>
                    <option value="">เลือกหมวด</option>
                    <option value="pickup">นักรับที่บ้าน</option>
                    <option value="self">นำส่งเอง</option>
                </select>
            <label for="" class="form-label">ที่อยู่สำหรับจัดส่ง</label>
                <textarea name="address" id="" class="form-control mb-2" rows="3" maxlength="500" required></textarea>
            <div>
                <p class="text-muted" id="recycle-estimate">เลือกหมวดและกรอกน้ำหนักเพื่อดูปริมาณคาร์บอนที่ลดได้</p>
                <label for="" class="form-label">รูปสินค้า ขนาดไม่เกิน 5MB</label>
                <input type="file" name="image" accept=".png,.jpg,.jpeg" class="form-control mb-2">
                <button class="btn btn-success mt-2">ส่งคำขอ</button>
            </div>
        </div>
    </div>
</form>
<script>
    $(function() {
        const $category = $('#recycle-category');
        const $weight = $('#recycle-weight');
        const $estimateDisplay = $('#recycle-estimate');
        const updateEstimate = () => {
            const factor = parseFloat($category.find(':selected').data('factor')) || 0;
            const weight = parseFloat($weight.val()) || 0;
            if (!factor || weight <= 0) {
                $estimateDisplay.text('เลือกหมวดหมู่และกรอกสินค้าใหม่');
                return;
            }
            const totalEstimate = factor * weight;
            $estimateDisplay.text(`คาดว่าจะลดได้ ${totalEstimate.toFixed(2)} kgCO2e`);
        };
        $category.on('change',updateEstimate);
        $weight.on('input',updateEstimate);
    });
</script>