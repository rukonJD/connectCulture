<?php
session_start();
include '../connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $message = "Please fill all fields.";
    } else {
        $stmt = $conn->prepare("SELECT id, name, email, password FROM admins WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();

            if (password_verify($password, $admin['password'])) {
                $_SESSION['user_type'] = 'admin';
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['name'];
                $_SESSION['admin_email'] = $admin['email'];

                header("Location: /php/connectCulture/admin/admin_dashboard.php");
                exit();
            } else {
                $message = "Incorrect password.";
            }
        } else {
            $message = "Admin account not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f2f4f7;
        }

        .navbar {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            padding: 10px 30px;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .logo img {
            height: 50px;
        }

        .login-box {
            width: 420px;
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 0 18px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
        }

        .password-box {
            position: relative;
        }

        .password-box input {
            padding-right: 50px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 38%;
            cursor: pointer;
            user-select: none;
        }

        .error-text {
            color: red;
            font-size: 13px;
            margin-top: -10px;
            margin-bottom: 10px;
            display: block;
        }

        .server-message {
            text-align: center;
            color: red;
            margin-bottom: 15px;
            font-weight: bold;
        }

        button {
            width: 100%;
            background: linear-gradient(45deg, black, #444);
            color: white;
            border: none;
            padding: 13px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        .bottom-links {
            text-align: center;
            margin-top: 18px;
        }

        .bottom-links a {
            text-decoration: none;
            color: blue;
        }
    </style>
</head>
<body>

<div class="navbar">
    <div class="logo">
        <a href="/php/connectCulture/index.php">
            <img src="/php/connectCulture/assets/logo2.png" alt="Logo">
        </a>
    </div>
</div>

<div class="login-box">
    <h2>Admin Login</h2>
    <div class="subtitle">Login as administrator</div>

    <?php if (!empty($message)) { ?>
        <div class="server-message"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST" onsubmit="return validateAdminLogin()">
        <label for="email">Email Address</label>
        <input type="email" name="email" id="email" placeholder="Enter admin email">
        <small class="error-text" id="emailError"></small>

        <label for="password">Password</label>
        <div class="password-box">
            <input type="password" name="password" id="password" placeholder="Enter password">
            <span class="toggle-password" onclick="togglePassword()">👁️</span>
        </div>
        <small class="error-text" id="passwordError"></small>

        <button type="submit">Login</button>
    </form>

    <div class="bottom-links">
        <a href="/php/connectCulture/index.php">Back to Home</a>
    </div>
</div>

<script>
function setError(id, message) {
    document.getElementById(id).innerText = message;
}

function clearErrors() {
    document.querySelectorAll(".error-text").forEach(function(item) {
        item.innerText = "";
    });
}

function validateAdminLogin() {
    clearErrors();

    let isValid = true;
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value;

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (email === "") {
        setError("emailError", "Email is required.");
        isValid = false;
    } else if (!emailPattern.test(email)) {
        setError("emailError", "Enter a valid email.");
        isValid = false;
    }

    if (password === "") {
        setError("passwordError", "Password is required.");
        isValid = false;
    }

    return isValid;
}

function togglePassword() {
    let passwordInput = document.getElementById("password");
    passwordInput.type = passwordInput.type === "password" ? "text" : "password";
}
</script>

</body>
</html>