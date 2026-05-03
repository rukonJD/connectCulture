<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['admin_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: /php/connectCulture/login.php");
    exit();
}

if (!isset($_GET['sme_id']) || !is_numeric($_GET['sme_id'])) {
    die("Invalid SME ID");
}

$sme_id = (int) $_GET['sme_id'];

/* Get SME info */
$stmt = $conn->prepare("SELECT id, company_name, email, area FROM smes WHERE id = ?");
$stmt->bind_param("i", $sme_id);
$stmt->execute();
$sme_result = $stmt->get_result();

if ($sme_result->num_rows !== 1) {
    die("SME not found");
}

$sme = $sme_result->fetch_assoc();

/* Get this SME's products with vote count */
$stmt = $conn->prepare("
    SELECT 
        sme_products.id,
        sme_products.product_name,
        sme_products.price,
        sme_products.product_details,
        sme_products.created_at,
        COUNT(product_votes.id) AS total_votes
    FROM sme_products
    LEFT JOIN product_votes ON sme_products.id = product_votes.product_id
    WHERE sme_products.sme_id = ?
    GROUP BY 
        sme_products.id,
        sme_products.product_name,
        sme_products.price,
        sme_products.product_details,
        sme_products.created_at
    ORDER BY sme_products.id DESC
");
$stmt->bind_param("i", $sme_id);
$stmt->execute();
$products = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>SME Products</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6fa;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 28px;
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
            border-bottom: 1px solid #e9edf3;
        }

        .left-section {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .logo-box {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .logo-box img {
            height: 42px;
            width: auto;
            display: block;
        }

        .title-text {
            font-size: 26px;
            font-weight: 700;
            color: #1f2937;
        }

        .right-section {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .nav-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 18px;
            text-decoration: none;
            border-radius: 10px;
            color: white;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.25s ease;
        }

        .nav-btn:hover {
            opacity: 0.95;
            transform: translateY(-1px);
        }

        .back-btn {
            background: #2563eb;
        }

        .logout-btn {
            background: #dc2626;
        }

        .content {
            max-width: 1250px;
            margin: 35px auto;
            padding: 0 20px 40px;
        }

        .info-card {
            background: white;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.06);
            margin-bottom: 28px;
        }

        .info-card h2 {
            margin: 0 0 18px;
            color: #111827;
            font-size: 30px;
        }

        .info-row {
            margin: 10px 0;
            font-size: 16px;
            color: #374151;
        }

        .label {
            font-weight: 700;
            display: inline-block;
            min-width: 120px;
            color: #111827;
        }

        .section-title {
            margin: 0 0 18px;
            color: #111827;
            font-size: 28px;
            text-align: center;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .product-card {
            background: white;
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(0,0,0,0.10);
        }

        .card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 14px;
        }

        .product-id {
            display: inline-block;
            min-width: 40px;
            text-align: center;
            padding: 6px 10px;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 999px;
            font-weight: 700;
            font-size: 13px;
        }

        .price-tag {
            font-size: 24px;
            font-weight: 700;
            color: #16a34a;
        }

        .product-name {
            margin: 8px 0 12px;
            font-size: 22px;
            color: #111827;
        }

        .product-details {
            color: #4b5563;
            line-height: 1.6;
            margin-bottom: 18px;
            min-height: 88px;
        }

        .meta-row {
            margin: 8px 0;
            font-size: 14px;
            color: #374151;
        }

        .meta-label {
            font-weight: 700;
            color: #111827;
        }

        .vote-badge {
            display: inline-block;
            margin-top: 16px;
            padding: 10px 14px;
            background: #fef3c7;
            color: #92400e;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
        }

        .empty-box {
            background: white;
            border-radius: 20px;
            padding: 35px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.06);
            color: #6b7280;
            font-size: 16px;
        }

        @media (max-width: 1050px) {
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 780px) {
            .topbar {
                flex-direction: column;
                align-items: stretch;
                gap: 14px;
            }

            .left-section,
            .right-section {
                justify-content: center;
            }

            .title-text {
                text-align: center;
                font-size: 22px;
            }

            .product-grid {
                grid-template-columns: 1fr;
            }

            .nav-btn {
                width: 100%;
            }

            .right-section {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="left-section">
        <a href="/php/connectCulture/admin/admin_dashboard" class="logo-box">
            <img src="/php/connectCulture/assets/logo2.png" alt="Logo">
        </a>
        <div class="title-text">SME Products</div>
    </div>

    <div class="right-section">
        <a href="/php/connectCulture/admin/admin_dashboard.php" class="nav-btn back-btn">Back to Dashboard</a>
        <a href="/php/connectCulture/logout.php" class="nav-btn logout-btn">Logout</a>
    </div>
</div>

<div class="content">

    <div class="info-card">
        <h2><?php echo htmlspecialchars($sme['company_name']); ?></h2>
        <div class="info-row">
            <span class="label">Email:</span>
            <?php echo htmlspecialchars($sme['email']); ?>
        </div>
        <div class="info-row">
            <span class="label">Area:</span>
            <?php echo htmlspecialchars($sme['area']); ?>
        </div>
    </div>

    <h2 class="section-title">Products Added by This SME</h2>

    <?php if ($products->num_rows > 0) { ?>
        <div class="product-grid">
            <?php while($row = $products->fetch_assoc()) { ?>
                <div class="product-card">
                    <div class="card-top">
                        <span class="product-id">#<?php echo htmlspecialchars($row['id']); ?></span>
                        <span class="price-tag">£<?php echo htmlspecialchars($row['price']); ?></span>
                    </div>

                    <h3 class="product-name"><?php echo htmlspecialchars($row['product_name']); ?></h3>

                    <div class="product-details">
                        <?php echo htmlspecialchars($row['product_details']); ?>
                    </div>

                    <div class="vote-badge">
                        Votes: <?php echo (int)$row['total_votes']; ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } else { ?>
        <div class="empty-box">
            This SME has not added any products yet.
        </div>
    <?php } ?>

</div>

</body>
</html>