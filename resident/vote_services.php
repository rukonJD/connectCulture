<?php
session_start();
include '../connect.php';

$resident_id = $_SESSION['resident_id'];
$service_id = $_GET['service_id'];
$type = $_GET['type'];

/* REMOVE VOTE */
if ($type == "remove") {
    $stmt = $conn->prepare("DELETE FROM service_votes WHERE service_id=? AND resident_id=?");
    $stmt->bind_param("ii", $service_id, $resident_id);
    $stmt->execute();
    header("Location: view_services.php");
    exit();
}

/* CHECK EXISTING */
$stmt = $conn->prepare("SELECT * FROM service_votes WHERE service_id=? AND resident_id=?");
$stmt->bind_param("ii", $service_id, $resident_id);
$stmt->execute();
$result = $stmt->get_result();

/* UPDATE OR INSERT */
if ($result->num_rows > 0) {
    $stmt = $conn->prepare("UPDATE service_votes SET vote_type=? WHERE service_id=? AND resident_id=?");
    $stmt->bind_param("sii", $type, $service_id, $resident_id);
} else {
    $stmt = $conn->prepare("INSERT INTO service_votes (service_id, resident_id, vote_type) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $service_id, $resident_id, $type);
}

$stmt->execute();

header("Location: view_services.php");
exit();
?>