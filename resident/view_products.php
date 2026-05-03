<?php
session_start();
require_once '../connect.php';

if (!isset($_SESSION['resident_id'])) {
    header("Location: /php/connectCulture/login.php");
    exit();
}

$resident_id = $_SESSION['resident_id'];

$search = $_GET['search'] ?? '';
$area = $_GET['area'] ?? '';
$category = $_GET['category'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$sort = $_GET['sort'] ?? 'newest';

$areas = $conn->query("SELECT area_name FROM areas ORDER BY area_name ASC");
$categories = $conn->query("SELECT category_name FROM product_categories ORDER BY category_name ASC");

/* QUERY */
$sql = "
SELECT 
    p.id,
    p.product_name,
    p.price,
    p.product_details,
    p.product_image,
    p.category,
    s.company_name,
    s.area,

    SUM(CASE WHEN v.vote_type='up' THEN 1 ELSE 0 END) AS upvotes,
    SUM(CASE WHEN v.vote_type='down' THEN 1 ELSE 0 END) AS downvotes,

    SUM(CASE WHEN v.resident_id=? AND v.vote_type='up' THEN 1 ELSE 0 END) -
    SUM(CASE WHEN v.resident_id=? AND v.vote_type='down' THEN 1 ELSE 0 END) AS user_vote

FROM sme_products p
INNER JOIN smes s ON p.sme_id = s.id
LEFT JOIN product_votes v ON p.id = v.product_id
WHERE 1=1
";

$params = [$resident_id, $resident_id];
$types = "ii";

if ($search !== '') {
    $sql .= " AND (p.product_name LIKE ? OR p.product_details LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $types .= "ss";
}

if ($area !== '') {
    $sql .= " AND s.area = ?";
    $params[] = $area;
    $types .= "s";
}

if ($category !== '') {
    $sql .= " AND p.category = ?";
    $params[] = $category;
    $types .= "s";
}

if ($min_price !== '') {
    $sql .= " AND p.price >= ?";
    $params[] = $min_price;
    $types .= "d";
}

if ($max_price !== '') {
    $sql .= " AND p.price <= ?";
    $params[] = $max_price;
    $types .= "d";
}

$sql .= " GROUP BY p.id";

if ($sort === "price_low") {
    $sql .= " ORDER BY p.price ASC";
} elseif ($sort === "price_high") {
    $sql .= " ORDER BY p.price DESC";
} else {
    $sql .= " ORDER BY p.id DESC";
}

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$products = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Products - CultureConnect</title>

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

.nav-btn:hover{
    opacity:0.9;
}

.logout{
    background:#dc2626;
}

/* CONTENT */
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

/* SEARCH CARD */
.search-card{
    background:white;
    padding:20px;
    border-radius:16px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
    margin-bottom:30px;
}

.search-form{
    display:grid;
    grid-template-columns:repeat(6,1fr);
    gap:10px;
}

input, select{
    padding:10px;
    border-radius:10px;
    border:1px solid #ddd;
    outline:none;
}

button{
    background:#4f8f63;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
}

/* PRODUCTS GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:25px;
}

/* CARD */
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

.price{
    font-weight:600;
    color:#4f8f63;
    margin-top:5px;
}

.category-badge{
    display:inline-block;
    background:#dcfce7;
    padding:5px 8px;
    border-radius:6px;
    font-size:12px;
    margin-top:8px;
}

/* VOTES */
.vote-box{
    display:flex;
    gap:10px;
    margin-top:10px;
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

/* RESPONSIVE */
@media(max-width:900px){
    .grid{grid-template-columns:1fr 1fr;}
    .search-form{grid-template-columns:1fr;}
}

@media(max-width:600px){
    .grid{grid-template-columns:1fr;}
}

/* FOOTER */
.footer{
    text-align:center;
    padding:30px;
    background:#111827;
    color:white;
    margin-top:60px;
}

</style>
</head>

<body>

<!-- NAVBAR -->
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

<div class="title">Explore Products</div>

<!-- SEARCH -->
<div class="search-card">

<form method="GET" class="search-form">

<input type="text" name="search" placeholder="Search products"
value="<?php echo htmlspecialchars($search); ?>">

<select name="area">
<option value="">Area</option>
<?php while($a = $areas->fetch_assoc()) { ?>
<option value="<?php echo htmlspecialchars($a['area_name']); ?>" <?php if($area==$a['area_name']) echo 'selected'; ?>>
<?php echo htmlspecialchars($a['area_name']); ?>
</option>
<?php } ?>
</select>

<select name="category">
<option value="">Category</option>
<?php while($c = $categories->fetch_assoc()) { ?>
<option value="<?php echo htmlspecialchars($c['category_name']); ?>" <?php if($category==$c['category_name']) echo 'selected'; ?>>
<?php echo htmlspecialchars($c['category_name']); ?>
</option>
<?php } ?>
</select>

<input type="number" name="min_price" placeholder="Min"
value="<?php echo htmlspecialchars($min_price); ?>">

<input type="number" name="max_price" placeholder="Max"
value="<?php echo htmlspecialchars($max_price); ?>">

<select name="sort">
<option value="newest" <?php if($sort=="newest") echo "selected"; ?>>Newest</option>
<option value="price_low" <?php if($sort=="price_low") echo "selected"; ?>>Low → High</option>
<option value="price_high" <?php if($sort=="price_high") echo "selected"; ?>>High → Low</option>
</select>

<button type="submit">Search</button>

</form>

</div>

<!-- PRODUCTS -->
<div class="grid">

<?php while($row = $products->fetch_assoc()) { ?>

<div class="card">

<?php if(!empty($row['product_image'])) { ?>
<img src="/php/connectCulture/uploads/<?php echo htmlspecialchars($row['product_image']); ?>">
<?php } ?>

<div class="card-body">

<h3><?php echo htmlspecialchars($row['product_name']); ?></h3>

<p><?php echo htmlspecialchars($row['product_details']); ?></p>

<div class="price">£<?php echo htmlspecialchars($row['price']); ?></div>

<?php if(!empty($row['category'])) { ?>
<div class="category-badge"><?php echo htmlspecialchars($row['category']); ?></div>
<?php } ?>

<br>

<small>
<?php echo htmlspecialchars($row['company_name']); ?> | <?php echo htmlspecialchars($row['area']); ?>
</small>

<p style="margin-top:8px;">
👍 <?php echo (int)$row['upvotes']; ?> |
👎 <?php echo (int)$row['downvotes']; ?>
</p>

<div class="vote-box">

<a href="vote_products.php?product_id=<?php echo $row['id']; ?>&type=up"
class="btn up <?php if($row['user_vote'] > 0) echo 'active'; ?>">👍</a>

<a href="vote_products.php?product_id=<?php echo $row['id']; ?>&type=down"
class="btn down <?php if($row['user_vote'] < 0) echo 'active'; ?>">👎</a>

<a href="vote_products.php?product_id=<?php echo $row['id']; ?>&type=remove"
class="btn remove">❌</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

<!-- ABOUT SECTION -->
<div style="max-width:1000px;margin:60px auto;padding:0 20px;">

    <div style="
        background:white;
        padding:40px;
        border-radius:18px;
        box-shadow:0 10px 30px rgba(0,0,0,0.08);
        text-align:center;
    ">

        <h2 style="font-size:28px;margin-bottom:10px;color:#111827;">
            About CultureConnect
        </h2>

        <p style="color:#6b7280;line-height:1.7;font-size:15px;">
            CultureConnect is a community platform designed to connect residents with local cultural services, 
            creative experiences, and handmade products. Our mission is to promote cultural growth, support 
            small businesses, and bring communities closer together through art, tradition, and innovation.
        </p>

        <div style="margin-top:25px;display:flex;justify-content:center;gap:20px;flex-wrap:wrap;">

            <div style="padding:15px 20px;background:#f8fafc;border-radius:12px;">
                <h3 style="color:#4f8f63;">500+</h3>
                <p style="font-size:13px;color:#6b7280;">Cultural Services</p>
            </div>

            <div style="padding:15px 20px;background:#f8fafc;border-radius:12px;">
                <h3 style="color:#4f8f63;">300+</h3>
                <p style="font-size:13px;color:#6b7280;">Local Products</p>
            </div>

            <div style="padding:15px 20px;background:#f8fafc;border-radius:12px;">
                <h3 style="color:#4f8f63;">1000+</h3>
                <p style="font-size:13px;color:#6b7280;">Community Members</p>
            </div>

        </div>

    </div>

</div>

<!-- FOOTER -->
<div class="footer">
    <p>© 2026 CultureConnect | Connecting Communities Through Culture</p>
</div>

</body>
</html>