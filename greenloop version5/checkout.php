<?php 
require 'init.php';
require 'controller/checkout.php';
    head('');
?>
<div class="container d-flex justify-content-center mb-5 mt-4">
    <section class="card card-body">
        <h1 class="h3"><?= e($product['name'])?></h1>
        <p> ราคาชิ้นละ ฿: <?= e((float) $product['price_thb'],2 )?> | คงเหลือ <?= ((int) $product['stock'])?> ชิ้น</p>
        <form action="" class="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="product_id" value="<?= (int) $product['id']?>">
            <label for="" class="form-label mt-2">จำนวน</label>
                <input type="number" class="form-control mb-2" name="quantity" id="quantity" min="1" max="<?= min(99,(int) $product['stock'])?>" value="1" required>
            <label for="" class="form-label">ใช้ GreenPoints คุณมี <?= number_format($userPoints)?> แต้ม</label>
                <input type="number" class="form-control mb-2" name="points_to_use" id="points_to_use" min="0" step="10" value="0" required>
            <p class="mt-3 mb-1">ยอดก่อนลดราคา ฿:<strong id="subtotal"><?= number_format((float) $product['price_thb'],2)?></strong></p>
            <p class="mt-1">ยอดหลังรถราคาแล้ว ฿:<strong id="payment-total"><?= number_format((float) $product['price_thb'],2)?></strong></p>
            <div class="border rounded mb-4 overflow-hidden mt-4" style="width: 100%;">
                <img src="assets\images\qr\Screenshot 2026-11-25 132924.png" alt="" class="img-fluid w-40 d-block">
            </div>
            <label for="" class="form-label">ที่อยู่จัดส่ง</label>
                <textarea name="shipping_address" id="" class="form-control mb-2" maxlength="500" rows="3" required></textarea>
            <label for="" class="form-label">แนบสลิปการโอน</label>
                <input type="file" class="form-control mb-2" name="payment_slip" accept=".jpg,.png,.jpeg" required>
            <div>
                <p class="small text-muted">รองรับ JPG PNG JPEG ขนาดไม่เกิน 5 MB</p>
                <button class="btn btn-success mt-3 <?= $product['stock'] < 1 ? 'disabled' : ''?>" type="submit" name="buy_now" id="submit-order">ส่งคำขอสั่งซื้อและสลิป</button>
                <a href="store.php" class="btn btn-outline-danger">ยกเลิก</a>
            </div>
        </form>
    </section>
</div>
<script>
    $(function(){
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
            $.each({'#subtotal' : sub, '#points_discount' : disc, '#payment-total': due} , (sel , val) => $(sel).text(fmt(val)));
            $('#payment-slip').prop({required: due > 0,disabled: due <= 0});
            $('#payment-instruction').toggle(due > 0);
            $('#submit-order').text(due > 0 ? 'ส่งคำสั่งซื้อ' : 'ยืนยันคำสั่งซื้อ');
        };
        $('#quantity, #points_to_use').on('input', render).trigger('input');
    })
</script>
<?php
    foot()
?>