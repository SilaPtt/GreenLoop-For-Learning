<?php 
require 'init.php';
require 'controller/points.php';
    $points = (int) $u['points']; 
    $currentLevel = $points >= 600 ? '🌍 Net Hero Zero' : ($points >= 300 ? '🌳 ต้นไม้' : ($points >= 100 ? '🌱 ต้นกล้า' : '😒 มือใหม่'));
    head('แต้มสะสม');    
?>
<div class="hero mb-4 text-center">
    <div class="fs-1"">🫂</div>
    <h2 class="mt-2"><?= number_format($u['points'])?></h2>
    <h2 class=""><?= $currentLevel ?></h2>
</div>
<div class="row g-3 justify-content-center">
    <div class="col-6 col-lg-3">
        <div class="card card-body text-center mt-2">
            <span class="text-muted">✅ รีไซเคิล</span>
            <h4 class="text-success"><?= number_format($sumRecycles['n'])?> ครั้ง</h4>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-body text-center mt-2">
            <span class="text-muted">♻️ กิโลกรัมที่รีไซเคิล</span>
            <h4 class="text-success"><?= number_format($sumRecycles['kg'])?> กก.</h4>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-body text-center mt-2">
            <span class="text-muted">✅ คารบอนที่ลดได้</span>
            <h4 class="text-success"><?= number_format($sumRecycles['co2'])?> kgCO2e </h4>
        </div>
    </div>
</div>
<div class="card card-body mt-4">
    <table class="table table-stripped bg-white mt-4" id="points_table">
        <thead>
            <tr>
                <th>ชื่อ</th>
                <th>ระดับแต้ม</th>
                <th class="text-end">แค้ม</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($userPoints as $i => $t): ?>
                <?php $memberLEvel = match(true) {
                    $t['points'] >= 600 => '🌍 Net Hero Zero',
                    $t['points'] >= 300 => '🌳 ต้นไม้',
                    $t['points'] >= 100 => '🌱 ต้นกล้า',
                    default => '😒 มือใหม่'
                } ?>
                <tr class="<?= $t['id'] == $u['id'] ? 'table-success' : ''?>">
                    <td><?= e($t['name'])?></td>
                    <td><?= $memberLEvel?></td>
                    <td class="text-end"><?= number_format($t['points'])?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script>
    $(document).ready(function(){
        const table = $('#points_table').DataTable();
    });
</script>
<?php
    foot()
?>