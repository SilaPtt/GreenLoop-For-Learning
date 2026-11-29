<?php 
require 'init.php';
require 'controller/shop.php';
    head('สินค้า');
?>
<div class="row g-3">
    <?php foreach($products as $p): ?>
        <div class="col-sm-6 col-lg-4 mb-4">
            <article class="card card-body">
                <?php if($p['image']): ?>
                    <img src="" alt="">
                <?php endif; ?>
                    <h2 class="h5"><?= e($p['name'])?></h2>
                    <p class="small text-muted"><?= e($p['description'])?></p>
                    <strong class="text-success mt-3"><?= number_format((float)$p['price_thb'], 2)?></strong>
                    <a href="checkout.php?product=<?= (int) $p['id']?>" class="btn btn-success w-100 mt-2 <?= $p['stock'] < 1 ? 'disabled' : ''?>">ซื้อสินค้า</a>
            </article>
        </div>
    <?php endforeach; ?>
    <?php if(!$products): ?>
        <div class="alert alert-secondary">ยังไม่มีสินค้าในตอนนี้</div>
    <?php endif; ?>
</div>
<h3 class="text-success">รายการคำสั่งซื้อ</h3>
    <?php if(!$userStatus): ?>
        <div class="alert alert-secondary">ยังไม่มีคำสั่งซื้อในตอนนี้</div>
    <?php else: ?>
<div class="card card-body mt-4">
    <table class="table table-stripped bg-white mt-4" id="points_table">
        <thead>
            <tr>
                <th class="text-start">เลขที่สินค้า</th>
                <th class="text-center">ราคา</th>
                <th>สินค้า</th>
                <th>สถานะ</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($userStatus as $i => $p): ?>
                <tr>
                    <td class="text-start"><?= e($p['order_number'])?></td>
                    <td class="text-center"><?= number_format(e($p['total']))?> บาท</td>
                    <td><?= e($p['product_name'])?></td>
                    <td class="text-<?= $p['status'] == 'pending' ? 'danger' : 'success'?>">
                        <?= $p['status'] == 'pending' ? 'กำลังตรวจสอบ' : 'อนุมัติแล้ว'?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</div>
<script>
    $(document).ready(function(){
        const table = $('#points_table').DataTable();
    });
</script>
<?php
    foot()
?>