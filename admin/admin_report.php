<?php
session_start();
include '../connect.php';

/* TOTAL COUNTS */
$totalSMEs = $conn->query("SELECT COUNT(*) AS total FROM smes")->fetch_assoc()['total'];
$totalResidents = $conn->query("SELECT COUNT(*) AS total FROM residents")->fetch_assoc()['total'];
$totalProducts = $conn->query("SELECT COUNT(*) AS total FROM sme_products")->fetch_assoc()['total'];
$totalServices = $conn->query("SELECT COUNT(*) AS total FROM sme_services")->fetch_assoc()['total'];
$totalVotes = $conn->query("SELECT COUNT(*) AS total FROM product_votes")->fetch_assoc()['total'];

/* TOP PRODUCTS */
$topProducts = $conn->query("
    SELECT p.product_name, COUNT(v.id) AS votes
    FROM sme_products p
    LEFT JOIN product_votes v ON p.id = v.product_id
    GROUP BY p.id
    ORDER BY votes DESC
    LIMIT 5
");

/* TOP SERVICES (if you have service votes table) */
$topServices = $conn->query("
    SELECT s.service_name, COUNT(v.id) AS votes
    FROM sme_services s
    LEFT JOIN service_votes v ON s.id = v.service_id
    GROUP BY s.id
    ORDER BY votes DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Report</title>

<style>
body {
    font-family: Arial;
    background: #f2f4f7;
    margin: 0;
}

.container {
    max-width: 1000px;
    margin: 40px auto;
    padding: 20px;
}

h1 {
    text-align: center;
    margin-bottom: 30px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 15px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.card h2 {
    margin: 0;
    font-size: 28px;
    color: #16a34a;
}

.section {
    margin-top: 40px;
    background: white;
    padding: 20px;
    border-radius: 10px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    border: 1px solid #ddd;
    padding: 10px;
}

th {
    background: #f3f4f6;
}
</style>
</head>

<body>

<div class="container">

<h1>Admin Report - CultureConnect</h1>

<!-- STATS -->
<div class="cards">
    <div class="card">
        <h2><?php echo $totalSMEs; ?></h2>
        <p>SMEs</p>
    </div>

    <div class="card">
        <h2><?php echo $totalResidents; ?></h2>
        <p>Residents</p>
    </div>

    <div class="card">
        <h2><?php echo $totalProducts; ?></h2>
        <p>Products</p>
    </div>

    <div class="card">
        <h2><?php echo $totalServices; ?></h2>
        <p>Services</p>
    </div>

    <div class="card">
        <h2><?php echo $totalVotes; ?></h2>
        <p>Votes</p>
    </div>
</div>

<!-- TOP PRODUCTS -->
<div class="section">
    <h2>Top Products</h2>
    <table>
        <tr>
            <th>Product Name</th>
            <th>Total Votes</th>
        </tr>

        <?php while($row = $topProducts->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['product_name']; ?></td>
            <td><?php echo $row['votes']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<!-- TOP SERVICES -->
<div class="section">
    <h2>Top Services</h2>
    <table>
        <tr>
            <th>Service Name</th>
            <th>Total Votes</th>
        </tr>

        <?php while($row = $topServices->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['service_name']; ?></td>
            <td><?php echo $row['votes']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

</div>

</body>
</html>