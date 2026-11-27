<?php 
require 'init.php';
if(!me()) go('login.php');
require 'controller/home.php';
    head('หน้าแรก', false);
    $u = me();
    $steps = [
        ['📦', '1. เลือกรายการ' ,'ดุขยะอิเล็กทรอนิกส์ที่ต้องการรีไซเคิล', 'recylcle.php#form-recycle'], 
        ['🔍', '2. รอตรวจรับ' ,'ทีมงานตรวจสอบข้อมูลและยืนยันการรีไซเคิล', 'recycle.php'], 
        ['🏆', '3. แต้มลดราคา' ,'รีไซเคิลเพื่อรับแต้มและนำไปลดราคาสินค้า', 'points.php'], 
    ];
    $slide = [
        ['asssets\images\4-5-1024x576.jpg'],
        ['asssets\images\Cover-1.jpg'],
        ['asssets\images\istockphoto-1414916304-612x612.jpg'],
        ['asssets\images\1-Harnessing-Innovation_-The-Role-of-Green-Technology-in-Sustainable-Development.webp'],
    ];
?>
<div class="carousel slide carousel-fade mt-5 shadow" id="homeCarousel" style="border-radius: 1.5rem; overflow-hidden" data-bs-ride="carousel" data-bs-interval="2000" data-bs-pause="false">
    <div class="carousel-indicators">
        <?php foreach($slide as $i => $s): ?>
            <button type="button" data-bs-target="#homeCarousel" data-bs-slide-to="<?= $i?>" class="<?= $i === 0 ? 'active' : ''?>"></button>
        <?php endforeach; ?>
    </div>
    <div class="carousel-inner" style="border-radius:1.5rem; overflow:hidden;">
        <?php foreach($slide as $i => $s): ?>
            <div class="carousel-item <?= $i === 0 ? 'active' : ''?>" styel="background: 1f5c35;">
                <img src="<?= $s[0]?>" alt="" class="d-block w-100" style="height: 420px; object-fit:cover;">
                <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,.6);"></div>
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center align-items-center text-center text-white px-4">
                    <?php if($u): ?>
                    <h1 class="fw-bold display-3 display-md-1">GREENLOOP</h1>
                        <h2 class="fw-bold">สวัสดี <?= $u['name']?></h2>
                        <p class="fs-5">สะสมแล้ว <?= number_format($u['points'])?> แต้ม</p>
                        <div>
                            <a href="" class="btn btn-light"></a>
                            <a href="" class="btn btn-light"></a>
                            <a href="" class="btn btn-light"></a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#homeCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#homeCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>
<section class="home-impact-section mt-4">
    <div class="home-section-heading mt-2 mb-4">
        <span class="section-eyebrow  mb-2">SMALL ACTION, BIG IMPACT</span>
        <h2 class="mt-2 fw-bold">ผลกระทบที่สร้างรวมกัน 🌍</h2>
        <p>ทุกชิ้นที่ส่งเข้าระบบคือ อีกก้าวหนึ่งของการจัดการ E-waste อย่างยั่งยืน</p>
    </div>
    <div class="row g-3 home-impact-grid">
        <div class="col-6 col-xl-3">
            <div class="card impact-card h-100 p-4 bg-white">
                <span class="impact-logo fs-3">🫂</span>
                <span class="impact-label">คนที่ร่วมดูแลโลก</span>
                <strong class="d-block text-success fs-1"><?= number_format($MC)?></strong>
                <small>สมาชิก GreenLoop</small>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card impact-card h-100 p-4 bg-white">
                <span class="impact-logo fs-3">♻️</span>
                <span class="impact-label">ส่งต่ออย่างถูกวิธี</span>
                <strong class="d-block text-success fs-1"><?= number_format((float)$sumRecycles['n'])?></strong>
                <small>รายการรีไซเคิลสำเร็จ</small>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card impact-card h-100 p-4 bg-white">
                <span class="impact-logo fs-3">📦</span>
                <span class="impact-label">ขยะไม่ถูกทิ้งเปล่า</span>
                <strong class="d-block text-success fs-1"><?= number_format((float)$sumRecycles['kg'])?></strong>
                <small>กิโลกรัม <E-waste></E-waste></small>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card impact-card h-100 p-4 bg-white">
                <span class="impact-logo fs-3">🌍</span>
                <span class="impact-label">ลดการปล่อยคาร์บอน</span>
                <strong class="d-block text-success fs-1"><?= number_format((float)$sumRecycles['co2'])?></strong>
                <small>hgCO2e จากรายการที่สำเร็จ</small>
            </div>
        </div>
    </div>
    <p class="impact-footnote mt-2">สรุปรายการจาดที่รีไซเคิลที่ผู้ดูแลตรวจสอบแล้ว</p>
