<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['admin_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: /php/connectCulture/login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid resident ID");
}

$resident_id = (int) $_GET['id'];

$stmt = $conn->prepare("DELETE FROM residents WHERE id = ?");
$stmt->bind_param("i", $resident_id);

if ($stmt->execute()) {
    header("Location: /php/connectCulture/admin/admin_dashboard.php");
    exit();
} else {
    echo "Failed to delete resident.";
}
?>