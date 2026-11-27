<?php 
require 'init.php';
require 'controller/recycles.php';
    head('รีไซเคิล');
?>
<div class="hero mb-4">
    <div>
        <span class="fw-bold text-uppercase opacity-75">RECYCLE &amp; MAKE A DIFERENT</span>
        <p>🌍 คาร์บอนที่ลดได้ในปีนี้</p>
        <h2>สะสมแล้ว <?= number_format($u['points'])?></h2>
    </div>
</div>
<form action="" class="card card-body border-0" method="post" enctype="multipart/form-data">
    <div class="row g-3">
            <aside class="col-md-4 d-flex justify-content-center flex-column p-4">
                <div class="fs-1">♻️</div>
                <p class="text-success fw-bold">GIVE IT A NEW LIFE</p>
                <h3 class="text-success fw-bold">เริ่มต้นจากของฃิ้นเล็กๆ</h3>
                <div class="rounded-4 bg-white px-3 py--2 fw-semibold">✨ รับแต้มเมื่อรีไซเคิลสำเร็จ ✨</div>
            </aside>
            <div class="col-md-8 p-4 text-align-center">
                <h4 class="mt-1 fw-bold">แจ้งรายการรีไซเคิล</h4>
                <p>กรอกข้อมูลอุุปกรณ์ที่ต้องการรีไซเคิล</p>
                <label for="" class="form-label mt-2">หมวดอุปกรณ์</label>
                <select name="category_id" id="recycle-category" class="form-select">
                    <option value="">เลือกหมวด</option>
                    <?php foreach($cats as $c): ?>
                        <option value="<?= $c['id']?>" data-factor="<?= $c['co2_per_kg']?>">
                            <?= $c['name']?>(ลด <?= $c['co2_per_kg']?> kgCO2 ต่อ กก.)
                        </option>
                    <?php endforeach; ?>
                </select>
                <label for="" class="form-label mt-2">รายการ</label>
                <input type="text" class="form-control mb-2" name="item_name">
                <label for="" class="form-label">น้ำหนักโดยประมาณ</label>
                <input type="number" class="form-control mb-2" name="weight_kg" id="recycle-weight" min="1" step="1">
                <label for="" class="form-label">ประเภทการขนส่ง</label>
                <select name="delivery_type" id="" class=" form-select mb-2">
                    <option value="">เลือกประเภทชนส่ง</option>
                    <option value="pickup">นัดรับที่บ้าน</option>
                    <option value="self">ขนส่งเอง</option>
                </select>
                <label for="" class="form-label">ที่อยู่สำหรับจัดส่ง</label>
                <textarea name="address" id="" class="form-control mb-2" maxlength=""500></textarea>
                <div>
                    <p class="text-success small" id="recycle-estimate">เลือกหมวดและกรอกน้ำหนักเพื่อดูปริมาณคาร์บอนที่คาดว่าจะลดได้</p>
                    <label for="" class="form-label">รูปสินค้า ขนาดไม่เกิน 5MB</label>
                    <input type="file" name="image" class="form-control" accept="png.,fpeg.,jpg.,">
                    <button class="btn btn-success mt-4" type="submit">ส่งคำขอ</button>
                </div>
            </div>
    </div>
</form>
<script>
    $(function(){
        const $category = $('recycle-category');
        const $weight = $('recycle-weight');
        const $estimateDisplay = $('recycle-estimate');
        const updateEstimate = () => {
            const factor = parsefloat($category.find(:selected).data('factor')) || 0;
            const weight = parsefloat($weight.val()) || 0;
            if (!factor || weight <= 0){
                $estimateDisplay.text('เลือกหมวดและกรอกสินค้ามาใหม่');
                return;
            }
            const totalEstimate = factor * weight;
            $estimateDisplay.text(`คาดว่าจะได้รับ ${totalEstimate.toFixed(2)} kgCO2e`);
            return;
        };
        $category.on(change, updateEstimate);
        $weight.on(input, updateEstimate);
    });
</script>