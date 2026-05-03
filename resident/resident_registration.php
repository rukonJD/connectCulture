<?php
require_once '../connect.php';
session_start();

$message = "";
$areas = $conn->query("SELECT area_name FROM areas ORDER BY area_name ASC");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $phone = trim($_POST['phone']);
    $area = trim($_POST['area']);
    $postal_code = trim($_POST['postal_code']);

    $photo_name = "";

    /* IMAGE UPLOAD */
    if (!empty($_FILES['profile_photo']['name'])) {

        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $photo_name = time() . "_" . basename($_FILES["profile_photo"]["name"]);
        $target_file = $target_dir . $photo_name;

        $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];

        if (in_array($ext,$allowed)) {
            move_uploaded_file($_FILES["profile_photo"]["tmp_name"], $target_file);
        } else {
            $message = "Invalid image format";
        }
    }

    if (
        empty($full_name) || empty($email) || empty($password) ||
        empty($confirm_password) || empty($phone) ||
        empty($area) || empty($postal_code)
    ) {
        $message = "All fields are required";
    }

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email";
    }

    elseif ($password !== $confirm_password) {
        $message = "Passwords do not match";
    }

    else {

        $check = $conn->prepare("SELECT id FROM residents WHERE email=?");
        $check->bind_param("s",$email);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            $message = "Email already exists";
        }

        else {

            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                INSERT INTO residents
                (full_name,email,password,phone,area,postal_code,profile_photo)
                VALUES (?,?,?,?,?,?,?)
            ");

            $stmt->bind_param(
                "sssssss",
                $full_name,
                $email,
                $hashed,
                $phone,
                $area,
                $postal_code,
                $photo_name
            );

            if ($stmt->execute()) {

                header("Location: ../login.php?success=registered");
                exit();

            } else {
                $message = "Registration failed";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Resident Registration</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body {
    background:#f8fafc;
}

/* NAVBAR (same as index) */
.navbar {
    background:white;
    padding:15px 60px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
}

.logo-section {
    display:flex;
    align-items:center;
    gap:10px;
}

.logo-section img {
    width:45px;
}

.logo-section h1 {
    font-size:22px;
}

/* FORM WRAPPER */
.wrapper {
    max-width:1100px;
    margin:60px auto;
    display:flex;
    justify-content:center;
}

/* CARD */
.form-card {
    width:600px;
    background:white;
    border-radius:18px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

h2 {
    text-align:center;
    margin-bottom:20px;
}

/* INPUT GRID */
.grid {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
}

input, select {
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid #ddd;
    outline:none;
}

input:focus, select:focus {
    border-color:#4f8f63;
}

/* FILE */
.file {
    grid-column:span 2;
}

/* BUTTON */
button {
    width:100%;
    padding:14px;
    margin-top:15px;
    background:#4f8f63;
    color:white;
    border:none;
    border-radius:10px;
    font-size:16px;
    cursor:pointer;
}

button:hover {
    background:#3f6f50;
}

/* MESSAGE */
.msg {
    text-align:center;
    margin-bottom:10px;
    color:red;
}

@media(max-width:700px){
    .grid {grid-template-columns:1fr;}
    .form-card {width:90%;}
}

</style>
</head>

<body>

<!-- NAV -->
<div class="navbar">
    <div class="logo-section">
        <img src="../assets/logo2.png">
        <h1>CultureConnect</h1>
    </div>
</div>

<!-- FORM -->
<div class="wrapper">

<div class="form-card">

<h2>Resident Registration</h2>

<?php if(!empty($message)) { ?>
<p class="msg"><?php echo $message; ?></p>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

<div class="grid">

<input type="text" name="full_name" placeholder="Full Name">

<input type="email" name="email" placeholder="Email">

<input type="password" name="password" placeholder="Password">

<input type="password" name="confirm_password" placeholder="Confirm Password">

<input type="text" name="phone" placeholder="Phone">

<select name="area">
<option value="">Select Area</option>
<?php while($r=$areas->fetch_assoc()){ ?>
<option><?php echo $r['area_name']; ?></option>
<?php } ?>
</select>

<input type="text" name="postal_code" placeholder="Postal Code">

<input class="file" type="file" name="profile_photo">

</div>

<button type="submit">Create Account</button>

</form>

</div>
</div>

</body>
</html>
