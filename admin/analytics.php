<?php
session_start();
require_once '../includes/config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

/* ===== DATA ===== */
$statusStats = $conn->query("
    SELECT status, COUNT(*) 
    FROM repair_requests 
    GROUP BY status
")->fetchAll(PDO::FETCH_KEY_PAIR);

$deviceStats = $conn->query("
    SELECT device_type, COUNT(*) 
    FROM repair_requests 
    GROUP BY device_type
")->fetchAll(PDO::FETCH_KEY_PAIR);

$brandStats = $conn->query("
    SELECT brand, COUNT(*) 
    FROM repair_requests 
    GROUP BY brand 
    ORDER BY COUNT(*) DESC 
    LIMIT 10
")->fetchAll(PDO::FETCH_KEY_PAIR);

$repairTrends = $conn->query("
    SELECT DATE_FORMAT(created_at, '%Y-%m') AS month, COUNT(*) 
    FROM repair_requests
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY month
    ORDER BY month
")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Analytics - Mobile Repair Services</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    font-family:'Segoe UI',Tahoma,sans-serif;
    background:#f4f6fb;
    margin:0;
}
.admin-dashboard{
    max-width:1400px;
    margin:auto;
    padding:1.5rem;
}
.dashboard-header{
    background:linear-gradient(135deg,#1f2937,#4361ee);
    color:#fff;
    padding:1.5rem 2rem;
    border-radius:16px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:2rem;
}
.dashboard-header nav a{
    color:#fff;
    margin-left:1rem;
    text-decoration:none;
    font-weight:500;
}
.dashboard-header nav a:hover{text-decoration:underline}

/* Analytics grid */
.analytics-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:2rem;
}
.chart-container{
    background:#fff;
    padding:1.5rem;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}
.chart-container h3{
    text-align:center;
    margin-bottom:1rem;
    color:#333;
}

/* Responsive */
@media(max-width:600px){
    canvas{max-height:280px}
}
</style>
</head>

<body>

<div class="admin-dashboard">

<header class="dashboard-header">
    <h1>Repair Analytics</h1>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="../index.php">Home</a>
        <a href="../logout.php">Logout</a>
    </nav>
</header>

<main>
<div class="analytics-grid">
    <div class="chart-container">
        <h3>Repair Status</h3>
        <canvas id="statusChart"></canvas>
    </div>

    <div class="chart-container">
        <h3>Device Types</h3>
        <canvas id="deviceChart"></canvas>
    </div>

    <div class="chart-container">
        <h3>Top Brands</h3>
        <canvas id="brandChart"></canvas>
    </div>

    <div class="chart-container">
        <h3>Repair Trends (6 Months)</h3>
        <canvas id="trendChart"></canvas>
    </div>
</div>
</main>

</div>

<script>
/* ===== STATUS ===== */
new Chart(statusChart,{
    type:'pie',
    data:{
        labels: <?= json_encode(array_map('ucfirst', array_keys($statusStats))) ?>,
        datasets:[{
            data: <?= json_encode(array_values($statusStats)) ?>,
            backgroundColor:['#f1c40f','#3498db','#2ecc71','#e74c3c','#95a5a6']
        }]
    }
});

/* ===== DEVICE ===== */
new Chart(deviceChart,{
    type:'doughnut',
    data:{
        labels: <?= json_encode(array_map('ucfirst', array_keys($deviceStats))) ?>,
        datasets:[{
            data: <?= json_encode(array_values($deviceStats)) ?>,
            backgroundColor:['#e74c3c','#3498db','#2ecc71','#9b59b6']
        }]
    }
});

/* ===== BRAND ===== */
new Chart(brandChart,{
    type:'bar',
    data:{
        labels: <?= json_encode(array_map('ucfirst', array_keys($brandStats))) ?>,
        datasets:[{
            label:'Repairs',
            data: <?= json_encode(array_values($brandStats)) ?>,
            backgroundColor:'#3498db'
        }]
    },
    options:{
        scales:{ y:{ beginAtZero:true, ticks:{ precision:0 } } }
    }
});

/* ===== TREND ===== */
new Chart(trendChart,{
    type:'line',
    data:{
        labels: <?= json_encode(array_map(function($m){
            return date('M Y',strtotime($m.'-01'));
        }, array_keys($repairTrends))) ?>,
        datasets:[{
            label:'Repairs',
            data: <?= json_encode(array_values($repairTrends)) ?>,
            borderColor:'#2ecc71',
            tension:.3,
            fill:false
        }]
    }
});
</script>

</body>
</html>
