<?php
require 'init.php';
require 'controller/shop.php';
head('check');
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="text-success">สืนค้า</h1>
        <p class="text-muted mb-0">เลือกสินค้า และนำ GreenPoints มาลดราคา</p>
    </div>
</div>
<div class="row g-3">
    <?php foreach($product as $p):?>
        <div class="col-sm-6 col-lg-4">
            <article class="card card-body">
                <?php   if($p['image_path']):?>
                    <img src="" alt="">
                <?php endif; ?>
                    <h2 class="h5"><?= e($p['name'])?></h2>
                    <p class="small text-muted"><?= e($p['description'])?></p>
                    <strong class="text-success mt-3"><?= number_format((float) $p['price_thb'], 2)?></strong>
                    <a href="checkout.php?product=<?= (int) $p['id']?>" class="btn btn-success w-100 mt-2 <?= $p['stock'] < 1 ? 'disabled' : ''?>">ซื้อสินค้า</a>
            </article>
        </div>
    <?php endforeach; ?>
    <?php if(!$product): ?>
        <div class="col-12">    
            <div class="alert alert-secondary">ยังไม่มีสินค้าในตอนนี้</div>
        </div>
    <?php endif; ?>
</div>