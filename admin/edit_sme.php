<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['admin_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: /php/connectCulture/login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid SME ID");
}

$sme_id = (int) $_GET['id'];
$message = "";

/* Load areas */
$areas = $conn->query("SELECT area_name FROM areas ORDER BY area_name ASC");

/* Load SME */
$stmt = $conn->prepare("
    SELECT company_name, email, phone, area, postal_code, sme_type, service_types, product_types, description
    FROM smes
    WHERE id = ?
");
$stmt->bind_param("i", $sme_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("SME not found");
}

$sme = $result->fetch_assoc();

/* Update SME */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Keep old value if input is left blank
    $company_name = isset($_POST['company_name']) && trim($_POST['company_name']) !== '' ? trim($_POST['company_name']) : $sme['company_name'];
    $email        = isset($_POST['email']) && trim($_POST['email']) !== '' ? trim($_POST['email']) : $sme['email'];
    $phone        = isset($_POST['phone']) && trim($_POST['phone']) !== '' ? trim($_POST['phone']) : $sme['phone'];
    $area         = isset($_POST['area']) && trim($_POST['area']) !== '' ? trim($_POST['area']) : $sme['area'];
    $postal_code  = isset($_POST['postal_code']) && trim($_POST['postal_code']) !== '' ? trim($_POST['postal_code']) : $sme['postal_code'];
    $sme_type     = isset($_POST['sme_type']) && trim($_POST['sme_type']) !== '' ? trim($_POST['sme_type']) : $sme['sme_type'];
    $description  = isset($_POST['description']) && trim($_POST['description']) !== '' ? trim($_POST['description']) : $sme['description'];

    // Keep old checkbox values if nothing new selected
    if (isset($_POST['service_types'])) {
        $service_types = implode(", ", $_POST['service_types']);
    } else {
        $service_types = $sme['service_types'];
    }

    if (isset($_POST['product_types'])) {
        $product_types = implode(", ", $_POST['product_types']);
    } else {
        $product_types = $sme['product_types'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } elseif ($sme_type === "Cultural Service" && trim($service_types) === "") {
        $message = "Please select at least one service type.";
    } elseif ($sme_type === "Cultural Product" && trim($product_types) === "") {
        $message = "Please select at least one product type.";
    } else {
        $stmt = $conn->prepare("
            UPDATE smes
            SET company_name = ?, email = ?, phone = ?, area = ?, postal_code = ?, sme_type = ?, service_types = ?, product_types = ?, description = ?
            WHERE id = ?
        ");
        $stmt->bind_param(
            "sssssssssi",
            $company_name,
            $email,
            $phone,
            $area,
            $postal_code,
            $sme_type,
            $service_types,
            $product_types,
            $description,
            $sme_id
        );

        if ($stmt->execute()) {
            header("Location: /php/connectCulture/admin/admin_dashboard.php");
            exit();
        } else {
            $message = "Update failed.";
        }
    }

    // Refresh displayed values after submit
    $sme['company_name'] = $company_name;
    $sme['email'] = $email;
    $sme['phone'] = $phone;
    $sme['area'] = $area;
    $sme['postal_code'] = $postal_code;
    $sme['sme_type'] = $sme_type;
    $sme['service_types'] = $service_types;
    $sme['product_types'] = $product_types;
    $sme['description'] = $description;
}

$current_service_types = !empty($sme['service_types']) ? array_map('trim', explode(',', $sme['service_types'])) : [];
$current_product_types = !empty($sme['product_types']) ? array_map('trim', explode(',', $sme['product_types'])) : [];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit SME</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6fa;
        }

        .content {
            max-width: 750px;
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

        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            margin-bottom: 16px;
            border-radius: 8px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        .checkbox-group {
            margin-top: 8px;
            margin-bottom: 16px;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fafafa;
            display: none;
        }

        .checkbox-group label {
            display: block;
            font-weight: normal;
            margin-bottom: 8px;
        }

        .checkbox-group input[type="checkbox"] {
            width: auto;
            margin-right: 8px;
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
        <h2>Edit SME</h2>

        <?php if (!empty($message)) { ?>
            <div class="msg"><?php echo htmlspecialchars($message); ?></div>
        <?php } ?>

        <form method="POST">
            <label>Company Name</label>
            <input type="text" name="company_name" value="<?php echo htmlspecialchars($sme['company_name']); ?>">

            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($sme['email']); ?>">

            <label>Phone</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($sme['phone']); ?>">

            <label>Area</label>
            <select name="area" id="area">
                <option value="">Select Area</option>
                <?php if ($areas && $areas->num_rows > 0) { ?>
                    <?php while ($row = $areas->fetch_assoc()) { ?>
                        <option value="<?php echo htmlspecialchars($row['area_name']); ?>" <?php if ($sme['area'] === $row['area_name']) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($row['area_name']); ?>
                        </option>
                    <?php } ?>
                <?php } ?>
            </select>

            <label>Postal Code</label>
            <input type="text" name="postal_code" value="<?php echo htmlspecialchars($sme['postal_code']); ?>">

            <label>SME Type</label>
            <select name="sme_type" id="sme_type" onchange="toggleSMEOptions()">
                <option value="Cultural Service" <?php if ($sme['sme_type'] === 'Cultural Service') echo 'selected'; ?>>Cultural Service</option>
                <option value="Cultural Product" <?php if ($sme['sme_type'] === 'Cultural Product') echo 'selected'; ?>>Cultural Product</option>
            </select>

            <div id="service_box" class="checkbox-group">
                <label><input type="checkbox" name="service_types[]" value="Art Classes" <?php if (in_array('Art Classes', $current_service_types)) echo 'checked'; ?>> Art Classes</label>
                <label><input type="checkbox" name="service_types[]" value="Music Lessons" <?php if (in_array('Music Lessons', $current_service_types)) echo 'checked'; ?>> Music Lessons</label>
                <label><input type="checkbox" name="service_types[]" value="Theatre Performance" <?php if (in_array('Theatre Performance', $current_service_types)) echo 'checked'; ?>> Theatre Performance</label>
                <label><input type="checkbox" name="service_types[]" value="Cultural Tours" <?php if (in_array('Cultural Tours', $current_service_types)) echo 'checked'; ?>> Cultural Tours</label>
                <label><input type="checkbox" name="service_types[]" value="Workshops" <?php if (in_array('Workshops', $current_service_types)) echo 'checked'; ?>> Workshops</label>
            </div>

            <div id="product_box" class="checkbox-group">
                <label><input type="checkbox" name="product_types[]" value="Handmade Crafts" <?php if (in_array('Handmade Crafts', $current_product_types)) echo 'checked'; ?>> Handmade Crafts</label>
                <label><input type="checkbox" name="product_types[]" value="Paintings" <?php if (in_array('Paintings', $current_product_types)) echo 'checked'; ?>> Paintings</label>
                <label><input type="checkbox" name="product_types[]" value="Cultural Clothing" <?php if (in_array('Cultural Clothing', $current_product_types)) echo 'checked'; ?>> Cultural Clothing</label>
                <label><input type="checkbox" name="product_types[]" value="Musical Instruments" <?php if (in_array('Musical Instruments', $current_product_types)) echo 'checked'; ?>> Musical Instruments</label>
                <label><input type="checkbox" name="product_types[]" value="Decor Items" <?php if (in_array('Decor Items', $current_product_types)) echo 'checked'; ?>> Decor Items</label>
            </div>

            <label>Description</label>
            <textarea name="description"><?php echo htmlspecialchars($sme['description']); ?></textarea>

            <button type="submit" class="btn">Update SME</button>
        </form>

        <a href="/php/connectCulture/admin/admin_dashboard.php" class="back-link">Back to Admin Dashboard</a>
    </div>
</div>

<script>
function toggleSMEOptions() {
    let smeType = document.getElementById("sme_type").value;
    let serviceBox = document.getElementById("service_box");
    let productBox = document.getElementById("product_box");

    serviceBox.style.display = "none";
    productBox.style.display = "none";

    if (smeType === "Cultural Service") {
        serviceBox.style.display = "block";
    } else if (smeType === "Cultural Product") {
        productBox.style.display = "block";
    }
}

toggleSMEOptions();
</script>

</body>
</html>