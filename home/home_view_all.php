<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Explore Culture - CultureConnect</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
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

.nav-links {
    display: flex;
    gap: 15px;
    align-items: center;
}

.nav-links a {
    text-decoration: none;
    color: #374151;
    padding: 8px 12px;
    border-radius: 8px;
}

.nav-links a:hover {
    background: #f1f5f9;
}

.btn-login {
    background: #4f8f63;
    color: white !important;
}

/* MAIN */
.container {
    max-width: 1300px;
    margin: 40px auto;
    padding: 0 20px;
}

/* SECTION */
.section {
    margin-bottom: 60px;
}

.section h2 {
    text-align: center;
    margin-bottom: 25px;
    font-size: 30px;
}

/* GRID */
.grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
}

/* CARD */
.card {
    background: white;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: 0.3s;
    text-decoration: none;
    color: inherit;
}

.card:hover {
    transform: translateY(-8px);
}

.card img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.card h4 {
    padding: 15px;
    font-size: 18px;
    text-align: center;
}

/* VIEW BUTTON */
.view-btn {
    display: block;
    text-align: center;
    margin-top: 20px;
}

.view-btn a {
    background: #4f8f63;
    color: white;
    padding: 12px 25px;
    border-radius: 25px;
    text-decoration: none;
}

/* FOOTER */
.footer {
    text-align: center;
    padding: 25px;
    background: #111827;
    color: white;
}

@media(max-width:1000px){
    .grid {grid-template-columns: repeat(2,1fr);}
}

@media(max-width:600px){
    .navbar {flex-direction: column; gap: 10px;}
    .grid {grid-template-columns: 1fr;}
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="logo-section">
        <img src="../assets/logo2.png">
        <h1>CultureConnect</h1>
    </div>

    <div class="nav-links">
        <a href="../index.php">Home</a>
        <a href="view_products.php">Products</a>
        <a href="view_services.php">Services</a>
        <a href="../about.php">About</a>
        <a href="../login.php" class="btn-login">Login</a>
    </div>
</div>

<div class="container">

<!-- SERVICES -->
<div class="section">
    <h2>Explore Cultural Services</h2>

    <div class="grid">

        <a href="art_class.php" class="card">
            <img src="../assets/ArtClass.jpg">
            <h4>Art Classes</h4>
        </a>

        <a href="live_theatre.php" class="card">
            <img src="../assets/Live_Theatre.jpg">
            <h4>Live Theatre</h4>
        </a>

        <a href="guided_tour.php" class="card">
            <img src="../assets/GuidedTours.jpg">
            <h4>Guided Tours</h4>
        </a>

        <a href="museum_gallary.php" class="card">
            <img src="../assets/Museum_Gallery.jpg">
            <h4>Museum Programs</h4>
        </a>
        <a href="photography_video.php" class="card">
            <img src="../assets/Photography.jpg">
            <h4>Photography & Video</h4>
        </a>

    </div>

    <div class="view-btn">
        <a href="view_services.php">View All Available Services →</a>
    </div>
</div>

<!-- PRODUCTS -->
<div class="section">
    <h2>Explore Cultural Products</h2>

    <div class="grid">

        <a href="original_artwork.php" class="card">
            <img src="../assets/OriginalArtwork.jpg">
            <h4>Original Artwork</h4>
        </a>

        <a href="book_magazine.php" class="card">
            <img src="../assets/PublishedBooks.jpg">
            <h4>Books & Magazines</h4>
        </a>

        <a href="handmade_carft.php" class="card">
            <img src="../assets/Handmade.jpg">
            <h4>Handmade Crafts</h4>
        </a>

        <a href="artisan.php" class="card">
            <img src="../assets/Artisan.jpg">
            <h4>Artisan Goods</h4>
        </a>

        

    </div>

    <div class="view-btn">
        <a href="view_products.php">View All Available Products →</a>
    </div>
</div>

</div>

<!-- FOOTER -->
<div class="footer">
    <p>© 2026 CultureConnect | Discover Culture Near You</p>
</div>

</body>
</html>