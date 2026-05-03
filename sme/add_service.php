<?php
session_start();
require_once '../connect.php';

if (!isset($_SESSION['sme_id']) || $_SESSION['user_type'] !== 'sme') {
    header("Location: /php/connectCulture/login.php");
    exit();
}

$message = "";
$sme_id = $_SESSION['sme_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $service_name = trim($_POST['service_name']);
    $price = trim($_POST['price']);
    $service_details = trim($_POST['service_details']);
    $category = $_POST['category'];

    $image_name = "";

    if (empty($service_name) || empty($price) || empty($service_details)) {
        $message = "All fields are required.";
    } elseif (!is_numeric($price) || $price <= 0) {
        $message = "Enter valid price.";
    } else {

        if (!empty($_FILES['service_image']['name'])) {
            $image_name = time() . "_" . basename($_FILES['service_image']['name']);
            move_uploaded_file($_FILES['service_image']['tmp_name'], "../uploads/" . $image_name);
        }

        $stmt = $conn->prepare("
            INSERT INTO sme_services 
            (sme_id, service_name, price, service_details, category, service_image)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param("isdsss", $sme_id, $service_name, $price, $service_details, $category, $image_name);

        if ($stmt->execute()) {
            $message = "Service added successfully 🎉";
        } else {
            $message = "Error occurred.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Service</title>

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

.back{ background:#2563eb; }
.logout{ background:#dc2626; }

/* CONTAINER */
.container{
    max-width:750px;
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
    color:#111827;
}

/* FORM */
label{
    font-weight:600;
    font-size:14px;
    color:#374151;
}

input, textarea, select{
    width:100%;
    padding:12px;
    margin:8px 0 16px;
    border-radius:10px;
    border:1px solid #ddd;
    font-size:14px;
}

textarea{
    min-height:120px;
    resize:none;
}

input:focus, textarea:focus, select:focus{
    border-color:#16a34a;
    outline:none;
}

/* BUTTON */
button{
    width:100%;
    padding:14px;
    background:#16a34a;
    border:none;
    border-radius:10px;
    color:white;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#15803d;
}

/* MESSAGE */
.msg{
    text-align:center;
    margin-bottom:10px;
    font-weight:600;
    color:green;
}

/* FILE INPUT */
input[type="file"]{
    padding:10px;
    background:#f9fafb;
}

</style>

</head>
<body>

<!-- NAVBAR -->
<div class="navbar">

    <div>
        <b>CultureConnect SME</b>
    </div>

    <div>
        <a href="/php/connectCulture/sme/sme_dashboard.php" class="back">Dashboard</a>
        <a href="/php/connectCulture/logout.php" class="logout">Logout</a>
    </div>

</div>

<!-- FORM -->
<div class="container">

<div class="card">

<h2>Add Service</h2>

<?php if (!empty($message)) { ?>
    <div class="msg"><?php echo htmlspecialchars($message); ?></div>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

<label>Service Name</label>
<input type="text" name="service_name" required>

<label>Category</label>
<select name="category">
    <option>Art Classes</option>
    <option>Music Lessons</option>
    <option>Theatre</option>
    <option>Photography</option>
    <option>Design</option>
</select>

<label>Price</label>
<input type="number" name="price" required>

<label>Service Details</label>
<textarea name="service_details" required></textarea>

<label>Upload Image</label>
<input type="file" name="service_image">

<button type="submit">Add Service</button>

</form>

</div>

</div>
<div style="text-align:center;padding:25px;color:#6b7280;font-size:13px;margin-top:40px;">
    © 2026 CultureConnect SME Portal • Manage your business easily
</div>

</body>
</html>