<?php 
require '../init.php';
require '../controller/admin_index.php';
    head('สินค้า', false);
?>
<div class="text-start">
    <h2>รายงาน DashBoard</h2>
    <button class="btn btn-success" onclick="window.print()">รายงาน</button>
</div>
<div class="row g-3 mt-4">
    <div class="col-12 col-md-6 col-xl-">
        <div class="card card-body text-center text-white d-block w-100" style="background: #198754;">
            <h3 class="text-white">🫂 สมาชิกทั้งหมด</h3>
            <h4 class="text-white"><?= $MC?> คน</h4>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-">
        <div class="card card-body text-center text-white d-block w-100" style="background: #198754;">
            <h3 class="text-white">🛒 สินค้าทั้งหมด</h3>
            <h4 class="text-white"><?= number_format($SC)?> ชิ้น</h4>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-">
        <div class="card card-body text-center text-white d-block w-100" style="background: #198754;">
            <h3 class=" text-white">♻️ รีไซเคิลทั้งหมด</h3>
            <h4 class="text-white"><?= number_format($RC)?> ครั้ง</h4>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-">
        <div class="card card-body text-center text-white d-block w-100" style="background: #198754;">
            <h3 class=" text-white">🔔 การแจ้งเตือนทั้งหมด</h3>
            <h4 class="text-white"><?= number_format($NOTIC)?> ข้อความ</h4>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-">
        <div class="card card-body text-center text-white d-block w-100" style="background: #198754;">
            <h3 class=" text-white">📦 สินค้าที่ลูกค้าได้รับแล้ว</h3>
            <h4 class="text-white"><?= number_format($OC)?> ชิ้น</h4>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-">
        <div class="card card-body text-center text-white d-block w-100" style="background: #198754;">
            <h3 class=" text-white">🔃 รอตรวจรับคำขอซื้อ</h3>
            <h4 class="text-white"><?= number_format($CC)?> คำขอ</h4>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-">
        <div class="card card-body text-center text-white d-block w-100" style="background: #198754;">
            <h3 class=" text-white">📰 เนื้อหาทั้งหมดที่แสดงอยู่</h3>
            <h4 class="text-white"><?= number_format(count ($newContent))?> ชิ้น</h4>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-">
        <div class="card card-body text-center text-white d-block w-100" style="background: #198754;">
            <h3 class=" text-white">💵 รายได้ทั้งหมด</h3>
            <h4 class="text-white"><?= number_format($FC) ?></h4>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-">
        <div class="card card-body text-center text-white d-block w-100" style="background: #198754;">
            <h3 class=" text-white">⚖️ รีไซเคิลทั้งหมด</h3>
            <h4 class="text-white"><?= number_format((float)$sumRecycles['kg'])?> กก.</h4>
        </div>
    </div>
    <div class="col-12 col-md-6 col-xl-">
        <div class="card card-body text-center text-white d-block w-100" style="background: #198754;">
            <h3 class=" text-white">🌍 ลดการปล่อยคาร์บอน</h3>
            <h4 class="text-white"><?= number_format((float)$sumRecycles['co2'])?> kgCO2e</h4>
        </div>
    </div>
</div>
<div class="row g-3 mt-5">
    <div class="col-lg-8">
        <div clas="card card-body mb-3">
            <h6 class="text-muted">คาร์บอนทีลดได้ต่อเดือน (kgCO2e)</h6>
            <canvas id="carbon-chart"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div clas="card card-body mb-3">
            <h6 class="text-muted">น้ำหนักที่รีไซเคิลตามหมวด (กก.)</h6>
            <canvas id="category-chart"></canvas>
        </div>
    </div>
</div>
<script>
    Chart.defaults.color = '#000000';
    new Chart(document.getElementById('carbon-chart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($byMonth, 'm'), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP)?>,
            datasets: [{
                label: 'คาร์บอนทีลดได้ต่อเดือน (kgCO2e)',
                data: <?= json_encode(array_column($byMonth, 'v'))?>,
                backgroundColor: '#dae63e'
            }]
        },
        options: {
            scales: { y: { beginAtZero: true} }
        }
    });
    new Chart(document.getElementById('category-chart'), {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_column($byCat, 'm'), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP)?>,
            datasets: [{
                label: 'น้ำหนักที่รีไซเคิลตามหมวด (กก.)',
                data: <?= json_encode(array_column($byCat, 'v'))?>,
            }]
        }
    });
</script>
<?php
    foot()
?>