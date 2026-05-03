<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['admin_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: /php/connectCulture/login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid SME ID");
}

$sme_id = (int) $_GET['id'];

$stmt = $conn->prepare("DELETE FROM smes WHERE id = ?");
$stmt->bind_param("i", $sme_id);

if ($stmt->execute()) {
    header("Location: /php/connectCulture/admin/admin_dashboard.php");
    exit();
} else {
    echo "Failed to delete SME.";
}
?>