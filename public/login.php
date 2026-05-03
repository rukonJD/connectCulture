<?php
session_start();
include 'connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = trim($_POST['role']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($role) || empty($email) || empty($password)) {
        $message = "Please fill all fields.";
    } else {

        if ($role === "resident") {

            $stmt = $conn->prepare("SELECT * FROM residents WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();

                if (password_verify($password, $user['password'])) {

                    $_SESSION['user_type'] = 'resident';
                    $_SESSION['resident_id'] = $user['id'];
                    $_SESSION['resident_name'] = $user['full_name'];

                    header("Location: /php/connectCulture/resident/resident_dashboard.php");
                    exit();

                } else {
                    $message = "Incorrect password.";
                }
            } else {
                $message = "Resident not found.";
            }

        } elseif ($role === "sme") {

            $stmt = $conn->prepare("SELECT * FROM smes WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();

                if (password_verify($password, $user['password'])) {

                    $_SESSION['user_type'] = 'sme';
                    $_SESSION['sme_id'] = $user['id'];
                    $_SESSION['sme_name'] = $user['company_name'];

                    header("Location: /php/connectCulture/sme/sme_dashboard.php");
                    exit();

                } else {
                    $message = "Incorrect password.";
                }
            } else {
                $message = "SME not found.";
            }

        } elseif ($role === "admin") {

            $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();

                if (password_verify($password, $user['password'])) {

                    $_SESSION['user_type'] = 'admin';
                    $_SESSION['admin_id'] = $user['id'];

                    header("Location: /php/connectCulture/admin/admin_dashboard.php");
                    exit();

                } else {
                    $message = "Incorrect password.";
                }
            } else {
                $message = "Admin not found.";
            }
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
    margin:0;
    font-family:'Poppins', sans-serif;
    background:#f4f6f8;
}

/* NAVBAR */
.navbar {
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 40px;
    background:white;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.navbar a {
    text-decoration:none;
    margin-left:15px;
    color:#333;
}

.navbar a:hover {
    color:#4f8f63;
}

/* LOGIN BOX */
.container {
    width:420px;
    margin:60px auto;
    background:white;
    padding:30px;
    border-radius:14px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

h2 {
    text-align:center;
}

.subtitle {
    text-align:center;
    color:#777;
    margin-bottom:20px;
}

/* INPUT */
input, select {
    width:100%;
    padding:12px;
    margin-top:8px;
    border-radius:8px;
    border:1px solid #ddd;
}

label {
    font-weight:600;
    font-size:14px;
}

button {
    width:100%;
    padding:12px;
    background:#4f8f63;
    color:white;
    border:none;
    border-radius:8px;
    margin-top:15px;
    cursor:pointer;
    font-size:16px;
}

button:hover {
    background:#3f6f53;
}

/* ERROR */
.error {
    color:red;
    font-size:13px;
    margin-top:5px;
}

/* MESSAGE */
.msg {
    text-align:center;
    color:red;
    margin-bottom:10px;
}

.bottom {
    text-align:center;
    margin-top:15px;
    font-size:14px;
}

.bottom a {
    color:#4f8f63;
    text-decoration:none;
}

</style>
</head>

<body>

<div class="navbar">
    <div><strong>CultureConnect</strong></div>
    <div>
        <a href="index.php">Home</a>
        <a href="home/view_products.php">Products</a>
        <a href="home/view_services.php">Services</a>
        <a href="about.php">About</a>
    </div>
</div>

<div class="container">

<h2>Login</h2>
<div class="subtitle">Access your account</div>

<?php if($message) { ?>
<div class="msg"><?php echo $message; ?></div>
<?php } ?>

<form method="POST">

<label>Role</label>
<select name="role">
    <option value="">Select Role</option>
    <option value="resident">Resident</option>
    <option value="sme">SME</option>
    <option value="admin">Admin</option>
</select>

<label>Email</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" name="password" required>

<button type="submit">Login</button>

</form>

<div class="bottom">
    <a href="resident/resident_registration.php">Resident Register</a> |
    <a href="sme/sme_registration.php">SME Register</a>
</div>

</div>

</body>
</html>