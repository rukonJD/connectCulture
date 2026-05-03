<?php
session_start();
include '../connect.php';

$search = $_GET['search'] ?? '';
$area = $_GET['area'] ?? '';
$category = $_GET['category'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$sort = $_GET['sort'] ?? 'newest';

$areas = $conn->query("SELECT area_name FROM areas ORDER BY area_name ASC");
$categories = $conn->query("SELECT category_name FROM product_categories ORDER BY category_name ASC");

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

    COALESCE(SUM(CASE WHEN v.vote_type='up' THEN 1 ELSE 0 END),0) AS upvotes,
    COALESCE(SUM(CASE WHEN v.vote_type='down' THEN 1 ELSE 0 END),0) AS downvotes

FROM sme_products p
JOIN smes s ON p.sme_id = s.id
LEFT JOIN product_votes v ON p.id = v.product_id
WHERE 1=1
";

$params = [];
$types = "";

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

if ($sort == "price_low") {
    $sql .= " ORDER BY p.price ASC";
} elseif ($sort == "price_high") {
    $sql .= " ORDER BY p.price DESC";
} else {
    $sql .= " ORDER BY p.id DESC";
}

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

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

/* NAVBAR */
.navbar{
    position:sticky;
    top:0;
    background:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 60px;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
}

.logo{
    font-size:22px;
    font-weight:600;
}

.nav-links{
    display:flex;
    gap:15px;
}

.nav-links a{
    text-decoration:none;
    color:#374151;
    padding:8px 12px;
    border-radius:8px;
}

.nav-links a:hover{
    background:#f1f5f9;
}

.btn-login{
    background:#4f8f63;
    color:white !important;
}

/* CONTAINER */
.container{
    max-width:1200px;
    margin:40px auto;
    padding:0 20px;
}

/* FILTER */
.filter{
    background:white;
    padding:20px;
    border-radius:12px;
    margin-bottom:30px;
}

.filter form{
    display:grid;
    grid-template-columns:repeat(6,1fr);
    gap:10px;
}

input,select{
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
}

button{
    background:#4f8f63;
    color:white;
    border:none;
    border-radius:8px;
}

/* GRID */
.product-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(260px,1fr));
    gap:25px;
}

/* CARD */
.product-card{
    background:white;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    transition:0.3s;
    cursor:pointer;
}

.product-card:hover{
    transform:translateY(-6px);
}

.product-image{
    width:100%;
    height:200px;
    overflow:hidden;
}

.product-image img{
    width:100%;
    height:100%;
    object-fit:cover;
}

.card-body{
    padding:15px;
}

.desc{
    font-size:13px;
    color:#555;
    height:40px;
    overflow:hidden;
}

.price{
    color:green;
    font-weight:bold;
    margin-top:8px;
}

.badge{
    display:inline-block;
    background:#eef2ff;
    padding:5px 8px;
    border-radius:6px;
    font-size:12px;
    margin-top:6px;
}

.category{
    background:#dcfce7;
}

.votes{
    margin-top:10px;
    border-top:1px solid #eee;
    padding-top:8px;
}

a{
    text-decoration:none;
    color:inherit;
}

.footer {
    text-align:center;
    padding:25px;
    background:#111827;
    color:white;
    margin-top:50px;
}
</style>
</head>

<body>

<div class="navbar">
    <div class="logo">CultureConnect</div>

    <div class="nav-links">
        <a href="../index.php">Home</a>
        <a href="view_products.php">Products</a>
        <a href="view_services.php">Services</a>
        <a href="../about.php">About</a>
        <a href="../login.php" class="btn-login">Login</a>
    </div>
</div>

<div class="container">

<div class="filter">
<form method="GET">

<input type="text" name="search" placeholder="Search..." value="<?php echo $search; ?>">

<select name="area">
<option value="">All Areas</option>
<?php while($a = $areas->fetch_assoc()){ ?>
<option value="<?php echo $a['area_name']; ?>" <?php if($area==$a['area_name']) echo "selected"; ?>>
<?php echo $a['area_name']; ?>
</option>
<?php } ?>
</select>

<select name="category">
<option value="">All Categories</option>
<?php while($c = $categories->fetch_assoc()){ ?>
<option value="<?php echo $c['category_name']; ?>" <?php if($category==$c['category_name']) echo "selected"; ?>>
<?php echo $c['category_name']; ?>
</option>
<?php } ?>
</select>

<input type="number" name="min_price" placeholder="Min Price" value="<?php echo $min_price; ?>">
<input type="number" name="max_price" placeholder="Max Price" value="<?php echo $max_price; ?>">

<select name="sort">
<option value="newest">Newest</option>
<option value="price_low">Low → High</option>
<option value="price_high">High → Low</option>
</select>

<button type="submit">Search</button>

</form>
</div>

<div class="product-grid">

<?php if($products->num_rows > 0){ ?>

<?php while($row = $products->fetch_assoc()){ ?>

<a href="/php/connectCulture/home/product_detail.php?id=<?php echo $row['id']; ?>">

<div class="product-card">

<div class="product-image">
<img src="/php/connectCulture/uploads/<?php echo $row['product_image']; ?>">
</div>

<div class="card-body">

<h3><?php echo $row['product_name']; ?></h3>

<p class="desc"><?php echo $row['product_details']; ?></p>

<div class="price">£<?php echo $row['price']; ?></div>

<div class="badge category"><?php echo $row['category']; ?></div>

<div class="badge"><?php echo $row['company_name']; ?></div>
<div class="badge"><?php echo $row['area']; ?></div>

<div class="votes">
👍 <?php echo (int)$row['upvotes']; ?> 
👎 <?php echo (int)$row['downvotes']; ?>
</div>

</div>

</div>

</a>

<?php } ?>

<?php } else { ?>

<p>No products found</p>

<?php } ?>

</div>

</div>

<div class="footer">
    <p>© 2026 CultureConnect | Explore Local Services</p>
</div>

</body>
</html>