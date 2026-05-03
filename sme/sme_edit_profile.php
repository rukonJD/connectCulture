<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['sme_id']) || $_SESSION['user_type'] !== 'sme') {
    header("Location: /php/connectCulture/login.php");
    exit();
}

$sme_id = (int) $_SESSION['sme_id'];

$stmt = $conn->prepare("SELECT * FROM smes WHERE id = ?");
$stmt->bind_param("i", $sme_id);
$stmt->execute();
$sme = $stmt->get_result()->fetch_assoc();

$current_service = !empty($sme['service_types'])
    ? array_map('trim', explode(',', $sme['service_types']))
    : [];

$current_product = !empty($sme['product_types'])
    ? array_map('trim', explode(',', $sme['product_types']))
    : [];

$service_categories = $conn->query("SELECT category_name FROM service_categories ORDER BY category_name ASC");
$product_categories = $conn->query("SELECT category_name FROM product_categories ORDER BY category_name ASC");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $company_name = trim($_POST['company_name']);
    $email        = trim($_POST['email']);
    $phone        = trim($_POST['phone']);
    $area         = trim($_POST['area']);
    $postal_code  = trim($_POST['postal_code']);
    $sme_type     = $_POST['sme_type'];
    $description  = trim($_POST['description']);

    $service_types = isset($_POST['service_types']) ? implode(", ", $_POST['service_types']) : "";
    $product_types = isset($_POST['product_types']) ? implode(", ", $_POST['product_types']) : "";

    if ($sme_type === "Cultural Service") {
        $product_types = "";
    }

    if ($sme_type === "Cultural Product") {
        $service_types = "";
    }

    $photo = $sme['company_photo'];

    if (!empty($_FILES['company_photo']['name'])) {
        $photo = time() . "_" . basename($_FILES['company_photo']['name']);
        move_uploaded_file($_FILES['company_photo']['tmp_name'], "../uploads/" . $photo);
    }

    $stmt = $conn->prepare("
        UPDATE smes 
        SET company_name=?, email=?, phone=?, area=?, postal_code=?, sme_type=?, service_types=?, product_types=?, description=?, company_photo=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "ssssssssssi",
        $company_name,
        $email,
        $phone,
        $area,
        $postal_code,
        $sme_type,
        $service_types,
        $product_types,
        $description,
        $photo,
        $sme_id
    );

    if ($stmt->execute()) {
        header("Location: /php/connectCulture/sme/sme_profile.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit SME Profile</title>

<style>
body{
    margin:0;
    font-family:'Poppins',sans-serif;
    background:#f4f6fa;
}

.navbar{
    position:sticky;
    top:0;
    z-index:1000;
    background:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:14px 50px;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
}

.navbar .logo{
    display:flex;
    align-items:center;
    gap:10px;
}

.navbar .logo img{
    width:42px;
}

.navbar .nav-links a{
    text-decoration:none;
    color:#374151;
    margin:0 10px;
    font-size:14px;
    padding:6px 10px;
    border-radius:6px;
}

.navbar .nav-links a:hover{
    background:#f1f5f9;
}

.container{
    max-width:650px;
    margin:40px auto;
    padding:20px;
}

.card{
    background:white;
    padding:25px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,0.06);
}

h2{
    text-align:center;
}

.profile-img{
    text-align:center;
    margin-bottom:15px;
}

.profile-img img{
    width:95px;
    height:95px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #16a34a;
}

input, select, textarea{
    width:100%;
    padding:10px;
    margin:6px 0 12px;
    border:1px solid #ddd;
    border-radius:8px;
    box-sizing:border-box;
}

textarea{
    height:90px;
    resize:none;
}

.box{
    display:none;
    background:#f9fafb;
    padding:12px;
    border-radius:10px;
    margin-bottom:12px;
}

.box label{
    display:block;
    margin:8px 0;
    font-size:14px;
}

.box input[type="checkbox"]{
    width:auto;
    margin-right:8px;
}

button{
    width:100%;
    padding:12px;
    background:#16a34a;
    color:white;
    border:none;
    border-radius:10px;
    font-weight:600;
    cursor:pointer;
}

input[type="file"]{
    background:#f3f4f6;
}

@media(max-width:600px){
    .navbar{
        flex-direction:column;
        gap:10px;
    }
}
</style>
</head>

<body>

<div class="navbar">
    <div class="logo">
        <img src="/php/connectCulture/assets/logo2.png">
        <b>CultureConnect SME</b>
    </div>

    <div class="nav-links">
        <a href="/php/connectCulture/sme/sme_dashboard.php">Dashboard</a>
        <a href="/php/connectCulture/sme/my_services.php">Services</a>
        <a href="/php/connectCulture/sme/my_product.php">Products</a>
        <a href="/php/connectCulture/sme/sme_profile.php">Profile</a>
    </div>
</div>

<div class="container">
<div class="card">

<h2>Edit SME Profile</h2>

<div class="profile-img">
    <img src="/php/connectCulture/uploads/<?php echo !empty($sme['company_photo']) ? htmlspecialchars($sme['company_photo']) : 'default.png'; ?>">
</div>

<form method="POST" enctype="multipart/form-data">

<label>Update Photo</label>
<input type="file" name="company_photo">

<input type="text" name="company_name" value="<?php echo htmlspecialchars($sme['company_name']); ?>" required>
<input type="email" name="email" value="<?php echo htmlspecialchars($sme['email']); ?>" required>
<input type="text" name="phone" value="<?php echo htmlspecialchars($sme['phone']); ?>" required>
<input type="text" name="area" value="<?php echo htmlspecialchars($sme['area']); ?>" required>
<input type="text" name="postal_code" value="<?php echo htmlspecialchars($sme['postal_code']); ?>" required>

<select name="sme_type" id="type" onchange="toggle()" required>
    <option value="Cultural Service" <?php if($sme['sme_type']=="Cultural Service") echo "selected"; ?>>Cultural Service</option>
    <option value="Cultural Product" <?php if($sme['sme_type']=="Cultural Product") echo "selected"; ?>>Cultural Product</option>
</select>

<div id="service" class="box">
    <b>Select Service Categories</b>

    <?php while ($cat = $service_categories->fetch_assoc()) { ?>
        <label>
            <input type="checkbox" name="service_types[]" 
                   value="<?php echo htmlspecialchars($cat['category_name']); ?>"
                   <?php if(in_array($cat['category_name'], $current_service)) echo "checked"; ?>>
            <?php echo htmlspecialchars($cat['category_name']); ?>
        </label>
    <?php } ?>
</div>

<div id="product" class="box">
    <b>Select Product Categories</b>

    <?php while ($cat = $product_categories->fetch_assoc()) { ?>
        <label>
            <input type="checkbox" name="product_types[]" 
                   value="<?php echo htmlspecialchars($cat['category_name']); ?>"
                   <?php if(in_array($cat['category_name'], $current_product)) echo "checked"; ?>>
            <?php echo htmlspecialchars($cat['category_name']); ?>
        </label>
    <?php } ?>
</div>

<textarea name="description" required><?php echo htmlspecialchars($sme['description']); ?></textarea>

<button type="submit">Update Profile</button>

</form>

</div>
</div>

<script>
function toggle(){
    let type = document.getElementById("type").value;

    document.getElementById("service").style.display =
        (type === "Cultural Service") ? "block" : "none";

    document.getElementById("product").style.display =
        (type === "Cultural Product") ? "block" : "none";
}

window.onload = toggle;
</script>

</body>
</html>