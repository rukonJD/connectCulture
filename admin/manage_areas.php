<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['admin_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: /php/connectCulture/login.php");
    exit();
}

$message = "";

/* Add new area */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_area'])) {
    $area_name = trim($_POST['area_name']);

    if (empty($area_name)) {
        $message = "Area name is required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO areas (area_name) VALUES (?)");
        $stmt->bind_param("s", $area_name);

        if ($stmt->execute()) {
            $message = "Area added successfully.";
        } else {
            $message = "Area already exists or failed to add.";
        }
    }
}

/* Delete area */
if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
    $delete_id = (int) $_GET['delete_id'];

    $stmt = $conn->prepare("DELETE FROM areas WHERE id = ?");
    $stmt->bind_param("i", $delete_id);

    if ($stmt->execute()) {
        header("Location: /php/connectCulture/admin/manage_areas.php");
        exit();
    } else {
        $message = "Failed to delete area.";
    }
}

/* Load all areas */
$areas = $conn->query("SELECT id, area_name, created_at FROM areas ORDER BY area_name ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Areas</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6fa;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 28px;
            background: white;
            box-shadow: 0 4px 18px rgba(0,0,0,0.08);
        }

        .logo-box img {
            height: 42px;
        }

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

        .back-btn {
            background: #2563eb;
        }

        .logout-btn {
            background: #dc2626;
        }

        .content {
            max-width: 950px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.06);
            margin-bottom: 25px;
        }

        h2 {
            margin-top: 0;
            color: #111827;
        }

        .msg {
            color: green;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .error {
            color: red;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            margin-bottom: 16px;
            border-radius: 8px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        .add-btn {
            padding: 12px 18px;
            background: #16a34a;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #f3f4f6;
        }

        .delete-btn {
            display: inline-block;
            padding: 8px 12px;
            background: #dc2626;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
        }

        .delete-btn:hover {
            background: #b91c1c;
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="logo-box">
        <a href="/php/connectCulture/aadmin/admin_dashboard.php">
            <img src="/php/connectCulture/assets/logo2.png" alt="Logo">
        </a>
    </div>

    <div class="right-section">
        <a href="/php/connectCulture/admin/admin_dashboard.php" class="nav-btn back-btn">Back to Admin</a>
        <a href="/php/connectCulture/logout.php" class="nav-btn logout-btn">Logout</a>
    </div>
</div>

<div class="content">

    <div class="card">
        <h2>Manage Areas</h2>

        <?php if (!empty($message)) { ?>
            <div class="msg"><?php echo htmlspecialchars($message); ?></div>
        <?php } ?>

        <form method="POST">
            <label>Add New Area</label>
            <input type="text" name="area_name" placeholder="Enter area name">
            <button type="submit" name="add_area" class="add-btn">Add Area</button>
        </form>
    </div>

    <div class="card">
        <h2>All Areas</h2>

        <?php if ($areas && $areas->num_rows > 0) { ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Area Name</th>
                    
                    <th>Action</th>
                </tr>

                <?php while($row = $areas->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                        <td><?php echo htmlspecialchars($row['area_name']); ?></td>
                        
                        <td>
                            <a href="/php/connectCulture/admin/manage_areas.php?delete_id=<?php echo $row['id']; ?>"
                               class="delete-btn"
                               onclick="return confirm('Are you sure you want to delete this area?');">
                                Delete
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        <?php } else { ?>
            <p>No areas found.</p>
        <?php } ?>
    </div>

</div>

</body>
</html>