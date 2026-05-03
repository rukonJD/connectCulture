<?php
include '../connect.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=report.csv');

$output = fopen("php://output", "w");

/* HEADER */
fputcsv($output, ["Type", "Name", "Count"]);

/* PRODUCTS */
$p = $conn->query("SELECT COUNT(*) AS total FROM sme_products")->fetch_assoc();
fputcsv($output, ["Products", "All Products", $p['total'] ?? 0]);

/* SERVICES */
$s = $conn->query("SELECT COUNT(*) AS total FROM sme_services")->fetch_assoc();
fputcsv($output, ["Services", "All Services", $s['total'] ?? 0]);

/* RESIDENTS */
$r = $conn->query("SELECT COUNT(*) AS total FROM residents")->fetch_assoc();
fputcsv($output, ["Residents", "All Residents", $r['total'] ?? 0]);

/* SMES */
$m = $conn->query("SELECT COUNT(*) AS total FROM smes")->fetch_assoc();
fputcsv($output, ["SMEs", "All SMEs", $m['total'] ?? 0]);

fclose($output);
exit;
?>