<?php
session_start();
include '../connect.php';

/* ✅ FIX: session check MUST be first */
if (!isset($_SESSION['admin_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: /php/connectCulture/login.php");
    exit();
}

/* Safe session values */
$admin_name  = $_SESSION['admin_name'] ?? 'Admin';
$admin_email = $_SESSION['admin_email'] ?? 'Not Available';

/* DATA */
$products = $conn->query("
    SELECT 
        sme_products.id,
        sme_products.product_name,
        sme_products.price,
        sme_products.product_details,
        smes.company_name,
        smes.area
    FROM sme_products
    INNER JOIN smes ON sme_products.sme_id = smes.id
    ORDER BY sme_products.id DESC
");

$residents = $conn->query("SELECT id, full_name, email, phone, area, postal_code FROM residents ORDER BY id DESC");

$smes = $conn->query("SELECT id, company_name, email, phone, area, postal_code, sme_type, service_types, product_types, description FROM smes ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<style>
*{
    box-sizing:border-box;
}

body{
    margin:0;
    font-family:Arial;
    background:#f4f6fa;
}

/* TOPBAR */
.topbar{
    position:sticky;
    top:0;
    z-index:1000;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:14px 28px;
    background:#c5e5f0;
    box-shadow:0 4px 18px rgba(0,0,0,0.08);
}

.left-section{
    display:flex;
    align-items:center;
    gap:12px;
    flex-wrap:wrap;
}

.logo-box img{
    height:42px;
}

.welcome-text{
    font-size:22px;
    font-weight:700;
}

/* BUTTONS */
.nav-btn{
    padding:10px 16px;
    border-radius:8px;
    text-decoration:none;
    color:white;
    font-weight:600;
    background:#318fdd;
}

.nav-btnl{
    padding:10px 16px;
    border-radius:8px;
    text-decoration:none;
    color:white;
    font-weight:600;
    background:#dc2626;
}

/* SECTIONS */
.section{
    max-width:1200px;
    margin:25px auto;
    padding:0 20px;
}

.section-card{
    background:white;
    padding:20px;
    border-radius:16px;
    box-shadow:0 10px 25px rgba(0,0,0,0.06);
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:900px;
}

th,td{
    border:1px solid #ddd;
    padding:10px;
    text-align:left;
}

th{
    background:#f0f3f8;
}

/* BUTTONS */
.edit-btn{
    background:#16a34a;
    padding:6px 10px;
    color:white;
    border-radius:6px;
    text-decoration:none;
}

.delete-btn{
    background:#dc2626;
    padding:6px 10px;
    color:white;
    border-radius:6px;
    text-decoration:none;
}

/* MOBILE */
@media(max-width:900px){
    .topbar{
        flex-direction:column;
        gap:10px;
    }
}
</style>
</head>

<body>

<!-- TOPBAR -->
<div class="topbar">

    <div class="left-section">

        <a href="/php/connectCulture/admin/admin_dashboard.php" class="logo-box">
            <img src="/php/connectCulture/assets/logo2.png">
        </a>

        <div class="welcome-text">
            Welcome, <?php echo htmlspecialchars($admin_name); ?> 👋
        </div>

        <a href="/php/connectCulture/resident/resident_registration.php" class="nav-btn">Add Resident</a>
        <a href="/php/connectCulture/sme/sme_registration.php" class="nav-btn">Add SME</a>
        <a href="/php/connectCulture/admin/manage_areas.php" class="nav-btn">Add Area</a>
        <a href="/php/connectCulture/admin/admin_report.php" class="nav-btn">Report</a>
        <a href="/php/connectCulture/admin/export_csv.php" class="nav-btn">
    Export CSV
</a>
        <a href="/php/connectCulture/admin/chart_dashboard.php" class="nav-btn">Analytics</a>

    </div>

    <a href="/php/connectCulture/logout.php" class="nav-btnl">Logout</a>

</div>

<!-- ADMIN INFO -->
<div class="section">
    <div class="section-card">
        <h2>Admin Dashboard</h2>
        <p><b>Role:</b> Admin</p>
        <p><b>Email:</b> <?php echo htmlspecialchars($admin_email); ?></p>
    </div>
</div>

<!-- RESIDENTS -->
<div class="section">
<div class="section-card">
<h3>All Residents</h3>

<table>
<tr>
<th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Area</th><th>Action</th>
</tr>

<?php while($r = $residents->fetch_assoc()){ ?>
<tr>
<td><?php echo $r['id']; ?></td>
<td><?php echo $r['full_name']; ?></td>
<td><?php echo $r['email']; ?></td>
<td><?php echo $r['phone']; ?></td>
<td><?php echo $r['area']; ?></td>
<td>
    <a class="edit-btn" href="/php/connectCulture/admin/edit_resident.php?id=<?php echo $r['id']; ?>">
        Edit
    </a>

    <a class="delete-btn" 
       href="/php/connectCulture/admin/delete_resident.php?id=<?php echo $r['id']; ?>" 
       onclick="return confirm('Are you sure you want to delete this resident?');">
        Delete
    </a>
</td>
</tr>
<?php } ?>

</table>
</div>
</div>

<!-- SMES -->
<div class="section">
<div class="section-card">
<h3>All SMEs</h3>

<table>
<tr>
<th>ID</th><th>Company</th><th>Email</th><th>Area</th><th>Type</th><th>Action</th>
</tr>

<?php while($s = $smes->fetch_assoc()){ ?>
<tr>
<td><?php echo $s['id']; ?></td>
<td><?php echo $s['company_name']; ?></td>
<td><?php echo $s['email']; ?></td>
<td><?php echo $s['area']; ?></td>
<td><?php echo $s['sme_type']; ?></td>
<td>
    <a class="edit-btn" href="/php/connectCulture/admin/edit_sme.php?id=<?php echo $s['id']; ?>">
        Edit
    </a>

    <a class="delete-btn" 
       href="/php/connectCulture/admin/delete_sme.php?id=<?php echo $s['id']; ?>" 
       onclick="return confirm('Are you sure you want to delete this SME?');">
        Delete
    </a>
</td>
</tr>
<?php } ?>

</table>

</div>
</div>

</body>
</html>