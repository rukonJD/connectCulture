<?php
include '../connect.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=report.xls");

$p = $conn->query("SELECT COUNT(*) AS total FROM sme_products")->fetch_assoc();
$s = $conn->query("SELECT COUNT(*) AS total FROM sme_services")->fetch_assoc();
$r = $conn->query("SELECT COUNT(*) AS total FROM residents")->fetch_assoc();
$m = $conn->query("SELECT COUNT(*) AS total FROM smes")->fetch_assoc();
?>

<table border="1">
    <tr>
        <th>Type</th>
        <th>Total</th>
    </tr>
    <tr><td>Products</td><td><?= $p['total'] ?></td></tr>
    <tr><td>Services</td><td><?= $s['total'] ?></td></tr>
    <tr><td>Residents</td><td><?= $r['total'] ?></td></tr>
    <tr><td>SMEs</td><td><?= $m['total'] ?></td></tr>
</table>