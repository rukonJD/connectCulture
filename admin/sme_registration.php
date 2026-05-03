<?php
include '../connect.php';

$message = "";
$areas = $conn->query("SELECT area_name FROM areas ORDER BY area_name ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $company_name     = trim($_POST['company_name']);
    $email            = trim($_POST['email']);
    $password         = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone            = trim($_POST['phone']);
    $area             = trim($_POST['area']);
    $postal_code      = trim($_POST['postal_code']);
    $sme_type         = trim($_POST['sme_type']);
    $description      = trim($_POST['description']);

    $service_types = isset($_POST['service_types']) ? implode(", ", $_POST['service_types']) : "";
    $product_types = isset($_POST['product_types']) ? implode(", ", $_POST['product_types']) : "";

    if (
        empty($company_name) || empty($email) || empty($password) ||
        empty($confirm_password) || empty($phone) || empty($area) ||
        empty($postal_code) || empty($sme_type) || empty($description)
    ) {
        $message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $message = "Password must be at least 6 characters.";
    } elseif ($sme_type == "Cultural Service" && empty($service_types)) {
        $message = "Please select at least one service type.";
    } elseif ($sme_type == "Cultural Product" && empty($product_types)) {
        $message = "Please select at least one product type.";
    } else {

        $check = $conn->prepare("SELECT id FROM smes WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "Email already exists.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO smes (company_name, email, password, phone, area, postal_code, sme_type, service_types, product_types, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssssss", $company_name, $email, $hashed_password, $phone, $area, $postal_code, $sme_type, $service_types, $product_types, $description);

            if ($stmt->execute()) {
                $message = "SME Registration successful 🎉";
            } else {
                $message = "Error: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SME Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f7;
            margin: 0;
            padding: 0;
        }

        .box {
            width: 500px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            margin-bottom: 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 70px;
        }

        .checkbox-group {
            margin-top: 10px;
            margin-bottom: 10px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fafafa;
            display: none;
        }

        .checkbox-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: normal;
        }

        .checkbox-group input[type="checkbox"] {
            width: auto;
            margin-right: 8px;
        }

        button {
            width: 100%;
            padding: 14px;
            background: green;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            margin-top: 10px;
        }

        button:hover {
            background: darkgreen;
        }

        .msg {
            text-align: center;
            color: red;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
            font-size: 13px;
            display: block;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>SME Registration</h2>

    <?php if (!empty($message)) { ?>
        <p class="msg <?php echo ($message == 'SME Registration successful 🎉') ? 'success' : ''; ?>">
            <?php echo $message; ?>
        </p>
    <?php } ?>

    <form method="POST" onsubmit="return validateSMEForm()">

        <input type="text" name="company_name" id="company_name" placeholder="Company Name">
        <small class="error" id="companyError"></small>

        <input type="email" name="email" id="email" placeholder="Email">
        <small class="error" id="emailError"></small>

        <input type="password" name="password" id="password" placeholder="Password">
        <small class="error" id="passwordError"></small>

        <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password">
        <small class="error" id="confirmError"></small>

        <input type="text" name="phone" id="phone" placeholder="Phone Number">
        <small class="error" id="phoneError"></small>

        <select name="area" id="area">
            <option value="">
                Select Area
            </option>
                <?php if ($areas && $areas->num_rows > 0) { ?>
                <?php while($row = $areas->fetch_assoc()) { ?>
                <option value="<?php echo htmlspecialchars($row['area_name']); ?>">
                    <?php echo htmlspecialchars($row['area_name']); ?>
                </option>
                <?php } ?>
                <?php } ?>
        </select>
        <small class="error" id="areaError"></small>

        <input type="text" name="postal_code" id="postal_code" placeholder="Postal Code">
        <small class="error" id="postalError"></small>

        <select name="sme_type" id="sme_type" onchange="toggleSMEOptions()">
            <option value="">Select SME Type</option>
            <option value="Cultural Service">Cultural Service</option>
            <option value="Cultural Product">Cultural Product</option>
        </select>
        <small class="error" id="smeTypeError"></small>

        <div id="service_box" class="checkbox-group">
            <strong>Select Service Type:</strong><br><br>
            <label><input type="checkbox" name="service_types[]" value="Art Classes"> Art Classes</label>
            <label><input type="checkbox" name="service_types[]" value="Music Lessons"> Music Lessons</label>
            <label><input type="checkbox" name="service_types[]" value="Theatre Performance"> Theatre Performance</label>
            <label><input type="checkbox" name="service_types[]" value="Cultural Tours"> Cultural Tours</label>
            <label><input type="checkbox" name="service_types[]" value="Workshops"> Workshops</label>
            <small class="error" id="serviceError"></small>
        </div>

        <div id="product_box" class="checkbox-group">
            <strong>Select Product Type:</strong><br><br>
            <label><input type="checkbox" name="product_types[]" value="Handmade Crafts"> Handmade Crafts</label>
            <label><input type="checkbox" name="product_types[]" value="Paintings"> Paintings</label>
            <label><input type="checkbox" name="product_types[]" value="Cultural Clothing"> Cultural Clothing</label>
            <label><input type="checkbox" name="product_types[]" value="Musical Instruments"> Musical Instruments</label>
            <label><input type="checkbox" name="product_types[]" value="Decor Items"> Decor Items</label>
            <small class="error" id="productError"></small>
        </div>

        <textarea name="description" id="description" placeholder="Business Description"></textarea>
        <small class="error" id="descriptionError"></small>

        <button type="submit">Register SME</button>
    </form>
    <div class="bottom-links">
        <p><a href="/php/connectCulture/admin/admin_dashboard.php">Back to Dashboard</a></p>
    </div>
</div>

<script>
function setError(id, message) {
    document.getElementById(id).innerText = message;
}

function clearErrors() {
    let errors = document.querySelectorAll(".error");
    errors.forEach(function(error) {
        error.innerText = "";
    });
}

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

function validateSMEForm() {
    clearErrors();

    let isValid = true;

    let companyName = document.getElementById("company_name").value.trim();
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirm_password").value;
    let phone = document.getElementById("phone").value.trim();
    let area = document.getElementById("area").value;
    let postal = document.getElementById("postal_code").value.trim();
    let smeType = document.getElementById("sme_type").value;
    let description = document.getElementById("description").value.trim();

    if (companyName === "") {
        setError("companyError", "Company name is required");
        isValid = false;
    }

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email === "") {
        setError("emailError", "Email is required");
        isValid = false;
    } else if (!emailPattern.test(email)) {
        setError("emailError", "Please enter a valid email");
        isValid = false;
    }

    if (password === "") {
        setError("passwordError", "Password is required");
        isValid = false;
    } else if (password.length < 6) {
        setError("passwordError", "Password must be at least 6 characters");
        isValid = false;
    }

    if (confirmPassword === "") {
        setError("confirmError", "Confirm password is required");
        isValid = false;
    } else if (password !== confirmPassword) {
        setError("confirmError", "Passwords do not match");
        isValid = false;
    }

    let phonePattern = /^[0-9+\-\s]{7,20}$/;
    if (phone === "") {
        setError("phoneError", "Phone number is required");
        isValid = false;
    } else if (!phonePattern.test(phone)) {
        setError("phoneError", "Please enter a valid phone number");
        isValid = false;
    }

    if (area === "") {
        setError("areaError", "Please select an area");
        isValid = false;
    }

    let postalPattern = /^[A-Za-z0-9 ]+$/;
    if (postal === "") {
        setError("postalError", "Postal code is required");
        isValid = false;
    } else if (!postalPattern.test(postal)) {
        setError("postalError", "Only letters, numbers and spaces allowed");
        isValid = false;
    }

    if (smeType === "") {
        setError("smeTypeError", "Please select SME type");
        isValid = false;
    }

    if (smeType === "Cultural Service") {
        let serviceChecked = document.querySelectorAll('input[name="service_types[]"]:checked').length;
        if (serviceChecked === 0) {
            setError("serviceError", "Please select at least one service type");
            isValid = false;
        }
    }

    if (smeType === "Cultural Product") {
        let productChecked = document.querySelectorAll('input[name="product_types[]"]:checked').length;
        if (productChecked === 0) {
            setError("productError", "Please select at least one product type");
            isValid = false;
        }
    }

    if (description === "") {
        setError("descriptionError", "Business description is required");
        isValid = false;
    }

    return isValid;
}
</script>

</body>
</html> 