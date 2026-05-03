<?php
session_start();
require_once '../connect.php';

if (!isset($_SESSION['resident_id']) || $_SESSION['user_type'] !== 'resident') {
    header("Location: /php/connectCulture/login.php");
    exit();
}

$resident_id = $_SESSION['resident_id'];

$areas = $conn->query("SELECT area_name FROM areas ORDER BY area_name ASC");

/* GET USER */
$stmt = $conn->prepare("SELECT * FROM residents WHERE id = ?");
$stmt->bind_param("i", $resident_id);
$stmt->execute();
$resident = $stmt->get_result()->fetch_assoc();

$message = "";
$photo_name = $resident['profile_photo'];

/* UPDATE */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name   = trim($_POST['full_name']);
    $phone       = trim($_POST['phone']);
    $area        = trim($_POST['area']);
    $postal_code = trim($_POST['postal_code']);

    /* PHOTO UPLOAD */
    if (!empty($_FILES['profile_photo']['name'])) {

        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $photo_name = time() . "_" . basename($_FILES["profile_photo"]["name"]);
        $target_file = $target_dir . $photo_name;

        $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];

        if (in_array($ext, $allowed)) {
            move_uploaded_file($_FILES["profile_photo"]["tmp_name"], $target_file);
        }
    }

    if (empty($full_name) || empty($phone) || empty($area) || empty($postal_code)) {
        $message = "All fields are required.";
    } else {

        $stmt = $conn->prepare("
            UPDATE residents 
            SET full_name=?, phone=?, area=?, postal_code=?, profile_photo=? 
            WHERE id=?
        ");

        $stmt->bind_param(
            "sssssi",
            $full_name,
            $phone,
            $area,
            $postal_code,
            $photo_name,
            $resident_id
        );

        if ($stmt->execute()) {
            header("Location: resident_profile.php");
            exit();
        } else {
            $message = "Update failed.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile - CultureConnect</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#f8fafc;
}

/* NAVBAR */
.navbar{
    background:white;
    padding:15px 60px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
}

.logo-section{
    display:flex;
    align-items:center;
    gap:10px;
}

.logo-section img{
    width:45px;
}

/* WRAPPER */
.wrapper{
    max-width:650px;
    margin:60px auto;
    padding:0 20px;
}

/* CARD */
.card{
    background:white;
    padding:35px;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

/* PROFILE IMAGE */
.profile-box{
    text-align:center;
    margin-bottom:20px;
}

.profile-box img{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid #4f8f63;
}

/* INPUTS */
input, select{
    width:100%;
    padding:12px;
    margin-top:10px;
    margin-bottom:15px;
    border:1px solid #ddd;
    border-radius:10px;
    font-size:14px;
    outline:none;
}

input:focus, select:focus{
    border-color:#4f8f63;
}

/* FILE */
input[type=file]{
    padding:10px;
    background:#f1f5f9;
}

/* BUTTON */
button{
    width:100%;
    padding:14px;
    background:#4f8f63;
    color:white;
    border:none;
    border-radius:10px;
    font-size:15px;
    cursor:pointer;
}

button:hover{
    background:#3f6f50;
}

/* MESSAGE */
.msg{
    text-align:center;
    color:red;
    margin-bottom:10px;
}

/* BACK */
.back{
    display:block;
    text-align:center;
    margin-top:15px;
    color:#4f8f63;
    text-decoration:none;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

    <div class="logo-section">
        <img src="/php/connectCulture/assets/logo2.png">
        <h1>CultureConnect</h1>
    </div>

</div>

<!-- FORM -->
<div class="wrapper">

<div class="card">

<h2 style="text-align:center;margin-bottom:15px;">My Profile</h2>

<!-- PROFILE PHOTO -->
<div class="profile-box">
    <?php if(!empty($resident['profile_photo'])) { ?>
        <img src="/php/connectCulture/uploads/<?php echo $resident['profile_photo']; ?>">
    <?php } else { ?>
        <img src="/php/connectCulture/assets/default-user.png">
    <?php } ?>
</div>

<?php if(!empty($message)){ ?>
<p class="msg"><?php echo $message; ?></p>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

<label>Change Profile Photo</label>
<input type="file" name="profile_photo">

<label>Full Name</label>
<input type="text" name="full_name" value="<?php echo htmlspecialchars($resident['full_name']); ?>">

<label>Phone</label>
<input type="text" name="phone" value="<?php echo htmlspecialchars($resident['phone']); ?>">

<label>Area</label>
<select name="area">
    <option value="">Select Area</option>
    <?php while($r = $areas->fetch_assoc()){ ?>
        <option value="<?php echo $r['area_name']; ?>"
        <?php if($resident['area'] == $r['area_name']) echo "selected"; ?>>
            <?php echo $r['area_name']; ?>
        </option>
    <?php } ?>
</select>

<label>Postal Code</label>
<input type="text" name="postal_code" value="<?php echo htmlspecialchars($resident['postal_code']); ?>">

<button type="submit">Update Profile</button>

</form>

<a class="back" href="/php/connectCulture/resident/resident_dashboard.php">
← Back to Dashboard
</a>

</div>

</div>

</body>
</html>