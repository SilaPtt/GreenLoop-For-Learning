<?php
require 'init.php';
require 'controller/checkout.php';
head('check');

?>

<section class="card card-body">
    <h1 class="h3"><?= e($product['name'])?></h1>
    <p>ราคาชิ้นละ ฿: <?= number_format((float) $product['price_thb'], 2)?> | คงเหลือ <?= ((int) $product['stock'])?> ฃิ้น</p>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="product_id" value="<?= (int) $product['id']?>">
        <label for="" class="form-label mt-2"> จำนวน</label>
            <input type="number" class="form-control mb-2" id="quantity" name="quantity" min="1" max="<?= min(99, (int) $product['stock'])?>" value="1" required>
        <label for="" class="form-label">ใช้ GreenPoints คุณมี <?= number_format($pointsUser)?> แต้ม</label>
            <input type="number" class="form-control mb-2" id="points_to_use" name="points_to_used" min="0" max="<?= $maxRedeemPoints?>" step="10" value="0">
        <small class="text-muted">ใช้ 10 แต้ม ลด ฿1</small>
        <p class="mt-3 mb-1">ยอดก่อนลด: ฿<span id="subtotal"><?= number_format((float) $product['price_thb'],2)?></span></p>
        <p class="mt-2">ส่วนลดจากแต้ม: ฿<span id="payment-total"><?= number_format((float) $product['price_thb'],2)?></span></p>
        <div id="payment-instruction" class="border rounded p-3 mb-3 text-center">
            <img src="" alt="">
        </div>
        <label for="" class="form-label">ที่อยู่จัดส่ง</label>
            <textarea name="shipping_address" class="form-control mb-2" id="" rows="3" minlength="5" maxlength="500" required></textarea>
        <label for="" class="form-label">แนบสลิปการโอน</label>
            <input type="file" name="payment_slip" accept=".jgp,.png,.jpeg" class="form-control mb-2">
        <div>
            <p class="text-muted">รองรับ JPG PNG JPEG ขนาดไม่เกิน 5 MB</p>
            <button class="btn btn-success mt-3 <?= $product['stock'] < 1 ? 'disabled' : ''?>" type="submit" id="submit-order" name="buy_now">ส่งคำสั่งซื้อและสลิป</button>
            <a href="shop.php" class="btn btn-outline-secondary">ยกเลิก</a>
        </div>
    </form>
</section>
<script>
    $(function() {
        const price = <?= (float) $product['price_thb']?>;
        const maxQty = <?= min(99,(float) $product['stock'])?>;
        const maxPts = <?= (int) $pointsUser ?>;
        const fmt = n => n.toLocaleString('th-TH' , {minimumFractionDigits:2,maximumFractionDigits: 2});

        const render = () => {
            const qty = Math.min(maxQty, Math.max(1, +$('#quantity').val() || 1))
            const sub = qty * price;
            const cap = Math.min(maxPts, Math.floor(sub) * 10);
            const pts = Math.min(cap,Math.max(0, +$('#points_to_use').val() || 0)); 
            const disc = Math.floor(pts/10);
            const due = Math.max(0, sub - disc);

            $('#points_to_use').attr('max',cap);
            $.each({'#subtotal' : sub, '#points_discount' : disc, '#payment-total' : due}, (sel, val) => $(sel).text(fmt(val)));
            $('#payment-slip').prop({required: due > 0,disabled: due <= 0});
            $('#payment-instruction').toggle(due > 0);
            $('sumbit-order').text(due > 0 ? 'ส่งคำสั่งซื้อ' : 'ยืนยันคำสั่งซื้อ');
        };
        $('#quantity, #points_to_use').on('input', render).trigger('input');
    })
</script>