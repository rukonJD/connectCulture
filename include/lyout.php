<?php
function renderNavbar($active = '') {
?>
<nav class="navbar">
    <div class="logo-section">
        <img src="/php/connectCulture/assets/logo2.png" alt="logo">
        <h1>CultureConnect</h1>
    </div>

    <div class="nav-links">
        <a href="/php/connectCulture/index.php" class="<?= $active=='home'?'active':'' ?>">Home</a>
        <a href="/php/connectCulture/home/view_products.php" class="<?= $active=='products'?'active':'' ?>">Products</a>
        <a href="/php/connectCulture/home/view_services.php" class="<?= $active=='services'?'active':'' ?>">Services</a>
        <a href="/php/connectCulture/about.php" class="<?= $active=='about'?'active':'' ?>">About</a>
    </div>
</nav>
<?php
}

function renderFooter() {
?>
<footer class="footer">
    <p>© <?= date("Y") ?> CultureConnect. All rights reserved.</p>
</footer>
<?php
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>Document</title>
    <style>
        .navbar {
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:12px 40px;
    background:white;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.nav-links a {
    margin:0 10px;
    text-decoration:none;
    color:#24324a;
    padding:8px 12px;
    border-radius:6px;
}

.nav-links a:hover,
.nav-links a.active {
    background:#eef2f7;
}

.footer {
    text-align:center;
    padding:20px;
    margin-top:50px;
    background:#fff;
    box-shadow:0 -2px 10px rgba(@media (max-width: 768px) {
    .navbar {
        flex-direction: column;
        gap: 10px;
    }

    .nav-links {
        display:flex;
        flex-wrap:wrap;
        justify-content:center;
    }

    table {
        font-size:12px;
        overflow-x:auto;
        display:block;
    }

    .cards, .product-grid {
        grid-template-columns:1fr !important;
    }
}0,0,0,0.05);
}


    </style>
</head>
<body>
    
</body>
</html>