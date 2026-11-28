<?php
require '../init.php';
require '../controller/admin_index.php';
head("content", false);

?>
<div class="mb-1">
    <h2 class="text-success">รายการ DashBoard</h2>
    <button class="btn btn-success" onclick="window.print()">รายงาน</button>
</div>
<div class="container py-4">
<div class="row g-3">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-body w-100 bg-white text-center">
            <span class="text-muted">20</span>
            <h2 class="text-success">100</h2>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-body w-100 bg-white text-center">
            <span class="text-muted">20</span>
            <h2 class="text-success">100</h2>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-body w-100 bg-white text-center">
            <span class="text-muted">20</span>
            <h2 class="text-success">100</h2>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-body w-100 bg-white text-center">
            <span class="text-muted">20</span>
            <h2 class="text-success">100</h2>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-body w-100 bg-white text-center">
            <span class="text-muted">20</span>
            <h2 class="text-success">100</h2>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-body w-100 bg-white text-center">
            <span class="text-muted">20</span>
            <h2 class="text-success">100</h2>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-body w-100 bg-white text-center">
            <span class="text-muted">20</span>
            <h2 class="text-success">100</h2>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card card-body w-100 bg-white text-center">
            <span class="text-muted">20</span>
            <h2 class="text-success">100</h2>
        </div>
    </div>
</div>
</div>
<div class="row mt-4 w-100">
    <div class="col-lg-8">
        <div class="card card-body w-100 mb-3">
            <h6 class="text-muted">คาร์บอนที่ลดได้รายเดือน (kgCO2e)</h6>
            <canvas id="carbon-chart"></canvas>
        </div>
    </div>  
    <div class="col-lg-4">
        <div class="card card-body w-100 mb-3">
            <h6 class="text-muted">น้ำหนักที่รีไซเคิล (กก.)</h6>
            <canvas id="category-chart"></canvas>
        </div>
    </div>
</div>
<script>
    Chart.defaults.color = '#000000';
    new Chart(document.getElementById('carbon-chart') , {
        type: 'bar',
        data:  {
            labels: <?= json_encode(array_column($byMonth, 'm'), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG)?>,
            datasets: [{
                label: 'คาร์บอนที่ลดได้รายเดือน (kgCO2e)',
                data: <?= json_encode(array_column($byMonth, 'v'))?>,
                backgroundColor: '#dae63e'
            }]
        },
        options: {
            scales: { y: { beginAtZero: true} }
        }   
    });
    new Chart(document.getElementById('category-chart') , {
        type: 'doughnut',
        data:  {
            labels: <?= json_encode(array_column($byCat, 'm'), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG)?>,
            datasets: [{
                label: 'น้ำหนักที่รีไซเคิล (กก.)',
                data: <?= json_encode(array_column($byCat, 'v'))?>,
            }]
        }
    });
</script>