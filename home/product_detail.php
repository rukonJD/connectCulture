<?php
session_start();
include '../connect.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: view_products.php");
    exit();
}

$product_id = (int) $_GET['id'];

$stmt = $conn->prepare("
    SELECT p.*, s.company_name, s.area
    FROM sme_products p
    INNER JOIN smes s ON p.sme_id = s.id
    WHERE p.id = ?
");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    echo "Product not found";
    exit();
}

$is_logged_in = isset($_SESSION['resident_id']) && $_SESSION['user_type'] === 'resident';
?>

<!DOCTYPE html>
<html>
<head>
<title>Product Details</title>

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
    background:white;
    padding:14px 50px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
}

.navbar a{
    text-decoration:none;
    font-weight:600;
    color:#4f8f63;
}

/* WRAPPER */
.wrapper{
    max-width:1000px;
    margin:50px auto;
    padding:0 20px;
}

/* MAIN CARD */
.card{
    background:white;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

/* IMAGE */
.card img{
    width:100%;
    height:420px;
    object-fit:cover;
}

/* CONTENT */
.content{
    padding:30px;
}

.title{
    font-size:28px;
    font-weight:600;
    color:#111827;
    margin-bottom:10px;
}

.desc{
    font-size:14px;
    color:#6b7280;
    line-height:1.7;
}

/* PRICE */
.price{
    margin-top:15px;
    font-size:22px;
    font-weight:700;
    color:#16a34a;
}

/* BADGE */
.badge{
    display:inline-block;
    margin-top:12px;
    background:#eef2ff;
    padding:6px 12px;
    border-radius:8px;
    font-size:13px;
    color:#374151;
}

/* BUTTON */
.vote-btn{
    display:inline-block;
    margin-top:20px;
    padding:12px 18px;
    background:#4f8f63;
    color:white;
    text-decoration:none;
    border-radius:10px;
    font-weight:600;
    transition:0.2s;
}

.vote-btn:hover{
    background:#3f6f50;
}

/* LOGIN */
.login-msg{
    margin-top:20px;
    color:#dc2626;
    font-weight:500;
}

/* BACK */
.back{
    display:inline-block;
    margin-top:25px;
    color:#4f8f63;
    text-decoration:none;
    font-weight:500;
}

/* MOBILE */
@media(max-width:768px){
    .card img{
        height:260px;
    }

    .content{
        padding:20px;
    }

    .title{
        font-size:22px;
    }
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div>
        <a href="/php/connectCulture/index.php">CultureConnect</a>
    </div>

    <div>
        <a href="/php/connectCulture/home/view_products.php">← Back to Products</a>
    </div>
</div>

<!-- CONTENT -->
<div class="wrapper">

<div class="card">

<?php if(!empty($product['product_image'])) { ?>
    <img src="/php/connectCulture/uploads/<?php echo $product['product_image']; ?>">
<?php } else { ?>
    <img src="/php/connectCulture/assets/no-image.png">
<?php } ?>

<div class="content">

<div class="title">
    <?php echo htmlspecialchars($product['product_name']); ?>
</div>

<div class="desc">
    <?php echo htmlspecialchars($product['product_details']); ?>
</div>

<div class="price">
    £<?php echo $product['price']; ?>
</div>

<div class="badge">
    <?php echo $product['company_name']; ?> • <?php echo $product['area']; ?>
</div>

<?php if($is_logged_in){ ?>
    <a class="vote-btn" href="/php/connectCulture/vote.php?product_id=<?php echo $product['id']; ?>">
        👍 Vote This Product
    </a>
<?php } else { ?>
    <div class="login-msg">
        Please <a href="/php/connectCulture/login.php">login</a> to vote or interact.
    </div>
<?php } ?>

<a class="back" href="/php/connectCulture/home/view_products.php">
← Back to Products
</a>

</div>

</div>

</div>

</body>
</html>