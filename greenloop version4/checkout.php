<?php
require 'init.php';
require 'controller/checkout.php';
head("content",false);

?>
<div class="container d-flex justify-content-center mt-5 mb-4">
    <section class="card card-body">
        <h1 class="h3"><?= e($product['name'])?></h1>
        <p>ราคาฃิ้นล่ะ ฿: <?= number_format((float) $product['price_thb'], 2)?> คงเหลือ <?= ((int) $product['stock'])?> ชิ้น</p>
        <form action="" method="post" enctype="multipart/form-data">
            <input type="hidden" value="<?= (int) $product['id']?>" name="product_id">
            <label for="" class="form-label mt-4">จำนวน</label>
                <input type="number" name="quantity" id="quantity" class="form-control mn-2" min="1" max="<?= min(99,(int) $product['stock'])?>" value="1" required>
            <label for="" class="form-label">ใช้ GreenPoints คุณมี <?= number_format($userPoints)?> แต้ม</label>
                <input type="number" class="form-control mb-2" id="points_to_use" name="points_to_use" min="0" step="10" value="0" required>
            <small class="text-muted mb-2">ใช้ 10 แต้ม ลด ฿1</small>
            <p class="mt-3 mb-1">ยอดก่อนลด ฿: <strong id="subtotal"><?= number_format((float) $product['price_thb'],2)?></strong></p>
            <p class="mt-1 mb-2">ยอดหลังส่วนลดจากแต้ม ฿: <strong id="payment_total"><?= number_format((float) $product['price_thb'],2)?></p>
            <div id="payment-instruction" class="border rounded mt-3 overflow-hidden">
                <img src="" alt="" class="img-fluide w-100 d-block">
            </div>
            <label for="" class="form-label mt-2">ที่อยู่จัดส่ง</label>
                <textarea name="shipping_address" id="" class="form-control mb-2" maxlength="500" rows="3" required></textarea>
            <label for="" class="form-label">แนบสลิปการโอน</label>
                <input type="file" name="payment_slip" accept=".jpg,.png,.jpeg" class="form-control mb-2">
            <div>
                <p class="text-muted">รอบรับ JPG PNG JPEG ขนาดไม่เกิน 5 MB</p>
                <button class="btn btn-success mt-2" <?= $product['stock'] < 1 ? 'disabled' : ''?> type="submit" name="buy_now">ส่งคำสั่งซื้อและสลิป</button>
                <a href="store.php" class="btn btn-outline-secondary">ยกเลิก</a>
            </div>
        </form>
    </section>
</div>
<script>
    $(function() {
        const price = <?= (int) $product['price_thb']?>;
        const maxQty = <?= min(99,(float) $product['stock'])?>;
        const maxPts = <?= (int) $userPoints?>;
        const fmt = n => n.toLocaleString('th-TH' , {minimumFractionDigits: 2, maximumFractionDigits: 2});

        const render = () => {
            const qty = Math.min(maxQty, Math.max(1, +$('#quantity').val() || 1));
            const sub = qty * price;
            const cap = Math.min(maxPts, Math.floor(sub) * 10);
            const pts = Math.min(cap, Math.max(0, +$('#points_to_use').val() || 0));
            const disc = Math.floor(pts/10);
            const due = Math.max(0, sub - disc);

            $('#points_to_use').attr('max', cap);
            $.each({'#subtotal' : sub, '#points_discount' : disc, '#payment_total': due} , (sel , val) => $(sel).text(fmt(val)));
            $('#payment-slip').prop({required: due > 0,disabled: due <= 0});
            $('#payment-instruction').toggle(due > 0);
            $('$submit-order').text(due > 0 ? 'ส่งคำสั่งซื้อ' : 'ยืนยันคำสั่งซื้อ');
        };
        $('#quantity, #points_to_use').on('input', render).trigger('input');
    })
</script>