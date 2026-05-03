<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['sme_id']) || $_SESSION['user_type'] !== 'sme') {
    header("Location: /php/connectCulture/login.php");
    exit();
}

$sme_id = $_SESSION['sme_id'];

$stmt = $conn->prepare("SELECT company_name, email, phone, area, postal_code, sme_type, service_types, product_types, description, company_photo FROM smes WHERE id = ?");
$stmt->bind_param("i", $sme_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    session_unset();
    session_destroy();
    header("Location: /php/connectCulture/login.php");
    exit();
}

$sme = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>SME Profile - CultureConnect</title>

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
    font-weight:600;
}

/* CONTENT CARD */
.container{
    max-width:900px;
    margin:50px auto;
    padding:0 20px;
}

.card{
    background:white;
    border-radius:18px;
    padding:35px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.profile-header{
    text-align:center;
    margin-bottom:25px;
}

.profile-header img{
    width:90px;
    height:90px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #e5e7eb;
}

.profile-header h2{
    margin-top:10px;
    font-size:26px;
}

/* ROWS */
.row{
    display:flex;
    justify-content:space-between;
    padding:12px 0;
    border-bottom:1px solid #f1f5f9;
    font-size:15px;
}

.label{
    font-weight:600;
    color:#111827;
}

.value{
    color:#4b5563;
    text-align:right;
    max-width:60%;
}

/* DESCRIPTION */
.description{
    margin-top:10px;
    padding:15px;
    background:#f9fafb;
    border-radius:12px;
    border:1px solid #e5e7eb;
    color:#374151;
    line-height:1.6;
}

/* BUTTONS */
.actions{
    display:flex;
    justify-content:center;
    gap:12px;
    margin-top:25px;
    flex-wrap:wrap;
}

.btn{
    padding:10px 16px;
    border-radius:10px;
    text-decoration:none;
    color:white;
    font-size:14px;
    font-weight:600;
}

.back{background:#2563eb;}
.edit{background:#16a34a;}
.logout{background:#dc2626;}

/* RESPONSIVE */
@media(max-width:600px){
    .row{
        flex-direction:column;
        gap:5px;
    }
    .value{
        text-align:left;
        max-width:100%;
    }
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

</div>

<!-- PROFILE -->
<div class="container">

<div class="card">

    <div class="profile-header">

        <?php if (!empty($sme['company_photo'])) { ?>
            <img src="/php/connectCulture/uploads/<?php echo htmlspecialchars($sme['company_photo']); ?>">
        <?php } else { ?>
            <img src="/php/connectCulture/assets/default.png">
        <?php } ?>

        <h2><?php echo htmlspecialchars($sme['company_name']); ?></h2>
    </div>

    <div class="row">
        <div class="label">Email</div>
        <div class="value"><?php echo htmlspecialchars($sme['email']); ?></div>
    </div>

    <div class="row">
        <div class="label">Phone</div>
        <div class="value"><?php echo htmlspecialchars($sme['phone']); ?></div>
    </div>

    <div class="row">
        <div class="label">Area</div>
        <div class="value"><?php echo htmlspecialchars($sme['area']); ?></div>
    </div>

    <div class="row">
        <div class="label">Postal Code</div>
        <div class="value"><?php echo htmlspecialchars($sme['postal_code']); ?></div>
    </div>

    <div class="row">
        <div class="label">SME Type</div>
        <div class="value"><?php echo htmlspecialchars($sme['sme_type'] ?? 'Not set'); ?></div>
    </div>

    <div class="row">
        <div class="label">Service Types</div>
        <div class="value"><?php echo htmlspecialchars($sme['service_types'] ?? 'Not set'); ?></div>
    </div>

    <div class="row">
        <div class="label">Product Types</div>
        <div class="value"><?php echo htmlspecialchars($sme['product_types'] ?? 'Not set'); ?></div>
    </div>

    <div style="margin-top:15px;">
        <div class="label">Description</div>
        <div class="description">
            <?php echo !empty($sme['description']) ? htmlspecialchars($sme['description']) : 'No description added'; ?>
        </div>
    </div>

    <div class="actions">
        <a href="/php/connectCulture/sme/sme_dashboard.php" class="btn back">Back</a>
        <a href="/php/connectCulture/sme/sme_edit_profile.php" class="btn edit">Edit Profile</a>
        <!-- <a href="/php/connectCulture/logout.php" class="btn logout">Logout</a> -->
    </div>

</div>

</div>

</body>
</html>