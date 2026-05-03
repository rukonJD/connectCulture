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
        sme_products.id,
        sme_products.product_name,
        sme_products.price,
        sme_products.product_details,
        sme_products.product_image,
        sme_products.created_at,
        COUNT(product_votes.id) AS total_votes
    FROM sme_products
    LEFT JOIN product_votes ON sme_products.id = product_votes.product_id
    WHERE sme_products.sme_id = ?
    GROUP BY sme_products.id
    ORDER BY sme_products.id DESC
");
$stmt->bind_param("i", $sme_id);
$stmt->execute();
$products = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>My Products</title>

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
    padding:14px 50px;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
}

.navbar img{
    width:42px;
}

.navbar .btns a{
    text-decoration:none;
    padding:8px 14px;
    border-radius:8px;
    font-size:14px;
    color:white;
    margin-left:10px;
}

.back{
    background:#2563eb;
}

.logout{
    background:#dc2626;
}

/* CONTAINER */
.container{
    max-width:1100px;
    margin:40px auto;
    padding:0 20px;
}

.card{
    background:white;
    border-radius:16px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,0.06);
}

h2{
    margin-bottom:20px;
    color:#111827;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:12px;
}

th{
    background:#f1f5f9;
    text-align:left;
    padding:12px;
    font-size:14px;
}

td{
    padding:12px;
    border-bottom:1px solid #eee;
    font-size:14px;
    vertical-align:top;
}

tr:hover{
    background:#f9fafb;
}

/* IMAGE */
td img{
    width:80px;
    height:60px;
    object-fit:cover;
    border-radius:8px;
}

/* BUTTONS */
.action{
    padding:6px 10px;
    border-radius:6px;
    color:white;
    text-decoration:none;
    font-size:13px;
    margin-right:5px;
}

.edit{
    background:#16a34a;
}

.delete{
    background:#dc2626;
}

/* EMPTY */
.empty{
    text-align:center;
    padding:20px;
    color:#6b7280;
}

/* RESPONSIVE */
@media(max-width:768px){
    table, thead, tbody, th, td, tr{
        display:block;
    }

    th{
        display:none;
    }

    td{
        padding:10px;
        border:none;
        border-bottom:1px solid #eee;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

    <img src="/php/connectCulture/assets/logo2.png">

    <div class="btns">
        <a href="/php/connectCulture/sme/sme_dashboard.php" class="back">Dashboard</a>
        <a href="/php/connectCulture/logout.php" class="logout">Logout</a>
    </div>

</div>

<!-- CONTENT -->
<div class="container">
<div class="card">

<h2>My Products</h2>

<?php if ($products->num_rows > 0) { ?>

<table>

<tr>
    <th>#</th>
    <th>Image</th>
    <th>Product</th>
    <th>Price</th>
    <th>Details</th>
    <th>Votes</th>
    <th>Action</th>
</tr>

<?php $i = 1; while($row = $products->fetch_assoc()) { ?>

<tr>
    <td><?php echo $i++; ?></td>

    <td>
        <?php if(!empty($row['product_image'])) { ?>
            <img src="/php/connectCulture/uploads/<?php echo $row['product_image']; ?>">
        <?php } else { ?>
            No Image
        <?php } ?>
    </td>

    <td><b><?php echo htmlspecialchars($row['product_name']); ?></b></td>

    <td>£<?php echo htmlspecialchars($row['price']); ?></td>

    <td><?php echo htmlspecialchars($row['product_details']); ?></td>

    <td><?php echo (int)$row['total_votes']; ?></td>

    <td>
        <a href="/php/connectCulture/sme/edit_product.php?id=<?php echo $row['id']; ?>" class="action edit">Edit</a>
        <a href="/php/connectCulture/sme/delete_product.php?id=<?php echo $row['id']; ?>" class="action delete"
           onclick="return confirm('Delete this product?')">Delete</a>
    </td>
</tr>

<?php } ?>

</table>

<?php } else { ?>

<div class="empty">No products added yet.</div>

<?php } ?>

</div>
</div>

<div style="text-align:center;padding:25px;color:#6b7280;font-size:13px;margin-top:40px;">
    © 2026 CultureConnect SME Portal • Manage your business easily
</div>

</body>
</html>