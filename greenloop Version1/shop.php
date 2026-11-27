<?php 
    require 'init.php';
    require 'controller/shop.php';
    head('ร้านค้า',false);
?>
<div class="d-flex justiy-content-between align-items-center mb-4">
    <div>
        <h1 class="h2 text-success">สินค้า</h1>
        <p class="text-muted mb-0">เลือกสินค้า และนำ GreenPoints มาลดราคา</p>
    </div> 
</div>
<div class="row g-3">
    <?php foreach($products as $product): ?>
        <div class="col-sm-6 col-lg-4">
            <article class="card card-body">
                <?php if($product['image_path']): ?>
                    <img src="<?= e($product['image_path'])?>" alt="<?= e($product['name'])?>" clsss="w-100 rounded mb-3" style="height: 180px;object-fit:cover;">
                <?php endif; ?>
                <h2 class="h5"><?= e($product['name'])?></h2>
                <p class="small text-muted"><?= e($product['description'])?></p>
                <strong class="text-success mb-2">฿<?= number_format((float) $product['price_thb'], 2)?></strong>
                <a  class="btn btn-success w-100 mt-2 <?= $product['stock'] < 1 ? 'disabled' : ''?>" href="checkout.php?product=<?= (int) $product['id']?>">ซื้อสินค้า</a>
            </article>
        </div>
    <?php endforeach; ?>
    <?php if(!$products): ?>
        <div class="col-12">
            <div class="alert alert-secondary">ยังไม่มีสินค้าในตอนนี้</div>
        </div>
    <?php endif;?>
</div>
<?php foot(); ?>