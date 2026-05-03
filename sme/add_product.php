<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['sme_id']) || $_SESSION['user_type'] !== 'sme') {
    header("Location: /php/connectCulture/login.php");
    exit();
}

$message = "";
$sme_id = $_SESSION['sme_id'];

$categories = $conn->query("SELECT category_name FROM product_categories ORDER BY category_name ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name = trim($_POST['product_name']);
    $category = trim($_POST['category']);
    $price = trim($_POST['price']);
    $product_details = trim($_POST['product_details']);

    $image_name = "";

    if (empty($product_name) || empty($category) || empty($price) || empty($product_details)) {
        $message = "All fields are required.";
    } elseif (!is_numeric($price) || $price <= 0) {
        $message = "Please enter a valid price.";
    } else {
        if (!empty($_FILES['product_image']['name'])) {
            $target_dir = "../uploads/";
            $image_name = time() . "_" . basename($_FILES["product_image"]["name"]);
            $target_file = $target_dir . $image_name;

            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($imageFileType, $allowed)) {
                $message = "Only JPG, PNG, GIF allowed.";
            } else {
                if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
                    $stmt = $conn->prepare("
                        INSERT INTO sme_products 
                        (sme_id, product_name, price, product_details, category, product_image) 
                        VALUES (?, ?, ?, ?, ?, ?)
                    ");
                    $stmt->bind_param("isdsss", $sme_id, $product_name, $price, $product_details, $category, $image_name);

                    if ($stmt->execute()) {
                        $message = "Product added successfully 🎉";
                    } else {
                        $message = "Error: " . $conn->error;
                    }
                } else {
                    $message = "Image upload failed.";
                }
            }
        } else {
            $message = "Please select an image.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Product</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f2f4f7;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 28px;
    background: white;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
}

.logo-box img {
    height: 42px;
}

.right-section {
    display: flex;
    gap: 12px;
}

.nav-btn {
    padding: 11px 18px;
    text-decoration: none;
    border-radius: 10px;
    color: white;
    font-size: 15px;
    font-weight: 600;
}

.back-btn {
    background: #2563eb;
}

.logout-btn {
    background: #dc2626;
}

.content {
    max-width: 700px;
    margin: 40px auto;
    padding: 0 20px;
}

.card {
    background: white;
    border-radius: 18px;
    padding: 35px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.06);
}

h2 {
    text-align: center;
    margin-bottom: 25px;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 6px;
}

input, textarea, select {
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    margin-bottom: 16px;
    border-radius: 8px;
    border: 1px solid #ccc;
    box-sizing: border-box;
    font-size: 14px;
}

textarea {
    min-height: 100px;
    resize: vertical;
}

.msg {
    text-align: center;
    margin-bottom: 15px;
    font-weight: bold;
    color: red;
}

.success {
    color: green;
}

.submit-btn {
    width: 100%;
    border: none;
    padding: 14px;
    border-radius: 10px;
    color: white;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    background: #16a34a;
}
</style>
</head>

<body>

<div class="topbar">
    <div class="logo-box">
        <a href="/php/connectCulture/sme/sme_dashboard.php">
            <img src="/php/connectCulture/assets/logo2.png" alt="Logo">
        </a>
    </div>

    <div class="right-section">
        <a href="/php/connectCulture/sme/sme_dashboard.php" class="nav-btn back-btn">Back to Dashboard</a>
        <a href="/php/connectCulture/logout.php" class="nav-btn logout-btn">Logout</a>
    </div>
</div>

<div class="content">
    <div class="card">
        <h2>Add Product</h2>

        <?php if (!empty($message)) { ?>
            <div class="msg <?php echo ($message == 'Product added successfully 🎉') ? 'success' : ''; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>

        <form method="POST" enctype="multipart/form-data">

            <label>Product Name</label>
            <input type="text" name="product_name" placeholder="Enter product name" required>

            <label>Category</label>
            <select name="category" required>
                <option value="">Select Category</option>
                <?php while ($cat = $categories->fetch_assoc()) { ?>
                    <option value="<?php echo htmlspecialchars($cat['category_name']); ?>">
                        <?php echo htmlspecialchars($cat['category_name']); ?>
                    </option>
                <?php } ?>
            </select>

            <label>Price</label>
            <input type="number" step="0.01" name="price" placeholder="Enter price" required>

            <label>Product Details</label>
            <textarea name="product_details" placeholder="Enter product details" required></textarea>

            <label>Product Image</label>
            <input type="file" name="product_image" accept="image/*" required>

            <button type="submit" class="submit-btn">Add Product</button>
        </form>
    </div>
</div>

</body>
</html>