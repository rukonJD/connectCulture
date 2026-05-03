<?php
session_start();
require_once '../connect.php';

if (!isset($_SESSION['resident_id'])) {
    header("Location: /php/connectCulture/login.php");
    exit();
}

$resident_id = $_SESSION['resident_id'];
$product_id = (int) $_GET['product_id'];
$type = $_GET['type'] ?? '';

/* Check existing vote */
$stmt = $conn->prepare("SELECT vote_type FROM product_votes WHERE resident_id = ? AND product_id = ?");
$stmt->bind_param("ii", $resident_id, $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $row = $result->fetch_assoc();
    $existing_vote = $row['vote_type'];

    // ❌ SAME VOTE AGAIN → SHOW POPUP
    if ($existing_vote === $type) {
        header("Location: view_products.php?msg=duplicate");
        exit();
    }

    // 🔄 CHANGE VOTE (up → down or down → up)
    if ($type === "up" || $type === "down") {
        $stmt = $conn->prepare("UPDATE product_votes SET vote_type=? WHERE resident_id=? AND product_id=?");
        $stmt->bind_param("sii", $type, $resident_id, $product_id);
        $stmt->execute();
    }

    // ❌ REMOVE VOTE
    if ($type === "remove") {
        $stmt = $conn->prepare("DELETE FROM product_votes WHERE resident_id=? AND product_id=?");
        $stmt->bind_param("ii", $resident_id, $product_id);
        $stmt->execute();
    }

} else {

    // 🟢 NEW VOTE
    if ($type === "up" || $type === "down") {
        $stmt = $conn->prepare("INSERT INTO product_votes (resident_id, product_id, vote_type) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $resident_id, $product_id, $type);
        $stmt->execute();
    }
}

header("Location: view_products.php");
exit();
?>