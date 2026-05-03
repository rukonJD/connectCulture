<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books & Magazines - CultureConnect</title>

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
            gap: 18px;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            font-size: 17px;
            color: #24324a;
            padding: 10px 16px;
            border-radius: 10px;
            transition: 0.3s;
        }

        .nav-links a:hover {
            background: #f2f4f7;
        }

        .btn-login {
            background: #4f8f63;
            color: #fff !important;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #417652 !important;
        }

        .page-wrapper {
            max-width: 1200px;
            margin: 40px auto 70px;
            padding: 0 20px;
        }

        .hero-card {
            background: #ffffff;
            border-radius: 26px;
            box-shadow: 0 12px 32px rgba(0,0,0,0.07);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            margin-bottom: 30px;
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            min-height: 420px;
            object-fit: cover;
            display: block;
        }

        .hero-content {
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .tag {
            display: inline-block;
            background: #eaf4ff;
            color: #2563eb;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 18px;
            width: fit-content;
        }

        .hero-content h2 {
            font-size: 42px;
            color: #24324a;
            margin-bottom: 16px;
            line-height: 1.2;
        }

        .hero-content p {
            font-size: 18px;
            color: #5b667a;
            line-height: 1.7;
            margin-bottom: 24px;
            text-align: left;
        }

        .hero-buttons {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .hero-buttons a {
            text-decoration: none;
            padding: 14px 22px;
            border-radius: 12px;
            font-weight: 700;
            transition: 0.3s;
        }

        .primary-btn {
            background: #2563eb;
            color: #fff;
        }

        .primary-btn:hover {
            background: #1d4ed8;
        }

        .secondary-btn {
            background: #f8fafc;
            color: #24324a;
            border: 1px solid #dbe3ea;
        }

        .secondary-btn:hover {
            background: #eef2f7;
        }

        .section-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .info-card {
            background: #ffffff;
            border-radius: 22px;
            padding: 28px;
            box-shadow: 0 10px 26px rgba(0,0,0,0.06);
        }

        .info-card h3 {
            font-size: 24px;
            color: #24324a;
            margin-bottom: 18px;
        }

        .info-card p {
            font-size: 16px;
            line-height: 1.7;
            color: #5b667a;
            text-align: left;
        }

        .info-card ul {
            padding-left: 20px;
        }

        .info-card li {
            margin-bottom: 12px;
            color: #4b5563;
            line-height: 1.6;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .highlight-boxes {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-top: 10px;
        }

        .highlight {
            background: #f8fbff;
            border: 1px solid #e3ecf7;
            border-radius: 18px;
            padding: 20px;
            text-align: center;
        }

        .highlight h4 {
            font-size: 18px;
            color: #24324a;
            margin-bottom: 8px;
        }

        .highlight p {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.5;
            text-align: center;
        }

        .back-wrap {
            text-align: center;
            margin-top: 35px;
        }

        .back-btn {
            display: inline-block;
            text-decoration: none;
            background: #24324a;
            color: #fff;
            padding: 14px 28px;
            border-radius: 14px;
            font-weight: 700;
            transition: 0.3s;
        }

        .back-btn:hover {
            background: #1a2438;
        }

        @media (max-width: 1000px) {
            .hero-card {
                grid-template-columns: 1fr;
            }

            .section-grid {
                grid-template-columns: 1fr;
            }

            .highlight-boxes {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 16px;
                padding: 20px;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero-content {
                padding: 28px;
            }

            .hero-content h2 {
                font-size: 32px;
            }

            .hero-content p {
                font-size: 16px;
            }

            .info-card {
                padding: 22px;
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
        <a href="../index.php">Home</a>
        <a href="../about.php">About Us</a>
        <a href="../index.php" class="btn-login">Login/Register</a>
    </div>
</nav>

<div class="page-wrapper">

    <div class="hero-card">
        <div class="hero-image">
            <img src="../assets/PublishedBooks.jpg" alt="Books and Magazines">
        </div>

        <div class="hero-content">
            <span class="tag">Cultural Product</span>
            <h2>Books & Magazines</h2>
            <p>
                Books and magazines provide knowledge, stories, and cultural insights.
                They support local writers, publishers, and creative communities by sharing ideas,
                literature, and artistic expression with readers.
            </p>

            <div class="hero-buttons">
                <a href="home_view_all.php" class="secondary-btn">View All Services</a>
            </div>
        </div>
    </div>

    <div class="section-grid">

        <div class="info-card">
            <h3>About This Service</h3>
            <p>
                Books & Magazines on CultureConnect connect residents with local authors,
                publishers, and reading communities. This includes novels, educational books,
                cultural magazines, and creative publications that reflect local and global perspectives.
            </p>
        </div>

        <div class="info-card">
            <h3>Who Can Join</h3>
            <ul>
                <li>Students and researchers</li>
                <li>Book lovers and readers</li>
                <li>Writers and authors</li>
                <li>Creative publishers</li>
                <li>Anyone interested in knowledge and storytelling</li>
            </ul>
        </div>

        <div class="info-card">
            <h3>What You Will Experience</h3>
            <ul>
                <li>Reading books and magazines</li>
                <li>Discovering local authors</li>
                <li>Exploring cultural and educational content</li>
                <li>Participating in reading events</li>
                <li>Access to different genres and topics</li>
            </ul>
        </div>

        <div class="info-card">
            <h3>Available Types</h3>
            <ul>
                <li>Novels and Fiction</li>
                <li>Educational Books</li>
                <li>Cultural Magazines</li>
                <li>Art and Design Publications</li>
                <li>Children’s Books</li>
                <li>Local Publications</li>
            </ul>
        </div>

        <div class="info-card full-width">
            <h3>Key Benefits</h3>
            <div class="highlight-boxes">
                <div class="highlight">
                    <h4>Gain Knowledge</h4>
                    <p>Learn new ideas, concepts, and cultural insights.</p>
                </div>

                <div class="highlight">
                    <h4>Inspire Creativity</h4>
                    <p>Books and magazines stimulate imagination and creativity.</p>
                </div>

                <div class="highlight">
                    <h4>Support Writers</h4>
                    <p>Encourage local authors and publishing communities.</p>
                </div>
            </div>
        </div>

        <div class="info-card">
            <h3>Example Activities</h3>
            <ul>
                <li>Book reading sessions</li>
                <li>Literature discussions</li>
                <li>Author meet-ups</li>
                <li>Magazine subscriptions</li>
                <li>Creative writing events</li>
            </ul>
        </div>

        <div class="info-card">
            <h3>Schedule & Format</h3>
            <ul>
                <li>Available anytime (online/offline)</li>
                <li>Weekly reading sessions</li>
                <li>Monthly literary events</li>
                <li>Library and community centre access</li>
            </ul>
        </div>

    </div>

    <div class="back-wrap">
        <a href="../index.php" class="back-btn">← Back to Home</a>
    </div>

</div>

</body>
</html>