<?php
session_start();
include '../connect.php';

$resident_id = $_SESSION['resident_id'] ?? 0;

$search = $_GET['search'] ?? '';
$area = $_GET['area'] ?? '';
$category = $_GET['category'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$sort = $_GET['sort'] ?? 'newest';

$areas = $conn->query("SELECT area_name FROM areas ORDER BY area_name ASC");
$categories = $conn->query("SELECT category_name FROM service_categories ORDER BY category_name ASC");

$sql = "
SELECT 
    s.id,
    s.service_name,
    s.service_details,
    s.price,
    s.category,
    s.service_image,
    sm.company_name,
    sm.area,

    SUM(CASE WHEN v.vote_type='up' THEN 1 ELSE 0 END) AS upvotes,
    SUM(CASE WHEN v.vote_type='down' THEN 1 ELSE 0 END) AS downvotes,

    SUM(CASE WHEN v.resident_id=? AND v.vote_type='up' THEN 1 ELSE 0 END) -
    SUM(CASE WHEN v.resident_id=? AND v.vote_type='down' THEN 1 ELSE 0 END) AS user_vote

FROM sme_services s
JOIN smes sm ON s.sme_id = sm.id
LEFT JOIN service_votes v ON s.id = v.service_id
WHERE 1=1
";

$params = [$resident_id, $resident_id];
$types = "ii";

if ($search !== '') {
    $sql .= " AND (s.service_name LIKE ? OR s.service_details LIKE ? OR sm.company_name LIKE ?)";
    $like = "%$search%";
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
    $types .= "sss";
}

if ($area !== '') {
    $sql .= " AND sm.area = ?";
    $params[] = $area;
    $types .= "s";
}

if ($category !== '') {
    $sql .= " AND s.category = ?";
    $params[] = $category;
    $types .= "s";
}

if ($min_price !== '') {
    $sql .= " AND s.price >= ?";
    $params[] = $min_price;
    $types .= "d";
}

if ($max_price !== '') {
    $sql .= " AND s.price <= ?";
    $params[] = $max_price;
    $types .= "d";
}

$sql .= " GROUP BY s.id";

if ($sort === "price_low") {
    $sql .= " ORDER BY s.price ASC";
} elseif ($sort === "price_high") {
    $sql .= " ORDER BY s.price DESC";
} else {
    $sql .= " ORDER BY s.id DESC";
}

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$services = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Services - CultureConnect</title>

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

.navbar{
    background:white;
    padding:15px 60px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
    position:sticky;
    top:0;
    z-index:1000;
}

.logo-section{
    display:flex;
    align-items:center;
    gap:10px;
}

.logo-section img{
    width:45px;
}

.nav-links{
    display:flex;
    gap:25px;
}

.nav-links a{
    text-decoration:none;
    color:#333;
    font-weight:500;
}

.nav-links a:hover{
    color:#4f8f63;
}

.nav-right{
    display:flex;
    gap:10px;
}

.nav-btn{
    padding:10px 16px;
    border-radius:10px;
    text-decoration:none;
    background:#4f8f63;
    color:white;
    font-size:14px;
}

.logout{
    background:#dc2626;
}

.container{
    max-width:1200px;
    margin:50px auto;
    padding:0 20px;
}

.title{
    font-size:26px;
    font-weight:600;
    margin-bottom:20px;
}

.filter-box{
    background:white;
    padding:15px;
    border-radius:15px;
    box-shadow:0 8px 25px rgba(0,0,0,0.06);
    margin-bottom:20px;
}

.filter-form{
    display:grid;
    grid-template-columns:repeat(7,1fr);
    gap:10px;
}

.filter-form input,
.filter-form select{
    padding:10px;
    border-radius:8px;
    border:1px solid #ddd;
}

.filter-form button{
    background:#4f8f63;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

.grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:25px;
}

.card{
    background:white;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-6px);
}

.card img{
    width:100%;
    height:200px;
    object-fit:cover;
}

.card-body{
    padding:15px;
}

.card-body h3{
    margin-bottom:8px;
}

.card-body p{
    font-size:14px;
    color:#555;
}

.price{
    color:#4f8f63;
    font-weight:600;
    margin-top:8px;
}

.badge{
    display:inline-block;
    background:#eef2ff;
    padding:5px 8px;
    border-radius:6px;
    font-size:12px;
    margin-top:8px;
}

.category-badge{
    background:#dcfce7;
}

.vote-box{
    display:flex;
    gap:10px;
    margin-top:12px;
}

.btn{
    padding:8px 12px;
    border-radius:10px;
    text-decoration:none;
    color:white;
    font-size:14px;
}

