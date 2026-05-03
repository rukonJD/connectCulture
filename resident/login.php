<?php
session_start();
include 'resident/connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = trim($_POST['role']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($role) || empty($email) || empty($password)) {
        $message = "Please fill all fields.";
    } else {
        if ($role === "resident") {
            $stmt = $conn->prepare("SELECT id, full_name, email, password, area FROM residents WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $resident = $result->fetch_assoc();

                if (password_verify($password, $resident['password'])) {
                    $_SESSION['user_type'] = 'resident';
                    $_SESSION['resident_id'] = $resident['id'];
                    $_SESSION['resident_name'] = $resident['full_name'];
                    $_SESSION['resident_email'] = $resident['email'];
                    $_SESSION['resident_area'] = $resident['area'];

                    header("Location: resident/resident_dashboard.php");
                    exit();
                } else {
                    $message = "Incorrect password.";
                }
            } else {
                $message = "Resident account not found.";
            }

        } elseif ($role === "sme") {
            $stmt = $conn->prepare("SELECT id, company_name, email, password, area FROM smes WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $sme = $result->fetch_assoc();

                if (password_verify($password, $sme['password'])) {
                    $_SESSION['user_type'] = 'sme';
                    $_SESSION['sme_id'] = $sme['id'];
                    $_SESSION['sme_name'] = $sme['company_name'];
                    $_SESSION['sme_email'] = $sme['email'];
                    $_SESSION['sme_area'] = $sme['area'];

                    header("Location: sme/sme_dashboard.php");
                    exit();
                } else {
                    $message = "Incorrect password.";
                }
            } else {
                $message = "SME account not found.";
            }
        } else {
            $message = "Please select a valid role.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - CultureConnect</title>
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



        .login-wrapper {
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
            color: #222;
        }

        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #333;
        }

        select,
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 14px;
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
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 18px;
            user-select: none;
        }

        .error-text {
            color: red;
            font-size: 13px;
            margin-top: 5px;
            display: block;
        }

        .server-message {
            text-align: center;
            color: red;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .login-btn {
            width: 100%;
            background: linear-gradient(45deg, blue, purple);
            color: white;
            border: none;
            padding: 13px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 8px;
        }

        .login-btn:hover {
            opacity: 0.9;
        }

        .bottom-links {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
        }

        .bottom-links a {
            text-decoration: none;
            color: blue;
        }
    </style>
</head>
<body>



<div class="login-wrapper">
    <h2>Login</h2>
    <div class="subtitle">Login as Resident or SME</div>

    <?php if (!empty($message)) { ?>
        <div class="server-message"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST" onsubmit="return validateLoginForm()">

        <div class="form-group">
            <label for="role">Select Role</label>
            <select name="role" id="role">
                <option value="">Choose your role</option>
                <option value="resident">Resident</option>
                <option value="sme">SME</option>
            </select>
            <small class="error-text" id="roleError"></small>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" placeholder="Enter your email">
            <small class="error-text" id="emailError"></small>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div class="password-box">
                <input type="password" name="password" id="password" placeholder="Enter your password">
                <span class="toggle-password" onclick="togglePassword()">👁️</span>
            </div>
            <small class="error-text" id="passwordError"></small>
        </div>

        <button type="submit" class="login-btn">Login</button>
    </form>

    <div class="bottom-links">
        <p><a href="index.php">Back to Home</a></p>
    </div>
</div>

<script>
function setError(id, message) {
    document.getElementById(id).innerText = message;
}

function clearErrors() {
    let errors = document.querySelectorAll(".error-text");
    errors.forEach(function(error) {
        error.innerText = "";
    });
}

function validateLoginForm() {
    clearErrors();

    let isValid = true;

    let role = document.getElementById("role").value;
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value;

    if (role === "") {
        setError("roleError", "Please select your role.");
        isValid = false;
    }

    let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email === "") {
        setError("emailError", "Email is required.");
        isValid = false;
    } else if (!emailPattern.test(email)) {
        setError("emailError", "Please enter a valid email address.");
        isValid = false;
    }

    if (password === "") {
        setError("passwordError", "Password is required.");
        isValid = false;
    } else if (password.length < 6) {
        setError("passwordError", "Password must be at least 6 characters.");
        isValid = false;
    }

    return isValid;
}

function togglePassword() {
    let passwordInput = document.getElementById("password");

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
    } else {
        passwordInput.type = "password";
    }
}
</script>

</body>
</html>