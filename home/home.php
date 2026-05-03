<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CultureConnect - Home</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: linear-gradient(to bottom, #f7fbfc, #eef7f5);
            color: #1f2a44;
        }

        .navbar {
            width: 100%;
            background: #ffffff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 60px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .logo-section img {
            width: 54px;
            height: 54px;
            object-fit: contain;
        }

        .logo-section h1 {
            font-size: 28px;
            color: #24324a;
            font-weight: 700;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .nav-links a {
            text-decoration: none;
            font-size: 18px;
            color: #24324a;
            padding: 12px 18px;
            border-radius: 10px;
            transition: 0.3s;
        }

        .nav-links a:hover {
            background: #f2f4f7;
        }

        .btn-login {
            background: #4f8f63;
            color: white !important;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #417652 !important;
        }

        .offerings-section {
            max-width: 1400px;
            margin: 35px auto 70px;
            background: rgba(255,255,255,0.92);
            border-radius: 24px;
            padding: 50px 40px 60px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
        }

        .section-title {
            text-align: center;
            font-size: 36px;
            color: #2e3553;
            font-weight: 700;
            margin-bottom: 35px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            width: 100%;
        }

        .card {
            background: #ffffff;
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.06);
            text-align: center;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 260px;
            object-fit: cover;
            border-radius: 16px;
            margin-bottom: 20px;
            display: block;
        }

        .card h4 {
            font-size: 28px;
            color: #2e3553;
            font-weight: 700;
            line-height: 1.3;
        }

        .view-all-wrap {
            text-align: center;
            margin-top: 45px;
        }

        .view-all-btn {
            display: inline-block;
            text-decoration: none;
            background: #f8fafc;
            color: #2e3553;
            padding: 16px 38px;
            border-radius: 30px;
            font-size: 22px;
            font-weight: 500;
            border: 1px solid #e5e7eb;
            transition: 0.3s;
        }

        .view-all-btn:hover {
            background: #edf2f7;
        }

        @media (max-width: 1100px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 18px;
                padding: 20px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .card img {
                height: 220px;
            }

            .card h4 {
                font-size: 24px;
            }

            .section-title {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="logo-section">
            <img src="../assets/logo2.png" alt="CultureConnect Logo">
            <h1>CultureConnect</h1>
        </div>

        <div class="nav-links">
            <a href="view_products.php">Browse</a>
            <a href="about.php">About Us</a>
            <a href="../index.php" class="btn-login">Login/Register</a>
        </div>
    </nav>

    <section class="offerings-section">
        <h2 class="section-title">Cultural Services &amp; Products</h2>

        <div class="cards">
            <div class="card">
                <a href="art_class.php">
                    <img src="../assets/ArtClass.jpg" alt="Art Classes">
                    <h4>Art Classes</h4>
                </a>
            </div>

            <div class="card">
                    <a href="live_theatre.php">
                        <img src="../assets/Live_Theatre.jpg" alt="Live Theatre Performance">
                        <h4>Live Theatre Performance</h4>
                    </a>
            </div>

            <div class="card">
                <img src="../assets/handmade.jpg" alt="Handmade Crafts">
                <h4>Handmade Crafts</h4>
            </div>
        </div>

        <div class="view-all-wrap">
            <a href="home_view_all.php" class="view-all-btn">View All →</a>
        </div>
    </section>

</body>
</html>