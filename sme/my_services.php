<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['sme_id']) || $_SESSION['user_type'] !== 'sme') {
    header("Location: /php/connectCulture/login.php");
    exit();
}

$sme_id = $_SESSION['sme_id'];

$stmt = $conn->prepare("
    SELECT 
        sme_services.id,
        sme_services.service_name,
        sme_services.price,
        sme_services.service_details,
        sme_services.service_image,
        sme_services.created_at
    FROM sme_services
    WHERE sme_services.sme_id = ?
    ORDER BY sme_services.id DESC
");

$stmt->bind_param("i", $sme_id);
$stmt->execute();
$services = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Services</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f2f4f7;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 28px;
            background: white;
            box-shadow: 0 4px 18px rgba(0,0,0,0.08);
        }

        .logo-box img { height: 42px; }

        .right-section {
            display: flex;
            gap: 12px;
        }

        .nav-btn {
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 8px;
            color: white;
            font-weight: 600;
        }

        .back-btn { background: #2563eb; }
        .logout-btn { background: #dc2626; }

        .content {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.06);
        }

        h2 { margin-top: 0; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
        }

        th { background: #f3f4f6; }

        .action-btn {
            padding: 7px 12px;
            border-radius: 6px;
            color: white;
            font-size: 13px;
            text-decoration: none;
        }

        .edit-btn { background: #16a34a; }
        .delete-btn { background: #dc2626; }

        .empty-text { color: #666; }

        /* FOOTER */
.footer{
    text-align:center;
    padding:30px;
    background:#111827;
    color:white;
    margin-top:60px;
}
    </style>
</head>

<body>

<div class="topbar">
    <div class="logo-box">
        <a href="/php/connectCulture/index.php">
            <img src="/php/connectCulture/assets/logo2.png">
        </a>
    </div>

    <div class="right-section">
        <a href="/php/connectCulture/sme/sme_dashboard.php" class="nav-btn back-btn">Dashboard</a>
        <a href="/php/connectCulture/logout.php" class="nav-btn logout-btn">Logout</a>
    </div>
</div>

<div class="content">
<div class="card">

<h2>My Services</h2>

<?php if ($services->num_rows > 0) { ?>

<table>
<tr>
    <th>#</th>
    <th>Image</th>
    <th>Service Name</th>
    <th>Price</th>
    <th>Details</th>
    <th>Action</th>
</tr>

<?php 
$serial = 1;
while($row = $services->fetch_assoc()) { 
?>

<tr>
    <td><?php echo $serial; ?></td>

    <td>
        <?php if(!empty($row['service_image'])) { ?>
            <img src="/php/connectCulture/uploads/<?php echo $row['service_image']; ?>" width="80" height="60" style="object-fit:cover;">
        <?php } else { ?>
            No Image
        <?php } ?>
    </td>

    <td><?php echo htmlspecialchars($row['service_name']); ?></td>
    <td>£<?php echo htmlspecialchars($row['price']); ?></td>
    <td><?php echo htmlspecialchars($row['service_details']); ?></td>

    <td>
        <a href="/php/connectCulture/sme/edit_service.php?id=<?php echo $row['id']; ?>" class="action-btn edit-btn">Edit</a>

<a href="/php/connectCulture/sme/delete_service.php?id=<?php echo $row['id']; ?>" 
   class="action-btn delete-btn"
   onclick="return confirm('Are you sure you want to delete this service?');">
   Delete
</a>
    </td>
</tr>

<?php $serial++; } ?>

</table>

<?php } else { ?>
    <p class="empty-text">No services added yet.</p>
<?php } ?>

</div>
</div>

<div style="text-align:center;padding:25px;color:#6b7280;font-size:13px;margin-top:40px;">
    © 2026 CultureConnect SME Portal • Manage your business easily
</div>

</body>
</html>