</section>
<section class="home-journy-section">
    <div class=".home-section-heading mt-2 mb-4">
        <span class="section-eyebrow  mb-2">FROM E-WASTE TO NEW VALUE</span>
        <h2 class="mt-2 fw-bold">ส่งรีไซเคิลแล้วได้อะไรบ้าง</h2>
        <p>ฃ่วยให้จัดการขยะอิเล็กทรอนิกส์เป็นเรื่องง่านตรวจสอบได้</p>
    </div>
    <div class="row g-3">
        <?php foreach($steps as $index => $s): ?>
            <div class="col-md-4">
                <a href="<?= $s[3]?>" class="card card-journy h-100 p-4 text-decoration-none">
                    <div class="journy-card-top d-flex justify-content-between gap-3">
                        <span class="journy-logo fs-1"><?= $s[0]?></span>
                        <span class="journy-number"></span>
                    </div>
                    <h3><?= $s[1]?></h3>
                    <p><?= $s[2]?></p>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<section class="home-campaign gap-4 mt-5 rounded-4 d-flex justify-content-between">
        <div class="campaign-decoration fs-1">🌍</div>
        <div class="campaign-copy">
            <span class="section-eyebrow">ชวนกันเปลี่ยนของเก่าให้เป็นคุณค้าใหม่</span>
            <h2>ลิ้นชักของคุณอาจมีก้าวเล็กๆ ซ่อนอยู่</h2>
            <p>โทรศัพท์เสีย สายชาร์ขเก่า อุปกรณ์ที่ไม่ได้ใช้ ไม่ควรถูกทิ้งรวมกัน เริ่มต้นส่งต่ออย่างถูกวิธี แล้วชวนคนรอบตัวมารวมสร้างชุมชนที่ใส่ใจโลกไปด้วยกัน</p>
        </div>
        <a href="recycle.php" class="btn btn-light">เริ่มรีไซเคิล</a>
</section>
<section class="article-heading">
    <div class="article-heading mt-5 mb-4 d-flex justify-content-between align-items-center">
        <div>
            <span>GREENLOOP JOURNAL</span>
            <h3>เรื่องเล็กๆ ที่ช่วยโลกได้</h3>
            <p>ข่าวสารและความรู้เเรื่อง E-waste ที่อ่านง่าย และนำไปใช้ได้จริง</p>
        </div>
        <span class="article-count"><?= $FN ? count($newContent) + 1 : 0?> เรื่อง</span>
    </div>
    <?php if($FN): ?>
        <article class="card article-feature row g-3 m-0 overflow-hidden">
            <div class="article-art col-md-5 d-grid justify-content-betweena lign-items-center position-relative"></div>
            <div class="article-feature-content col-md-4 pg-4 p-lg-5">     
                <span class="article-label">เรื่องเด่น</span>
                <h4 class="mt-2"><?= e($FN['title'])?></h4>
                <p><?= e($FN['body'])?></p>
                <small class="text-muted">🗓️ <?= $FN['start_at'] ? date('d/m/Y H:i', strtotime($FN['start_at'])) : ''?></small>
            </div>
        </article>
        <?php if($newContent): ?>
            <div class="row mt-4">
                <?php foreach($newContent as $index => $n): ?>
                    <div class="col-md-6 col-xl-4">
                        <article class="card h-100 p-4 mb-2">
                            <div class="article-card-top d-flex justify-content-between align-items-center gap-3">
                                <span>🌍</span>
                                <small class="text-muted">🗓️ <?= $n['start_at'] ? date('d/m/Y H:i', strtotime($n['start_at'])) : ''?></small>
                            </div>
                            <h4><?= e($n['title'])?></h4>
                            <p><?= nl2br($n['body'])?></p>
                            <small>GRENLOOP JOURNAL</small>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="alert alert-secondary"> ยังไม่มีข่าวสารในตอนนี้ </div>
    <?php endif; ?>
</section>
<?php foot() ?>