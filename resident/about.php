<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>About - CultureConnect</title>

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

/* NAVBAR (UPDATED) */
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

.logo{
    font-size:22px;
    font-weight:600;
    color:#111827;
}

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
    font-size:14px;
    transition:0.3s;
}

.nav-links a:hover{
    background:#f1f5f9;
}

.btn-login{
    background:#4f8f63;
    color:white !important;
}

/* HERO */
.hero{
    text-align:center;
    padding:80px 20px 50px;
    background:linear-gradient(to right,#4f8f63,#6dbb8f);
    color:white;
}

.hero h1{
    font-size:40px;
}

.hero p{
    margin-top:10px;
    font-size:16px;
    opacity:0.9;
}

/* CONTENT */
.container{
    max-width:1000px;
    margin:50px auto;
    padding:0 20px;
}

.section{
    background:white;
    padding:30px;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,0.06);
    margin-bottom:25px;
}

.section h2{
    margin-bottom:10px;
    color:#111827;
}

.section p{
    color:#6b7280;
    line-height:1.7;
}

/* FOOTER */
.footer{
    text-align:center;
    padding:25px;
    background:#111827;
    color:white;
    margin-top:40px;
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

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo">CultureConnect</div>

    <div class="nav-links">
        <a href="resident_dashboard.php">Home</a>
        <a href="view_products.php">Products</a>
        <a href="view_services.php">Services</a>
        <a href="about.php">About</a>

        <?php if(isset($_SESSION['resident_id']) || isset($_SESSION['sme_id'])) { ?>
            <a href="../logout.php" class="btn-login">Logout</a>
        <?php } else { ?>
            <a href="../login.php" class="btn-login">Login</a>
        <?php } ?>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <h1>About CultureConnect</h1>
    <p>Connecting communities through culture, creativity, and local businesses</p>
</div>

<!-- CONTENT -->
<div class="container">

<div class="section">
    <h2>Our Mission</h2>
    <p>
        CultureConnect aims to support local SMEs by providing a platform to showcase cultural services and products. 
        We connect residents with unique experiences and handmade goods from their own communities.
    </p>
</div>

<div class="section">
    <h2>What We Offer</h2>
    <p>
        From art classes and cultural workshops to handmade crafts and artisan products, CultureConnect helps you 
        discover and engage with local culture like never before.
    </p>
</div>

<div class="section">
    <h2>Why Choose Us</h2>
    <p>
        We focus on community growth, cultural preservation, and supporting small businesses. 
        Our platform ensures visibility, engagement, and growth opportunities for SMEs.
    </p>
</div>

</div>

<!-- FOOTER -->
<div class="footer">
    © 2026 CultureConnect | Connecting Culture & Community
</div>

</body>
</html>