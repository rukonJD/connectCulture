<?php
session_start();
include '../connect.php';

$areas = $conn->query("SELECT area_name FROM areas ORDER BY area_name ASC");

if (!isset($_SESSION['admin_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: /php/connectCulture/login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid resident ID");
}

$resident_id = (int) $_GET['id'];
$message = "";

/* Load resident */
$stmt = $conn->prepare("SELECT full_name, email, phone, area, postal_code FROM residents WHERE id = ?");
$stmt->bind_param("i", $resident_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Resident not found");
}

$resident = $result->fetch_assoc();

/* Update resident */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name   = trim($_POST['full_name'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $phone       = trim($_POST['phone'] ?? '');
    $area        = trim($_POST['area'] ?? '');
    $postal_code = trim($_POST['postal_code'] ?? '');

    // If any field is left empty, keep old value
    if ($full_name === '') {
        $full_name = $resident['full_name'];
    }
    if ($email === '') {
        $email = $resident['email'];
    }
    if ($phone === '') {
        $phone = $resident['phone'];
    }
    if ($area === '') {
        $area = $resident['area'];
    }
    if ($postal_code === '') {
        $postal_code = $resident['postal_code'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } else {
        $stmt = $conn->prepare("
            UPDATE residents
            SET full_name = ?, email = ?, phone = ?, area = ?, postal_code = ?
            WHERE id = ?
        ");
        $stmt->bind_param("sssssi", $full_name, $email, $phone, $area, $postal_code, $resident_id);

        if ($stmt->execute()) {
            header("Location: /php/connectCulture/admin/admin_dashboard.php");
            exit();
        } else {
            $message = "Update failed.";
        }
    }

    // Refresh resident data after update attempt
    $stmt = $conn->prepare("SELECT full_name, email, phone, area, postal_code FROM residents WHERE id = ?");
    $stmt->bind_param("i", $resident_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $resident = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Resident</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6fa;
        }

        .content {
            max-width: 650px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.06);
        }

        h2 {
            margin-top: 0;
            text-align: center;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            margin-bottom: 16px;
            border-radius: 8px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        .msg {
            text-align: center;
            color: red;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #16a34a;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }

        .back-link {
            display: inline-block;
            margin-top: 18px;
            text-decoration: none;
            color: #2563eb;
        }
    </style>
</head>
<body>

<div class="content">
    <div class="card">
        <h2>Edit Resident</h2>

        <?php if (!empty($message)) { ?>
            <div class="msg"><?php echo htmlspecialchars($message); ?></div>
        <?php } ?>

        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($resident['full_name']); ?>">

            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($resident['email']); ?>">

            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($resident['phone']); ?>">

            <label>Area</label>
            <select name="area" id="area">
                <option value="">Select Area</option>
                <?php if ($areas && $areas->num_rows > 0) { ?>
                    <?php while ($row = $areas->fetch_assoc()) { ?>
                        <option value="<?php echo htmlspecialchars($row['area_name']); ?>"
                            <?php echo ($resident['area'] == $row['area_name']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($row['area_name']); ?>
                        </option>
                    <?php } ?>
                <?php } ?>
            </select>

            <label>Postal Code</label>
            <input type="text" name="postal_code" value="<?php echo htmlspecialchars($resident['postal_code']); ?>">

            <button type="submit" class="btn">Update Resident</button>
        </form>

        <a href="/php/connectCulture/admin/admin_dashboard.php" class="back-link">Back to Admin Dashboard</a>
    </div>
</div>

</body>
</html>