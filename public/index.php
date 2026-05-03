<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CultureConnect - Home</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

/* ===== YOUR FULL CSS (UNCHANGED) ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #f8fafc;
    color: #1f2937;
}

/* NAVBAR */
.navbar {
    position: sticky;
    top: 0;
    z-index: 1000;
    background: white;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 60px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
}

.logo-section {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo-section img {
    width: 45px;
}

.logo-section h1 {
    font-size: 22px;
    font-weight: 600;
}

/* NAV LINKS */
.nav-links {
    display: flex;
    align-items: center;
    gap: 18px;
}

.nav-links a {
    text-decoration: none;
    font-size: 15px;
    color: #374151;
    padding: 8px 12px;
    border-radius: 8px;
    transition: 0.3s;
}

.nav-links a:hover {
    background: #f1f5f9;
}

/* DROPDOWN */
.dropdown {
    position: relative;
}

.dropdown-content {
    display: none;
    position: absolute;
    top: 38px;
    background: white;
    min-width: 170px;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.dropdown-content a {
    display: block;
    padding: 10px;
}

.dropdown:hover .dropdown-content {
    display: block;
}

/* SEARCH */
.nav-search input {
    padding: 7px 10px;
    border-radius: 20px;
    border: 1px solid #ddd;
    outline: none;
}

.nav-search button {
    border: none;
    background: #4f8f63;
    color: white;
    padding: 7px 10px;
    border-radius: 50%;
    cursor: pointer;
}

/* LOGIN */
.btn-login {
    background: #4f8f63;
    color: white !important;
    font-weight: 500;
}

/* HERO */
.hero {
    text-align: center;
    padding: 90px 20px 60px;
    background: linear-gradient(to right, #4f8f63, #6dbb8f);
    color: white;
}

.hero h2 {
    font-size: 42px;
    margin-bottom: 10px;
}

.hero p {
    font-size: 16px;
    opacity: 0.9;
}

.hero a {
    display: inline-block;
    margin-top: 20px;
    background: white;
    color: #4f8f63;
    padding: 12px 26px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 600;
}

/* CARDS */
.cards {
    max-width: 1200px;
    margin: 50px auto;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
    padding: 0 20px;
}

.card {
    background: white;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-8px);
}

.card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.card h4 {
    padding: 18px;
    font-size: 20px;
}

.card a {
    text-decoration: none;
    color: inherit;
    display: block;
}

.card:hover h4 {
    color: #4f8f63;
}

/* VIEW ALL */
.view-all {
    text-align: center;
    margin-bottom: 60px;
}

.view-all a {
    background: #4f8f63;
    color: white;
    padding: 14px 30px;
    border-radius: 30px;
    text-decoration: none;
}

/* ABOUT */
.about-section {
    background: white;
    padding: 80px 20px;
    text-align: center;
    margin-top: 40px;
}

.about-content {
    max-width: 700px;
    margin: auto;
}

.about-content h2 {
    font-size: 32px;
    margin-bottom: 15px;
}

.about-content p {
    color: #6b7280;
    font-size: 15px;
    line-height: 1.6;
}

.about-btn {
    display: inline-block;
    margin-top: 20px;
    background: #4f8f63;
    color: white;
    padding: 12px 24px;
    border-radius: 8px;
    text-decoration: none;
}

/* FOOTER */
.footer {
    text-align: center;
    padding: 30px;
    background: #111827;
    color: white;
}

/* RESPONSIVE */
@media(max-width:900px){
    .cards {grid-template-columns: 1fr 1fr;}
}

@media(max-width:600px){
    .navbar {flex-direction: column; gap: 10px;}
    .cards {grid-template-columns: 1fr;}
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

    <div class="logo-section">
        <img src="assets/logo2.png">
        <h1>CultureConnect</h1>
    </div>

    <div class="nav-links">

        <a href="index.php">Home</a>

        <div class="dropdown">
            <a href="#">Browse ▾</a>
            <div class="dropdown-content">
                <a href="home/view_products.php">Products</a>
                <a href="home/view_services.php">Services</a>
            </div>
        </div>

        <a href="about.php">About</a>

        <!-- ✅ FIXED SEARCH -->
        <form class="nav-search" action="home/view_products.php" method="GET" onsubmit="return checkSearch()">
            <input type="text" id="searchInput" name="search" placeholder="Search products...">
            <button type="submit">🔍</button>
        </form>

        <?php if(isset($_SESSION['resident_id']) || isset($_SESSION['sme_id'])) { ?>
            <a href="logout.php" class="btn-login">Logout</a>
        <?php } else { ?>
            <a href="login.php" class="btn-login">Login</a>
        <?php } ?>

    </div>
</div>

<!-- HERO -->
<div class="hero">
    <h2>Discover Local Culture</h2>
    <p>Explore services, products, and creative communities around you</p>
    <a href="home/view_services.php">Browse Services</a>
</div>

<!-- CARDS -->
<div class="cards">

    <div class="card">
        <a href="home/view_services.php">
            <img src="assets/service.jpeg">
            <h4>Creative Services</h4>
        </a>
    </div>

    <div class="card">
        <a href="home/view_products.php">
            <img src="assets/handmade.jpg">
            <h4>Local Products</h4>
        </a>
    </div>

    <div class="card">
        <a href="login.php">
            <img src="assets/voting.jpeg">
            <h4>Community Voting</h4>
        </a>
    </div>

</div>

<div class="view-all">
    <a href="home/home_view_all.php">Explore Everything →</a>
</div>

<!-- ABOUT -->
<div class="about-section">
    <div class="about-content">
        <h2>About CultureConnect</h2>
        <p>
            CultureConnect connects communities with local cultural services, 
            creative products, and talented individuals. 
            Discover, support, and engage with your local culture.
        </p>

        <a href="about.php" class="about-btn">Learn More</a>
    </div>
</div>

<!-- FOOTER -->
<div class="footer">
    <p>© 2026 CultureConnect | Connecting Communities Through Culture</p>
</div>

<!-- ✅ SEARCH SCRIPT -->
<script>
function checkSearch() {
    let value = document.getElementById("searchInput").value.trim();

    if (value === "") {
        alert("Please write something to search!");
        return false;
    }

    return true;
}
</script>

</body>
</html>