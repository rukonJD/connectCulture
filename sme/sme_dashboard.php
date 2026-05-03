<?php
session_start();
require_once '../connect.php';

if (!isset($_SESSION['sme_id']) || $_SESSION['user_type'] !== 'sme') {
    header("Location: /php/connectCulture/login.php");
    exit();
}

$sme_id = $_SESSION['sme_id'];

$stmt = $conn->prepare("SELECT company_name, company_photo FROM smes WHERE id=?");
$stmt->bind_param("i", $sme_id);
$stmt->execute();
$sme = $stmt->get_result()->fetch_assoc();

/* =======================
   BUSINESS STATS (REAL)
======================= */
$service_count = $conn->query("SELECT COUNT(*) AS c FROM sme_services WHERE sme_id=$sme_id")->fetch_assoc()['c'];

$product_count = $conn->query("SELECT COUNT(*) AS c FROM sme_products WHERE sme_id=$sme_id")->fetch_assoc()['c'];

$engagement_count = $conn->query("
    SELECT COUNT(*) AS c
    FROM product_votes pv
    JOIN sme_products p ON pv.product_id = p.id
    WHERE p.sme_id=$sme_id
")->fetch_assoc()['c'];
?>

<!DOCTYPE html>
<html>
<head>
<title>SME Dashboard - CultureConnect</title>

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
    position:sticky;
    top:0;
    z-index:1000;
    background:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 60px;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
}

.logo-section{
    display:flex;
    align-items:center;
    gap:10px;
}

.logo-section img{width:45px;}

.logo-section h1{font-size:22px;}

.nav-links{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
}

.nav-links a{
    text-decoration:none;
    color:#374151;
    padding:8px 12px;
    border-radius:8px;
    transition:0.3s;
    font-size:14px;
}

.nav-links a:hover{
    background:#f1f5f9;
}

.user{
    display:flex;
    align-items:center;
    gap:10px;
    position:relative;
}

.user img{
    width:42px;
    height:42px;
    border-radius:50%;
    object-fit:cover;
    border:2px solid #e5e7eb;
}

.dropdown{
    position:absolute;
    top:30px;
    right:0;
    background:white;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    border-radius:12px;
    width:180px;
    display:none;
}

.dropdown a{
    display:block;
    padding:12px;
    text-decoration:none;
    color:#333;
}

.user:hover .dropdown{
    display:block;
}

/* HERO */
.hero{
    text-align:center;
    padding:80px 20px 50px;
    background:linear-gradient(to right,#4f8f63,#6dbb8f);
    color:white;
}

.hero h2{font-size:40px;}

.hero p{
    font-size:15px;
    opacity:0.9;
    margin-top:8px;
}

/* STATS */
.stats{
    max-width:1000px;
    margin:40px auto;
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
    padding:0 20px;
}

.stat-box{
    background:white;
    padding:20px;
    border-radius:16px;
    text-align:center;
    box-shadow:0 10px 20px rgba(0,0,0,0.06);
    transition:0.3s;
}

.stat-box:hover{
    transform:translateY(-5px);
}

.stat-box h3{
    color:#4f8f63;
    font-size:28px;
}

/* CARDS */
.cards{
    max-width:1000px;
    margin:40px auto;
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:25px;
    padding:0 20px;
}

.card{
    background:white;
    padding:30px;
    border-radius:18px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.06);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-6px);
}

.card h4{
    margin-top:10px;
}

/* ABOUT */
.about{
    max-width:1000px;
    margin:60px auto;
    padding:0 20px;
}

.about-box{
    background:white;
    padding:40px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    text-align:center;
}

.about-box h2{
    margin-bottom:10px;
}

.about-box p{
    color:#6b7280;
    line-height:1.7;
    font-size:15px;
}

/* FOOTER */
.footer{
    text-align:center;
    padding:30px;
    background:#111827;
    color:white;
    margin-top:60px;
}

/* RESPONSIVE */
@media(max-width:900px){
    .cards,.stats{grid-template-columns:1fr;}
    .navbar{flex-direction:column;gap:10px;}
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

    <div class="logo-section">
        <img src="/php/connectCulture/assets/logo2.png">
        <h1>CultureConnect SME</h1>
    </div>

    <div class="nav-links">
        <a href="/php/connectCulture/index.php">Home</a>
        <a href="/php/connectCulture/sme/my_services.php">My Services</a>
        <a href="/php/connectCulture/sme/my_product.php">My Products</a>
        <a href="/php/connectCulture/sme/add_service.php">Add Service</a>
        <a href="/php/connectCulture/sme/add_product.php">Add Product</a>
    </div>

    <div class="user">

        <?php if (!empty($sme['company_photo'])) { ?>
            <img src="/php/connectCulture/uploads/<?php echo htmlspecialchars($sme['company_photo']); ?>">
        <?php } ?>

        <span><?php echo htmlspecialchars($sme['company_name']); ?></span>

        <div class="dropdown">
            <a href="/php/connectCulture/sme/sme_profile.php">Profile</a>
            <a href="/php/connectCulture/sme/sme_edit_profile.php">Edit Profile</a>
            <a href="/php/connectCulture/logout.php">Logout</a>
        </div>

    </div>

</div>

<!-- HERO -->
<div class="hero">
    <h2>Business Dashboard</h2>
    <p>Manage your cultural services & products efficiently</p>
</div>

<!-- STATS (UPDATED WITH REAL DATA + PATHS) -->
<div class="stats">

    <a href="/php/connectCulture/sme/my_services.php" style="text-decoration:none;color:inherit;">
    <div class="stat-box">
        <h3><?php echo $service_count; ?></h3>
        <p>My Services</p>
    </div>
    </a>

    <a href="/php/connectCulture/sme/my_product.php" style="text-decoration:none;color:inherit;">
    <div class="stat-box">
        <h3><?php echo $product_count; ?></h3>
        <p>My Products</p>
    </div>
    </a>

    <a href="/php/connectCulture/sme/my_product.php" style="text-decoration:none;color:inherit;">
    <div class="stat-box">
        <h3><?php echo $engagement_count; ?></h3>
        <p>Engagement</p>
    </div>
    </a>

</div>

<!-- ACTION CARDS -->
<div class="cards">

    <a href="/php/connectCulture/sme/add_service.php" style="text-decoration:none;color:inherit;">
    <div class="card">
        <h4>➕ Add New Service</h4>
        <p>Create cultural experiences</p>
    </div>
    </a>

    <a href="/php/connectCulture/sme/add_product.php" style="text-decoration:none;color:inherit;">
    <div class="card">
        <h4>📦 Add Product</h4>
        <p>Sell handmade items</p>
    </div>
    </a>

</div>

<!-- ABOUT -->
<div class="about">

    <div class="about-box">

        <h2>About SME Portal</h2>

        <p>
            The CultureConnect SME Portal helps businesses showcase cultural services and products,
            connect with residents, and grow their visibility in the community-driven marketplace.
        </p>

    </div>

</div>

<!-- FOOTER -->
<div class="footer">
    © 2026 CultureConnect | SME Business Portal
</div>

</body>
</html>