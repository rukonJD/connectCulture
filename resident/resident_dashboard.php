<?php
session_start();

if (!isset($_SESSION['resident_id']) || $_SESSION['user_type'] !== 'resident') {
    header("Location: /php/connectCulture/login.php");
    exit();
}

require_once '../connect.php';

$id = $_SESSION['resident_id'];

$stmt = $conn->prepare("SELECT full_name, profile_photo FROM residents WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Resident Dashboard - CultureConnect</title>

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

.logo-section img{
    width:45px;
}

.logo-section h1{
    font-size:22px;
}

/* NAV LINKS */
.nav-links{
    display:flex;
    align-items:center;
    gap:18px;
}

.nav-links a{
    text-decoration:none;
    color:#374151;
    padding:8px 12px;
    border-radius:8px;
    transition:0.3s;
}

.nav-links a:hover{
    background:#f1f5f9;
}

/* USER */
.user{
    position:relative;
    display:flex;
    align-items:center;
    gap:10px;
    cursor:pointer;
}

.user img{
    width:42px;
    height:42px;
    border-radius:50%;
    object-fit:cover;
    border:2px solid #e5e7eb;
}

/* DROPDOWN */
.dropdown{
    position:absolute;
    top:55px;
    right:0;
    background:white;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    border-radius:12px;
    width:180px;
    display:none;
    overflow:hidden;
}

.dropdown a{
    display:block;
    padding:12px;
    text-decoration:none;
    color:#333;
}

.dropdown a:hover{
    background:#f3f4f6;
}

.user:hover .dropdown{
    display:block;
}

/* HERO */
.hero{
    text-align:center;
    padding:90px 20px 60px;
    background:linear-gradient(to right,#4f8f63,#6dbb8f);
    color:white;
}

.hero h2{
    font-size:44px;
    margin-bottom:10px;
}

.hero p{
    font-size:16px;
    opacity:0.9;
}

/* DASHBOARD CARDS */
.cards{
    max-width:1000px;
    margin:60px auto;
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:30px;
    padding:0 20px;
}

.card{
    background:white;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    transition:0.3s;
    text-align:center;
    padding:25px;
}

.card:hover{
    transform:translateY(-8px);
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
    border-radius:12px;
}

.card h4{
    margin-top:15px;
    font-size:18px;
    color:#111827;
}

.card p{
    font-size:13px;
    color:#6b7280;
    margin-top:5px;
}

/* ✅ FIX: REMOVE UNDERLINE + CLEAN LOOK */
.card a{
    text-decoration:none;
    color:inherit;
    display:block;
}

.card a:hover h4{
    color:#4f8f63;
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
    .cards{grid-template-columns:1fr;}
}

@media(max-width:600px){
    .navbar{flex-direction:column;gap:10px;}
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

    <div class="logo-section">
        <img src="/php/connectCulture/assets/logo2.png">
        <h1>CultureConnect</h1>
    </div>

    <div class="nav-links">
        <a href="resident_dashboard.php">Home</a>
        <a href="view_services.php">Services</a>
        <a href="view_products.php">Products</a>
        <a href="about.php">About</a>
    </div>

    <div class="user">

        <?php if (!empty($user['profile_photo'])) { ?>
            <img src="/php/connectCulture/uploads/<?php echo htmlspecialchars($user['profile_photo']); ?>">
        <?php } ?>

        <span><?php echo htmlspecialchars($user['full_name']); ?></span>

        <div class="dropdown">
            <a href="/php/connectCulture/resident/resident_profile.php">View Profile</a>
            <a href="/php/connectCulture/resident/resident_edit_profile.php">Edit Profile</a>
            <a href="/php/connectCulture/logout.php">Logout</a>
        </div>

    </div>

</div>

<!-- HERO -->
<div class="hero">
    <h2>Welcome Back 👋</h2>
    <p>Explore cultural services and products in your community</p>
</div>

<!-- CARDS -->
<div class="cards">

    <div class="card">
        <a href="/php/connectCulture/resident/view_services.php">
            <img src="/php/connectCulture/assets/ArtClass.jpg">
            <h4>Explore Services</h4>
            <p>Discover cultural classes & experiences</p>
        </a>
    </div>

    <div class="card">
        <a href="/php/connectCulture/resident/view_products.php">
            <img src="/php/connectCulture/assets/handmade.jpg">
            <h4>Explore Products</h4>
            <p>Buy local handmade cultural items</p>
        </a>
    </div>

</div>

<!-- ABOUT -->
<div style="max-width:1000px;margin:60px auto;padding:0 20px;">

    <div style="background:white;padding:40px;border-radius:18px;box-shadow:0 10px 30px rgba(0,0,0,0.08);text-align:center;">

        <h2 style="font-size:28px;margin-bottom:10px;color:#111827;">
            About CultureConnect
        </h2>

        <p style="color:#6b7280;line-height:1.7;font-size:15px;">
            CultureConnect is a community platform designed to connect residents with local cultural services, 
            creative experiences, and handmade products.
        </p>

    </div>

</div>

<!-- FOOTER -->
<div class="footer">
    <p>© 2026 CultureConnect</p>
</div>

</body>
</html>