.up{background:#16a34a;}
.down{background:#dc2626;}
.remove{background:#6b7280;}

.active{
    outline:2px solid black;
}

.empty{
    grid-column:1 / -1;
    text-align:center;
    background:white;
    padding:25px;
    border-radius:12px;
}

.footer{
    text-align:center;
    padding:30px;
    background:#111827;
    color:white;
    margin-top:60px;
}

@media(max-width:1000px){
    .filter-form{
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:900px){
    .grid{grid-template-columns:1fr 1fr;}
}

@media(max-width:600px){
    .grid{grid-template-columns:1fr;}
    .filter-form{grid-template-columns:1fr;}
    .navbar{
        flex-direction:column;
        gap:10px;
        text-align:center;
    }
}

.search_btn{
   padding:7px 50px;
    border-radius:10px;
    text-decoration:none;
    background:#4f8f63;
    color:white;
    font-size:10px;
    margin:3px;
    
}

</style>
</head>

<body>

<div class="navbar">

    <div class="logo-section">
        <a href="/php/connectCulture/resident/resident_dashboard.php">
            <img src="/php/connectCulture/assets/logo2.png" alt="Logo">
        </a>
        <h1>CultureConnect</h1>
    </div>

    <div class="nav-links">
        <a href="resident_dashboard.php">Home</a>
        <a href="/php/connectCulture/resident/view_services.php">Services</a>
        <a href="/php/connectCulture/resident/view_products.php">Products</a>
        <a href="/php/connectCulture/resident/about.php">About</a>
    </div>

    <div class="nav-right">
        <a href="/php/connectCulture/resident/resident_dashboard.php" class="nav-btn">Dashboard</a>
        <a href="/php/connectCulture/logout.php" class="nav-btn logout">Logout</a>
    </div>

</div>

<div class="container">

<div class="title">Available Cultural Services</div>



<div class="filter-box">
<form method="GET" class="filter-form">

<input type="text" name="search" placeholder="Search services..."
value="<?php echo htmlspecialchars($search); ?>">

<select name="area">
    <option value="">All Areas</option>
    <?php while($a = $areas->fetch_assoc()) { ?>
        <option value="<?php echo htmlspecialchars($a['area_name']); ?>"
            <?php if($area == $a['area_name']) echo "selected"; ?>>
            <?php echo htmlspecialchars($a['area_name']); ?>
        </option>
    <?php } ?>
</select>

<select name="category">
    <option value="">All Categories</option>
    <?php while($c = $categories->fetch_assoc()) { ?>
        <option value="<?php echo htmlspecialchars($c['category_name']); ?>"
            <?php if($category == $c['category_name']) echo "selected"; ?>>
            <?php echo htmlspecialchars($c['category_name']); ?>
        </option>
    <?php } ?>
</select>

<input type="number" name="min_price" placeholder="Min Price"
value="<?php echo htmlspecialchars($min_price); ?>">

<input type="number" name="max_price" placeholder="Max Price"
value="<?php echo htmlspecialchars($max_price); ?>">

<select name="sort">
    <option value="newest" <?php if($sort == 'newest') echo "selected"; ?>>Newest</option>
    <option value="price_low" <?php if($sort == 'price_low') echo "selected"; ?>>Low → High</option>
    <option value="price_high" <?php if($sort == 'price_high') echo "selected"; ?>>High → Low</option>
</select>



</form>
<button class="search_btn" type="submit">Search</button>
</div>

<div class="grid">

<?php if($services->num_rows > 0) { ?>

<?php while($row = $services->fetch_assoc()) { ?>

<div class="card">

<?php if(!empty($row['service_image'])) { ?>
<img src="/php/connectCulture/uploads/<?php echo htmlspecialchars($row['service_image']); ?>">
<?php } ?>

<div class="card-body">

<h3><?php echo htmlspecialchars($row['service_name']); ?></h3>

<p><?php echo htmlspecialchars($row['service_details']); ?></p>

<div class="price">£<?php echo htmlspecialchars($row['price']); ?></div>

<?php if(!empty($row['category'])) { ?>
    <div class="badge category-badge"><?php echo htmlspecialchars($row['category']); ?></div>
<?php } ?>

<div class="badge"><?php echo htmlspecialchars($row['company_name']); ?></div>
<div class="badge"><?php echo htmlspecialchars($row['area']); ?></div>

<p style="margin-top:8px;">
👍 <?php echo (int)$row['upvotes']; ?> |
👎 <?php echo (int)$row['downvotes']; ?>
</p>

<div class="vote-box">

<a href="vote_services.php?service_id=<?php echo $row['id']; ?>&type=up"
class="btn up <?php if($row['user_vote'] > 0) echo 'active'; ?>">👍</a>

<a href="vote_services.php?service_id=<?php echo $row['id']; ?>&type=down"
class="btn down <?php if($row['user_vote'] < 0) echo 'active'; ?>">👎</a>

<a href="vote_services.php?service_id=<?php echo $row['id']; ?>&type=remove"
class="btn remove">❌</a>

</div>

</div>

</div>

<?php } ?>

<?php } else { ?>

<p class="empty">No services found.</p>

<?php } ?>

</div>

</div>

<div class="footer">
    <p>© 2026 CultureConnect | Connecting Communities Through Culture</p>
</div>

</body>
</html>