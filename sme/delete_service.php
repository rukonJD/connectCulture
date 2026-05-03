<?php
session_start();
include '../connect.php';

if (!isset($_GET['id'])) {
    die("Invalid request");
}

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM sme_services WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: my_services.php");
    exit();
} else {
    echo "Delete failed!";
}
?>