<?php
session_start();
require_once '../connect.php';

if (!isset($_SESSION['resident_id']) || $_SESSION['user_type'] !== 'resident') {
    header("Location: /php/connectCulture/login.php");
    exit();
}

$resident_id = $_SESSION['resident_id'];

$stmt = $conn->prepare("SELECT full_name, email, phone, area, postal_code, profile_photo, created_at FROM residents WHERE id = ?");
$stmt->bind_param("i", $resident_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: /php/connectCulture/login.php");
    exit();
}

$resident = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile - CultureConnect</title>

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

/* NAVBAR (same index style) */
.navbar{
    background:white;
    padding:15px 60px;
    display:flex;
    justify-content:space-between;
    align-items:center;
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

/* NAV ACTION */
.nav-actions a{
    text-decoration:none;
    padding:10px 14px;
    border-radius:8px;
    font-size:14px;
    font-weight:500;
}

.logout{
    background:#ef4444;
    color:white;
}

/* PROFILE WRAPPER */
.wrapper{
    max-width:900px;
    margin:60px auto;
    padding:0 20px;
}

/* CARD */
.card{
    background:white;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    padding:40px;
    text-align:center;
}

/* PROFILE IMAGE */
.profile-img{
    width:110px;
    height:110px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid #e5e7eb;
    margin-bottom:15px;
}

/* NAME */
.card h2{
    font-size:26px;
    margin-bottom:5px;
}

.sub{
    color:#6b7280;
    font-size:14px;
    margin-bottom:25px;
}

/* INFO GRID */
.info{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
    text-align:left;
    margin-top:20px;
}

.box{
    background:#f8fafc;
    padding:15px;
    border-radius:12px;
}

.label{
    font-size:12px;
    color:#6b7280;
}

.value{
    font-size:15px;
    font-weight:500;
    color:#111827;
    margin-top:4px;
}

/* BUTTON */
.back-btn{
    display:inline-block;
    margin-top:30px;
    padding:12px 18px;
    background:#4f8f63;
    color:white;
    text-decoration:none;
    border-radius:10px;
}

/* RESPONSIVE */
@media(max-width:700px){
    .info{grid-template-columns:1fr;}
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

    <div class="nav-actions">
        <a href="/php/connectCulture/resident/resident_dashboard.php">Dashboard</a>
        <a class="logout" href="/php/connectCulture/logout.php">Logout</a>
    </div>

</div>

<!-- PROFILE -->
<div class="wrapper">

<div class="card">

<?php if(!empty($resident['profile_photo'])) { ?>
    <img class="profile-img"
         src="/php/connectCulture/uploads/<?php echo htmlspecialchars($resident['profile_photo']); ?>">
<?php } else { ?>
    <img class="profile-img"
         src="/php/connectCulture/assets/default.png">
<?php } ?>

<h2><?php echo htmlspecialchars($resident['full_name']); ?></h2>
<div class="sub">Resident Member</div>

<div class="info">

    <div class="box">
        <div class="label">Email</div>
        <div class="value"><?php echo htmlspecialchars($resident['email']); ?></div>
    </div>

    <div class="box">
        <div class="label">Phone</div>
        <div class="value"><?php echo htmlspecialchars($resident['phone']); ?></div>
    </div>

    <div class="box">
        <div class="label">Area</div>
        <div class="value"><?php echo htmlspecialchars($resident['area']); ?></div>
    </div>

    <div class="box">
        <div class="label">Postal Code</div>
        <div class="value"><?php echo htmlspecialchars($resident['postal_code']); ?></div>
    </div>

</div>

<a href="/php/connectCulture/resident/resident_dashboard.php" class="back-btn">
    Back to Dashboard
</a>

</div>

</div>

</body>
</html>