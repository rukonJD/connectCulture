<?php
session_start();
require_once '../connect.php';

if (!isset($_SESSION['admin_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: /php/connectCulture/login.php");
    exit();
}

/* ADD CATEGORY */
if (isset($_POST['add_category'])) {
    $category_name = trim($_POST['category_name']);

    if (!empty($category_name)) {
        $stmt = $conn->prepare("INSERT INTO service_categories (category_name) VALUES (?)");
        $stmt->bind_param("s", $category_name);
        $stmt->execute();
    }

    header("Location: manage_service_categories.php");
    exit();
}

/* DELETE CATEGORY */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM service_categories WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: manage_service_categories.php");
    exit();
}

/* FETCH CATEGORIES */
$categories = $conn->query("SELECT * FROM service_categories ORDER BY category_name ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Service Categories</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f8fafc;
}

.navbar {
    background: #111827;
    color: white;
    padding: 18px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.navbar a {
    color: white;
    text-decoration: none;
    margin-left: 15px;
}

.container {
    max-width: 800px;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

h2 {
    margin-bottom: 20px;
}

form {
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
}

input {
    flex: 1;
    padding: 12px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
}

button {
    padding: 12px 18px;
    background: #4f8f63;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 14px;
    border-bottom: 1px solid #e5e7eb;
    text-align: left;
}

th {
    background: #f3f4f6;
}

.delete-btn {
    background: #dc2626;
    color: white;
    padding: 8px 12px;
    border-radius: 6px;
    text-decoration: none;
}

.empty {
    text-align: center;
    color: #6b7280;
    padding: 20px;
}
</style>
</head>

<body>

<div class="navbar">
    <h3>Admin Panel</h3>
    <div>
        <a href="/php/connectCulture/admin/admin_dashboard.php">Dashboard</a>
        <a href="/php/connectCulture/logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <h2>Manage Service Categories</h2>

    <form method="POST">
        <input type="text" name="category_name" placeholder="Enter service category name" required>
        <button type="submit" name="add_category">Add Category</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Category Name</th>
            <th>Action</th>
        </tr>

        <?php if ($categories->num_rows > 0) { ?>
            <?php while ($row = $categories->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['category_name']); ?></td>
                    <td>
                        <a class="delete-btn"
                           href="manage_service_categories.php?delete=<?php echo $row['id']; ?>"
                           onclick="return confirm('Are you sure you want to delete this category?');">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="3" class="empty">No service categories found.</td>
            </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>