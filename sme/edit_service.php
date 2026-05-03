<?php
session_start();
include '../connect.php';

if (!isset($_GET['id'])) {
    die("Invalid request");
}

$id = (int)$_GET['id'];

/* Fetch existing data */
$stmt = $conn->prepare("SELECT * FROM sme_services WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("Service not found");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['service_name'];
    $details = $_POST['service_details'];
    $price = $_POST['price'];

    $image_name = $data['service_image']; // keep old image by default

    /* IMAGE UPLOAD */
    if (!empty($_FILES['service_image']['name'])) {

        $target_dir = "../uploads/";
        $new_image = time() . "_" . basename($_FILES["service_image"]["name"]);
        $target_file = $target_dir . $new_image;

        if (move_uploaded_file($_FILES["service_image"]["tmp_name"], $target_file)) {
            $image_name = $new_image;
        }
    }

    /* UPDATE QUERY */
    $stmt = $conn->prepare("
        UPDATE sme_services 
        SET service_name=?, service_details=?, price=?, service_image=? 
        WHERE id=?
    ");
    $stmt->bind_param("ssdsi", $name, $details, $price, $image_name, $id);

    if ($stmt->execute()) {
        header("Location: my_services.php");
        exit();
    } else {
        echo "Update failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Service</title>

<style>
body {
    font-family: Arial;
    background: #f2f4f7;
}

.container {
    max-width: 520px;
    margin: 60px auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}

h2 {
    text-align: center;
    margin-bottom: 20px;
}

input, textarea {
    width: 100%;
    padding: 10px;
    margin-top: 8px;
    margin-bottom: 15px;
    border-radius: 6px;
    border: 1px solid #ccc;
}

button {
    width: 100%;
    padding: 12px;
    background: #16a34a;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

button:hover {
    background: #15803d;
}

.preview {
    text-align: center;
    margin-bottom: 15px;
}

.preview img {
    width: 100%;
    max-height: 200px;
    object-fit: cover;
    border-radius: 10px;
}
</style>
</head>

<body>

<div class="container">
    <h2>Edit Service</h2>

    <form method="POST" enctype="multipart/form-data">

        <!-- IMAGE PREVIEW -->
        <?php if(!empty($data['service_image'])) { ?>
            <div class="preview">
                <img src="/php/connectCulture/uploads/<?php echo $data['service_image']; ?>">
            </div>
        <?php } ?>

        <label>Change Image</label>
        <input type="file" name="service_image">

        <label>Service Name</label>
        <input type="text" name="service_name" 
        value="<?php echo htmlspecialchars($data['service_name']); ?>" required>

        <label>Service Details</label>
        <textarea name="service_details" required><?php echo htmlspecialchars($data['service_details']); ?></textarea>

        <label>Price (£)</label>
        <input type="number" step="0.01" name="price" 
        value="<?php echo htmlspecialchars($data['price']); ?>" required>

        <button type="submit">Update Service</button>

    </form>
</div>

</body>
</html>