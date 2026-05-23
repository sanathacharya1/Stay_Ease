<?php
session_start();
include("includes/db.php");

/* FILTERS */

$location  = $_GET['location'] ?? '';
$gender    = $_GET['gender'] ?? '';
$room_type = $_GET['room_type'] ?? '';
$sort      = $_GET['sort'] ?? '';

$query = "SELECT * FROM pg_listings WHERE status='active'";

if($location != ''){
    $location = mysqli_real_escape_string($conn,$location);
    $query .= " AND location LIKE '%$location%'";
}

if($gender != ''){
    $gender = mysqli_real_escape_string($conn,$gender);
    $query .= " AND gender='$gender'";
}

if($room_type != ''){
    $room_type = mysqli_real_escape_string($conn,$room_type);
    $query .= " AND room_type='$room_type'";
}

if($sort == "low"){
    $query .= " ORDER BY price ASC";
}
elseif($sort == "high"){
    $query .= " ORDER BY price DESC";
}
else{
    $query .= " ORDER BY pg_id DESC";
}

$result = mysqli_query($conn,$query);

$total = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Browse PG | StayEase</title>

<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/search.css">

</head>

<body>

<?php include("includes/navbar.php"); ?>


<section class="hero-search">

<div class="container">

<div class="hero-content">

<div class="badge">
Verified Premium Stays
</div>

<h1>
Find Your Perfect <span>Premium PG</span>
</h1>

<p>
Explore fully verified PGs with premium facilities, modern rooms, secure stays and smooth booking experiences.
</p>

</div>

<div class="filter-box">

<form method="GET" class="filter-form">

<input type="text"
name="location"
placeholder="Search location..." 
value="<?php echo htmlspecialchars($location); ?>" >

<select name="gender" >

<option value="">All Gender</option>

<option value="Male"
<?php if($gender=="Male") echo "selected"; ?>>
Male
</option>

<option value="Female"
<?php if($gender=="Female") echo "selected"; ?>>
Female
</option>

<option value="Unisex"
<?php if($gender=="Unisex") echo "selected"; ?>>
Unisex
</option>

</select>

<select name="room_type" >

<option value="">Room Type</option>

<option value="Single"
<?php if($room_type=="Single") echo "selected"; ?>>
Single
</option>

<option value="Double"
<?php if($room_type=="Double") echo "selected"; ?>>
Double
</option>

<option value="Triple"
<?php if($room_type=="Triple") echo "selected"; ?>>
Triple
</option>

</select>

<select name="sort">

<option value="">Sort By</option>

<option value="low"
<?php if($sort=="low") echo "selected"; ?>>
Price Low → High
</option>

<option value="high"
<?php if($sort=="high") echo "selected"; ?>>
Price High → Low
</option>

</select>

<button class="btn btn-primary">
Apply Filters
</button>

</form>

</div>

</div>

</section>

<section class="section">

<div class="container">

<div class="results-head">

<div>

<h2><?php echo $total; ?> Premium Stays Found</h2>

<p>
Modern stays tailored for students & professionals
</p>

</div>

</div>

<?php if($total > 0){ ?>

<div class="pg-grid">

<?php
while($row=mysqli_fetch_assoc($result)){

$pg_id = $row['pg_id'];

$img_query = mysqli_query($conn,
"SELECT image FROM pg_images WHERE pg_id='$pg_id' LIMIT 1");

$img = mysqli_fetch_assoc($img_query);

$image = !empty($img['image'])
? "uploads/".$img['image']
: "uploads/default.png";

$user_id = $_SESSION['user_id'] ?? 0;

$check = mysqli_query($conn,
"SELECT * FROM wishlist
WHERE user_id='$user_id'
AND pg_id='$pg_id'");

$isWishlisted = mysqli_num_rows($check) > 0;
?>

<div class="card pg-card">

<div class="pg-image-wrap">

<a class="wishlist-btn"
href="toggle_wishlist.php?pg_id=<?php echo $pg_id; ?>">

<?php echo $isWishlisted ? "❤️" : "🤍"; ?>

</a>

<img src="<?php echo $image; ?>" class="pg-image">

</div>

<div class="pg-body">

<div class="pg-top">

<div>

<h3 class="pg-title">
<?php echo htmlspecialchars($row['pg_name']); ?>
</h3>

<div class="pg-location">
📍 <?php echo htmlspecialchars($row['location']); ?>
</div>

</div>

<div class="rating">
★ 4.8
</div>

</div>

<div class="pg-features">

<div class="feature">
<?php echo htmlspecialchars($row['room_type']); ?>
</div>

<div class="feature">
<?php echo htmlspecialchars($row['gender']); ?>
</div>

<div class="feature">
WiFi
</div>

<div class="feature">
Food
</div>

</div>

<div class="pg-bottom">

<div class="price">
₹<?php echo $row['price']; ?>
<span>/month</span>
</div>

<a href="pg_details.php?pg_id=<?php echo $pg_id; ?>"
class="btn btn-dark">

View Details

</a>

</div>

</div>

</div>

<?php } ?>

</div>

<?php } else { ?>

<div class="empty-state">

<h3>No PGs Found</h3>

<p>
Try changing filters or searching another location.
</p>

</div>

<?php } ?>

</div>

</section>

<?php include("includes/footer.php"); ?>

<script src="assets/js/app.js"></script>

</body>
</html>