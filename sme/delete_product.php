<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['sme_id']) || $_SESSION['user_type'] !== 'sme') {
    header("Location: /php/connectCulture/login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid product ID");
}

$product_id = (int) $_GET['id'];
$sme_id = $_SESSION['sme_id'];

// Delete only this SME's own product
$stmt = $conn->prepare("DELETE FROM sme_products WHERE id = ? AND sme_id = ?");
$stmt->bind_param("ii", $product_id, $sme_id);

if ($stmt->execute()) {
    header("Location: /php/connectCulture/sme/my_product.php");
    exit();
} else {
    echo "Delete failed.";
}
?>