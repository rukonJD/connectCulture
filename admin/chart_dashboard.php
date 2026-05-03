<?php
include '../connect.php';

$products = $conn->query("SELECT COUNT(*) AS total FROM sme_products")->fetch_assoc();
$services = $conn->query("SELECT COUNT(*) AS total FROM sme_services")->fetch_assoc();
$residents = $conn->query("SELECT COUNT(*) AS total FROM residents")->fetch_assoc();
$smes = $conn->query("SELECT COUNT(*) AS total FROM smes")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f6f9;
}

/* TOP BAR */
.topbar {
    background: #111827;
    color: white;
    padding: 16px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.topbar h2 {
    margin: 0;
    font-size: 20px;
}

.btn-group a {
    text-decoration: none;
    padding: 8px 14px;
    border-radius: 6px;
    margin-left: 8px;
    font-size: 13px;
    color: white;
}

.export {
    background: #2563eb;
}

.csv {
    background: #16a34a;
}

.pdf {
    background: #dc2626;
}

/* CARDS */
.container {
    max-width: 1200px;
    margin: 30px auto;
    padding: 20px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.06);
    text-align: center;
}

.card h3 {
    margin: 0;
    font-size: 18px;
    color: #374151;
}

.card p {
    font-size: 28px;
    font-weight: bold;
    margin-top: 10px;
}

/* CHART */
.chart-box {
    background: white;
    padding: 20px;
    margin-top: 30px;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.06);
}

/* RESPONSIVE */
@media(max-width: 900px){
    .cards {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 600px){
    .cards {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<!-- TOPBAR -->
<div class="topbar">
    <h2>📊 Admin Analytics Dashboard</h2>

    <div class="btn-group">
        <a href="export_csv.php" class="csv">Export CSV</a>
        <a href="export_pdf.php" class="pdf">Export PDF</a>
    </div>
</div>

<div class="container">

<!-- CARDS -->
<div class="cards">

    <div class="card">
        <h3>Products</h3>
        <p><?= $products['total'] ?></p>
    </div>

    <div class="card">
        <h3>Services</h3>
        <p><?= $services['total'] ?></p>
    </div>

    <div class="card">
        <h3>Residents</h3>
        <p><?= $residents['total'] ?></p>
    </div>

    <div class="card">
        <h3>SMEs</h3>
        <p><?= $smes['total'] ?></p>
    </div>

</div>

<!-- CHART -->
<div class="chart-box">
    <canvas id="chart"></canvas>
</div>

</div>

<script>
const ctx = document.getElementById('chart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Products', 'Services', 'Residents', 'SMEs'],
        datasets: [{
            label: 'Platform Overview',
            data: [
                <?= $products['total'] ?>,
                <?= $services['total'] ?>,
                <?= $residents['total'] ?>,
                <?= $smes['total'] ?>
            ],
            backgroundColor: ['#2563eb','#16a34a','#f59e0b','#9333ea']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        }
    }
});
</script>

</body>
</html>