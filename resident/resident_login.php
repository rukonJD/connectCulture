<?php
session_start();
include 'connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $message = "Please fill all fields.";
    } else {
        $stmt = $conn->prepare("SELECT id, full_name, email, password, area FROM residents WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $resident = $result->fetch_assoc();

            if (password_verify($password, $resident['password'])) {
                $_SESSION['resident_id'] = $resident['id'];
                $_SESSION['resident_name'] = $resident['full_name'];
                $_SESSION['resident_email'] = $resident['email'];
                $_SESSION['resident_area'] = $resident['area'];

                header("Location: resident_dashboard.php");
                exit();
            } else {
                $message = "Incorrect password.";
            }
        } else {
            $message = "Email not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Resident Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f7;
            margin: 0;
            padding: 0;
        }
         /* Logo */
        .logo img {
            height: 50px;
            cursor: pointer;
        }

        .login-box {
            width: 400px;
            margin: 70px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            background: #007bff;
            color: white;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        .msg {
            text-align: center;
            color: red;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .bottom-link {
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="logo">
        <a href="../index/index.php">
            <img src="../assets/logo2.png" alt="Logo">
        </a>
    </div>

<div class="login-box">
    <h2>Resident Login</h2>

    <?php if (!empty($message)) { ?>
        <div class="msg"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST" onsubmit="return validateLoginForm()">
        <input type="email" name="email" id="email" placeholder="Enter your email">
        <input type="password" name="password" id="password" placeholder="Enter your password">
        <button type="submit">Login</button>
    </form>

    <div class="bottom-link">
        Don't have an account? <a href="resident_registration.php">Register</a>
    </div>
</div>

<script>
function validateLoginForm() {
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value;

    if (email === "" || password === "") {
        alert("Please fill all fields.");
        return false;
    }

    return true;
}
</script>

</body>
</html>