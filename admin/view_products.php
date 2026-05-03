<?php
include '../config/db.php';
include '../config/auth.php';

require_admin();

// Fetch all products with SME information
$sql = "
    SELECT 
        p.id,
        p.product_name,
        p.price,
        p.product_details,
        p.product_image,
        p.created_at,
        s.company_name,
        s.area
    FROM sme_products p
    INNER JOIN smes s ON p.sme_id = s.id
    ORDER BY p.id DESC
";

$products = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - View Products</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 1300px;
            margin: auto;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .top-bar h1 {
            color: #222;
        }

        .top-bar a {
            text-decoration: none;
            background: #007bff;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 14px;
        }

        .top-bar a:hover {
            background: #0056b3;
        }

        .section-card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

        .section-card h3 {
            margin-bottom: 10px;
            color: #333;
        }

        .count {
            margin-bottom: 15px;
            font-weight: bold;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1100px;
        }

        table th,
        table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
            vertical-align: top;
        }

        table th {
            background: #007bff;
            color: white;
        }

        table tr:nth-child(even) {
            background: #f9f9f9;
        }

        table tr:hover {
            background: #f1f1f1;
        }

        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .no-img {
            color: #888;
            font-size: 13px;
        }

        .small-text {
            max-width: 260px;
            white-space: normal;
            word-wrap: break-word;
        }

        .price {
            font-weight: bold;
            color: #28a745;
        }

        .actions a {
            display: inline-block;
            padding: 6px 10px;
            margin-right: 5px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
            color: white;
        }

        .edit-btn {
            background: #28a745;
        }

        .delete-btn {
            background: #dc3545;
        }

        .edit-btn:hover {
            background: #218838;
        }

        .delete-btn:hover {
            background: #c82333;
        }

        .empty-message {
            text-align: center;
            padding: 20px;
            color: #666;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="top-bar">
        <h1>All Products</h1>
        <a href="dashboard.php">← Back to Dashboard</a>
    </div>

    <div class="section-card">
        <h3>Product List</h3>
        <div class="count">Total Products: <?php echo ($products && $products->num_rows > 0) ? $products->num_rows : 0; ?></div>

        <table>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Product Name</th>
                <th>Price</th>
                <th>Details</th>
                <th>SME Name</th>
                <th>Area</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>

            <?php if ($products && $products->num_rows > 0) { ?>
                <?php while ($row = $products->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id']); ?></td>

                        <td>
                            <?php if (!empty($row['product_image'])) { ?>
                                <img src="../uploads/products/<?php echo htmlspecialchars($row['product_image']); ?>" alt="Product Image" class="product-img">
                            <?php } else { ?>
                                <span class="no-img">No Image</span>
                            <?php } ?>
                        </td>

                        <td><?php echo htmlspecialchars($row['product_name']); ?></td>

                        <td class="price">£<?php echo htmlspecialchars($row['price']); ?></td>

                        <td class="small-text">
                            <?php echo htmlspecialchars($row['product_details']); ?>
                        </td>

                        <td><?php echo htmlspecialchars($row['company_name']); ?></td>

                        <td><?php echo htmlspecialchars($row['area']); ?></td>

                        <td><?php echo htmlspecialchars($row['created_at']); ?></td>

                        <td class="actions">
                            <a class="edit-btn" href="edit_product.php?id=<?php echo $row['id']; ?>">Edit</a>
                            <a class="delete-btn" href="delete_product.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="9" class="empty-message">No products found.</td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>

</body>
</html>