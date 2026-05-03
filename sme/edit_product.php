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

/* FETCH PRODUCT */
$stmt = $conn->prepare("SELECT * FROM sme_products WHERE id = ? AND sme_id = ?");
$stmt->bind_param("ii", $product_id, $sme_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    die("Product not found or access denied");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_name = trim($_POST['product_name']);
    $price = trim($_POST['price']);
    $product_details = trim($_POST['product_details']);

    if (empty($product_name) || empty($price) || empty($product_details)) {
        $message = "All fields are required.";
    } elseif (!is_numeric($price)) {
        $message = "Invalid price.";
    } else {

        /* KEEP OLD IMAGE */
        $image_name = $product['product_image'];

        /* HANDLE IMAGE UPLOAD */
        if (!empty($_FILES['product_image']['name'])) {

            $target_dir = "../uploads/";
            $new_image = time() . "_" . basename($_FILES["product_image"]["name"]);
            $target_file = $target_dir . $new_image;

            if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
                $image_name = $new_image;
            }
        }

        /* UPDATE */
        $stmt = $conn->prepare("
            UPDATE sme_products 
            SET product_name=?, price=?, product_details=?, product_image=? 
            WHERE id=? AND sme_id=?
        ");

        $stmt->bind_param("sdssii", $product_name, $price, $product_details, $image_name, $product_id, $sme_id);

        if ($stmt->execute()) {
            header("Location: /php/connectCulture/sme/my_product.php");
            exit();
        } else {
            $message = "Update failed.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f8fafc;
}

/* NAVBAR */
.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:14px 50px;
    background:white;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
}

.navbar a{
    text-decoration:none;
    padding:8px 14px;
    border-radius:8px;
    color:white;
    font-size:14px;
}

.back{background:#2563eb;}
.logout{background:#dc2626;}

/* CONTAINER */
.container{
    max-width:700px;
    margin:50px auto;
    padding:0 20px;
}

.card{
    background:white;
    padding:30px;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,0.06);
}

h2{
    text-align:center;
    margin-bottom:20px;
}

/* FORM */
label{
    font-weight:600;
    font-size:14px;
}

input, textarea{
    width:100%;
    padding:12px;
    margin:8px 0 16px;
    border:1px solid #ddd;
    border-radius:10px;
}

textarea{
    min-height:120px;
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:10px;
    background:#16a34a;
    color:white;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
}

button:hover{
    background:#15803d;
}

.msg{
    text-align:center;
    color:red;
    margin-bottom:10px;
}

/* IMAGE PREVIEW */
.preview{
    text-align:center;
    margin-bottom:15px;
}

.preview img{
    width:140px;
    height:100px;
    object-fit:cover;
    border-radius:10px;
}

/* BACK */
.back-link{
    display:block;
    text-align:center;
    margin-top:15px;
    color:#2563eb;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="navbar">
    <b>CultureConnect SME</b>
    <div>
        <a href="/php/connectCulture/sme/sme_dashboard.php" class="back">Dashboard</a>
        <a href="/php/connectCulture/logout.php" class="logout">Logout</a>
    </div>
</div>

<div class="container">
<div class="card">

<h2>Edit Product</h2>

<?php if (!empty($message)) { ?>
    <div class="msg"><?php echo htmlspecialchars($message); ?></div>
<?php } ?>

<!-- IMAGE -->
<div class="preview">
    <?php if(!empty($product['product_image'])) { ?>
        <img src="/php/connectCulture/uploads/<?php echo $product['product_image']; ?>">
    <?php } else { ?>
        <p>No Image</p>
    <?php } ?>
</div>

<form method="POST" enctype="multipart/form-data">

<label>Change Image</label>
<input type="file" name="product_image">

<label>Product Name</label>
<input type="text" name="product_name"
value="<?php echo htmlspecialchars($product['product_name']); ?>" required>

<label>Price</label>
<input type="number" step="0.01" name="price"
value="<?php echo htmlspecialchars($product['price']); ?>" required>

<label>Product Details</label>
<textarea name="product_details" required><?php echo htmlspecialchars($product['product_details']); ?></textarea>

<button type="submit">Update Product</button>

</form>

<a href="/php/connectCulture/sme/my_product.php" class="back-link">← Back to Products</a>

</div>
</div>

</body>
</html>