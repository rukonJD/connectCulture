<?php
include '../connect.php';

$email = "admin@gmail.com";
$new_password = "admin123";
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE admins SET password = ? WHERE email = ?");
$stmt->bind_param("ss", $hashed_password, $email);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "Admin password updated successfully";
    } else {
        echo "Admin found, but no change was made";
    }
} else {
    echo "Error: " . $conn->error;
}
?>