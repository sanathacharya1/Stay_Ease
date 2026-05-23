<?php
session_start();
include("includes/db.php");

if(!isset($_GET['pg_id'])){
    die("PG not found");
}

$pg_id = intval($_GET['pg_id']);

$query = mysqli_query($conn,"
SELECT * FROM pg_listings
WHERE pg_id='$pg_id'
AND status='active'
");

$row = mysqli_fetch_assoc($query);

if(!$row){
    die("Invalid PG ID");
}

$user_id = $_SESSION['user_id'] ?? 0;
/* ================= WISHLIST CHECK ================= */

$is_wishlist = false;

if($user_id){

$wish_check = mysqli_query($conn,"
SELECT * FROM wishlist
WHERE user_id='$user_id'
AND pg_id='$pg_id'
");

$is_wishlist = mysqli_num_rows($wish_check) > 0;

}

/* ALL IMAGES */
$images = mysqli_query($conn,"
SELECT * FROM pg_images
WHERE pg_id='$pg_id'
");

/* AVG RATING */
$avg_query = mysqli_query($conn,"
SELECT AVG(rating) as avg_rating,
COUNT(*) as total_reviews
FROM reviews
WHERE pg_id='$pg_id'
");

$avg = mysqli_fetch_assoc($avg_query);
$average = round($avg['avg_rating'],1);
$total_reviews = $avg['total_reviews'];

/* REVIEW ELIGIBILITY */
$check = mysqli_query($conn,"
SELECT booking_id FROM bookings
WHERE user_id='$user_id'
AND pg_id='$pg_id'
AND booking_status='Confirmed'
");

$already = mysqli_query($conn,"
SELECT * FROM reviews
WHERE user_id='$user_id'
AND pg_id='$pg_id'
");

/* DATE LIMITS */
$today = date('Y-m-d');
$max_date = date('Y-m-d', strtotime('+2 months'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?php echo $row['pg_name']; ?> | StayEase</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Inter,Segoe UI,sans-serif;
}

body{
background:
radial-gradient(circle at top left,#eef2ff,#ffffff 40%,#f8fafc 100%);
color:#111827;
min-height:100vh;
}

/* NAVBAR */
.navbar{
position:sticky;
top:0;
width:100%;
z-index:1000;
display:flex;
justify-content:space-between;
align-items:center;
padding:18px 42px;
background:rgba(255,255,255,.82);
backdrop-filter:blur(18px);
border-bottom:1px solid rgba(255,255,255,.9);
box-shadow:0 10px 35px rgba(15,23,42,.06);
}



.logo{
font-size:28px;
font-weight:800;
color:#111827;
}

.logo span{
color:#4f46e5;
}

.nav-links{
display:flex;
gap:12px;
flex-wrap:wrap;
}

.nav-links a{
text-decoration:none;
padding:10px 16px;
border-radius:12px;
font-size:14px;
font-weight:700;
color:#374151;
transition:.25s;
}
.nav-left{
display:flex;
align-items:center;
gap:14px;
}

.back-btn{
width:44px;
height:44px;
display:flex;
align-items:center;
justify-content:center;
text-decoration:none;
border-radius:14px;
background:white;
color:#111827;
font-size:22px;
font-weight:900;
box-shadow:0 10px 25px rgba(0,0,0,.06);
transition:.25s;
}

.back-btn:hover{
transform:translateY(-2px);
background:#eef2ff;
color:#4f46e5;
}

.nav-links a:hover{
background:#eef2ff;
color:#4f46e5;
}

/* MAIN */
.container{
max-width:1280px;
margin:auto;
padding:34px 22px 60px;
}

/* HERO CARD */
.main-card{
background:rgba(255,255,255,.88);
border:1px solid rgba(255,255,255,.9);
border-radius:30px;
padding:28px;
box-shadow:0 20px 50px rgba(15,23,42,.08);
}

.grid{
display:grid;
grid-template-columns:1.1fr .9fr;
gap:32px;
}

@media(max-width:980px){
.grid{
grid-template-columns:1fr;
}
}

/* SLIDER */
.slider-wrap{
position:relative;
}

.slider{
height:460px;
border-radius:26px;
overflow:hidden;
background:#f3f4f6;
}

.slide{
width:100%;
height:460px;
object-fit:cover;
display:none;
}

.slide.active{
display:block;
animation:fade .35s ease;
}

@keyframes fade{
from{opacity:.4}
to{opacity:1}
}

.dots{
display:flex;
justify-content:center;
gap:8px;
margin-top:14px;
}

.dot{
width:10px;
height:10px;
border-radius:50%;
background:#cbd5e1;
cursor:pointer;
transition:.25s;
}

.dot.active{
width:28px;
border-radius:20px;
background:#4f46e5;
}

.thumbnails{
display:flex;
gap:10px;
margin-top:16px;
overflow-x:auto;
padding-bottom:4px;
}

.thumbnails::-webkit-scrollbar{
height:6px;
}

.thumbnails::-webkit-scrollbar-thumb{
background:#d1d5db;
border-radius:10px;
}

.thumb{
width:88px;
height:70px;
border-radius:14px;
object-fit:cover;
cursor:pointer;
opacity:.72;
transition:.25s;
border:2px solid transparent;
}

.thumb:hover{
opacity:1;
transform:translateY(-2px);
border-color:#4f46e5;
}

/* RIGHT SIDE */
.pg-name{
font-size:38px;
font-weight:800;
line-height:1.15;
margin-bottom:10px;
color:#111827;
}

.price{
font-size:34px;
font-weight:800;
color:#059669;
margin-bottom:18px;
}

.meta{
display:grid;
grid-template-columns:1fr 1fr;
gap:14px;
margin-bottom:18px;
}

.meta-box{
background:#f8fafc;
border:1px solid #eef2f7;
padding:14px;
border-radius:18px;
font-size:14px;
line-height:1.7;
color:#475569;
}

.meta-box b{
color:#111827;
}

/* BADGES */
.section-title{
font-size:18px;
font-weight:800;
margin:20px 0 12px;
color:#111827;
}

.badges{
display:flex;
flex-wrap:wrap;
gap:10px;
}

.badge{
padding:10px 14px;
border-radius:999px;
font-size:13px;
font-weight:700;
background:#eef2ff;
color:#4338ca;
}

/* DESC */
.desc{
background:#f8fafc;
padding:18px;
border-radius:20px;
line-height:1.8;
font-size:15px;
color:#475569;
border:1px solid #eef2f7;
}

/* FORM */
.form-box{
margin-top:22px;
padding:18px;
border-radius:22px;
background:#f8fafc;
border:1px solid #eef2f7;
}

label{
display:block;
font-size:14px;
font-weight:700;
margin-bottom:8px;
color:#111827;
}

input[type=date],
textarea{
width:100%;
padding:13px 14px;
border:1px solid #dbe2ea;
border-radius:14px;
outline:none;
font-size:15px;
background:white;
transition:.2s;
}

input[type=date]:focus,
textarea:focus{
border-color:#6366f1;
box-shadow:0 0 0 4px rgba(99,102,241,.10);
}

textarea{
min-height:120px;
resize:vertical;
}

/* BUTTONS */
.actions{
display:flex;
gap:14px;
flex-wrap:wrap;
margin-top:18px;
}

.btn{
border:none;
text-decoration:none;
padding:15px 22px;
border-radius:18px;
font-weight:800;
font-size:14px;
cursor:pointer;
transition:.28s;
display:inline-flex;
align-items:center;
justify-content:center;
gap:10px;
position:relative;
overflow:hidden;
}

.btn:hover{
transform:translateY(-3px);
}

.btn-primary{
background:linear-gradient(135deg,#4f46e5,#7c3aed);
color:white;
box-shadow:0 15px 30px rgba(79,70,229,.20);
}

.btn-primary:hover{
box-shadow:0 20px 40px rgba(79,70,229,.28);
}

.btn-secondary{
background:#eef2ff;
color:#4338ca;
}

.btn-secondary:hover{
background:#dbeafe;
}


.btn-danger{
background:#fee2e2;
color:#991b1b;
}

.btn-danger:hover{
background:#fecaca;
}

.wishlist-btn{
background:white;
border:1px solid #e2e8f0;
color:#111827;
box-shadow:0 10px 24px rgba(15,23,42,.05);
}

.wishlist-btn:hover{
background:#fff1f2;
color:#e11d48;
border-color:#fecdd3;
}

.wishlist-active{
background:linear-gradient(135deg,#e11d48,#f43f5e);
color:white;
border:none;
}

.wishlist-active:hover{
box-shadow:0 15px 30px rgba(244,63,94,.25);
}

/* REVIEWS */
.review-card{
margin-top:28px;
background:rgba(255,255,255,.88);
border-radius:28px;
padding:28px;
box-shadow:0 18px 45px rgba(15,23,42,.06);
}

.review-head{
display:flex;
justify-content:space-between;
align-items:center;
gap:12px;
flex-wrap:wrap;
margin-bottom:18px;
}

.review-head h2{
font-size:28px;
font-weight:800;
}

.avg{
font-size:14px;
color:#6b7280;
font-weight:700;
}

.review{
padding:18px;
border:1px solid #eef2f7;
border-radius:20px;
background:#f8fafc;
margin-top:14px;
}

.review-top{
display:flex;
justify-content:space-between;
align-items:center;
gap:10px;
flex-wrap:wrap;
margin-bottom:8px;
}

.review-name{
font-weight:800;
color:#111827;
}

.review-stars{
font-size:14px;
letter-spacing:1px;
color:#f59e0b;
}

.review-text{
font-size:15px;
line-height:1.8;
color:#475569;
margin-bottom:8px;
}

.review-date{
font-size:13px;
color:#94a3b8;
}

/* SMALL STAR PICKER */
.star-picker{
display:flex;
gap:8px;
margin:14px 0;
}

.star{
font-size:26px;
cursor:pointer;
transition:.2s;
user-select:none;
color:#cbd5e1;
line-height:1;
}

.star.active{
color:#f59e0b;
transform:scale(1.06);
}

/* EMPTY */
.empty{
padding:24px;
border-radius:18px;
background:#f8fafc;
color:#64748b;
text-align:center;
margin-top:12px;
}

/* MOBILE */
@media(max-width:768px){

.navbar{
padding:16px 18px;
flex-direction:column;
gap:12px;
}

.container{
padding:22px 14px 50px;
}

.main-card,
.review-card{
padding:18px;
border-radius:24px;
}

.pg-name{
font-size:28px;
}

.price{
font-size:28px;
}

.meta{
grid-template-columns:1fr;
}

.slider,
.slide{
height:300px;
}

}

/* ================= FOOTER ================= */

.footer{
margin-top:70px;
background:#0f172a;
padding:70px 24px 30px;
color:white;
}

.footer-grid{
max-width:1280px;
margin:auto;
display:grid;
grid-template-columns:2fr 1fr 1fr;
gap:40px;
margin-bottom:40px;
}

.footer-logo{
font-size:34px;
font-weight:900;
margin-bottom:16px;
}

.footer-logo span{
background:linear-gradient(135deg,#6366f1,#8b5cf6);
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.footer-text{
color:#cbd5e1;
line-height:1.9;
font-size:15px;
max-width:500px;
}

.footer h3{
margin-bottom:18px;
font-size:18px;
}

.footer-links{
display:flex;
flex-direction:column;
gap:14px;
}

.footer-links a{
color:#cbd5e1;
text-decoration:none;
transition:.25s;
}

.footer-links a:hover{
color:white;
transform:translateX(4px);
}

.footer-bottom{
border-top:1px solid rgba(255,255,255,.08);
padding-top:24px;
text-align:center;
color:#94a3b8;
font-size:14px;
max-width:1280px;
margin:auto;
}

@media(max-width:768px){

.footer-grid{
grid-template-columns:1fr;
}

.footer{
padding:55px 18px 24px;
}

}

</style>
</head>
<body>


<!-- ================= NAVBAR ================= -->

<div class="navbar">

<div class="nav-left">

<a href="javascript:history.back()" class="back-btn">
←
</a>

<div class="logo">
Stay<span>Ease</span>
</div>

</div>

<div class="nav-links">

<a href="index.php">Home</a>

<a href="search.php">Browse PG</a>

<a href="wishlist.php">Wishlist</a>

<a href="messages.php">Messages</a>

<a href="profile.php">Profile</a>

</div>

</div>

<div class="container">

<!-- MAIN -->
<div class="main-card">

<div class="grid">

<!-- LEFT -->
<div>

<div class="slider">

<?php
$i=0;
$count=0;

while($img=mysqli_fetch_assoc($images)){
$count++;
?>
<img src="uploads/<?php echo $img['image']; ?>" class="slide <?php if($i==0) echo 'active'; ?>">
<?php $i++; } ?>

<?php if($count==0){ ?>
<img src="uploads/default.png" class="slide active">
<?php } ?>

</div>

<div class="dots"></div>

<div class="thumbnails">

<?php
$images2=mysqli_query($conn,"SELECT * FROM pg_images WHERE pg_id='$pg_id'");
$j=0;

while($img=mysqli_fetch_assoc($images2)){
?>

<img src="uploads/<?php echo $img['image']; ?>" class="thumb" onclick="showSlide(<?php echo $j; ?>)">

<?php $j++; } ?>

<?php if($j==0){ ?>
<img src="uploads/default.png" class="thumb">
<?php } ?>

</div>

</div>

<!-- RIGHT -->
<div>

<h1 class="pg-name"><?php echo $row['pg_name']; ?></h1>

<div class="price">₹<?php echo $row['price']; ?>/month</div>

<div class="meta">

<div class="meta-box">
📍 <b>Location:</b><br><?php echo $row['location']; ?>
</div>

<div class="meta-box">
🏠 <b>Address:</b><br><?php echo $row['address']; ?>
</div>

<div class="meta-box">
🛏 <b>Room Type:</b><br><?php echo $row['room_type']; ?>
</div>

<div class="meta-box">
👤 <b>Gender:</b><br><?php echo $row['gender']; ?>
</div>

<div class="meta-box">
🚪 <b>Available Rooms:</b><br><?php echo $row['available_rooms']; ?>
</div>

<div class="meta-box">
⭐ <b>Rating:</b><br><?php echo $average ?: "0"; ?> / 5 (<?php echo $total_reviews; ?>)
</div>

</div>

<?php if(!empty($row['facilities'])){ ?>

<div class="section-title">Facilities</div>

<div class="badges">

<?php
$facilities = explode(",", $row['facilities']);
foreach($facilities as $facility){
?>

<span class="badge"><?php echo trim($facility); ?></span>

<?php } ?>

</div>

<?php } ?>

<?php if(!empty($row['description'])){ ?>

<div class="section-title">Description</div>

<div class="desc">
<?php echo nl2br($row['description']); ?>
</div>

<?php } ?>

<div class="form-box">

<?php if($row['available_rooms'] <= 0){ ?>

<div class="actions">

<button class="btn btn-danger">
No Rooms Available
</button>

<a href="contact.php?pg_id=<?php echo $row['pg_id']; ?>" class="btn btn-secondary">
💬 Contact Owner
</a>

<?php if(isset($_SESSION['user_id'])){ ?>

<a
href="toggle_wishlist.php?pg_id=<?php echo $row['pg_id']; ?>"
class="btn <?php echo $is_wishlist ? 'wishlist-active' : 'wishlist-btn'; ?>"
>

<?php if($is_wishlist){ ?>

❤️ Remove Wishlist

<?php } else { ?>

🤍 Add Wishlist

<?php } ?>

</a>

<?php } ?>

</div>

<?php } else { ?>

<?php if(isset($_SESSION['user_id'])){ ?>

<form action="payment.php" method="GET">

<input type="hidden" name="pg_id" value="<?php echo $row['pg_id']; ?>">

<label>Select Check-in Date</label>

<input
type="date"
name="check_in_date"
min="<?php echo $today; ?>"
max="<?php echo $max_date; ?>"
required
>

<div class="actions">

<button type="submit" class="btn btn-primary">
⚡ Book Now
</button>

<a href="contact.php?pg_id=<?php echo $row['pg_id']; ?>" class="btn btn-secondary">
💬 Contact Owner
</a>

<a
href="toggle_wishlist.php?pg_id=<?php echo $row['pg_id']; ?>"
class="btn <?php echo $is_wishlist ? 'wishlist-active' : 'wishlist-btn'; ?>"
>

<?php if($is_wishlist){ ?>

❤️ Remove Wishlist

<?php } else { ?>

🤍 Add Wishlist

<?php } ?>

</a>

</div>

</form>

<?php } else { ?>

<div class="actions">

<a href="login.php" class="btn btn-primary">
🔐 Login to Book
</a>

<a href="contact.php?pg_id=<?php echo $row['pg_id']; ?>" class="btn btn-secondary">
💬 Contact Owner
</a>

</div>

<?php } ?>

<?php } ?>

</div>
</div>
</div>
</div>

<!-- REVIEWS -->
<div class="review-card">

<div class="review-head">
<h2>Reviews</h2>
<div class="avg">⭐ <?php echo $average ?: "0"; ?> average • <?php echo $total_reviews; ?> reviews</div>
</div>

<?php if(mysqli_num_rows($check)>0 && mysqli_num_rows($already)==0){ ?>

<div class="section-title">Leave a Review</div>

<form action="submit_review.php" method="POST">

<input type="hidden" name="pg_id" value="<?php echo $pg_id; ?>">
<input type="hidden" name="rating" id="rating">

<div class="star-picker">
<span class="star" onclick="rate(1)">★</span>
<span class="star" onclick="rate(2)">★</span>
<span class="star" onclick="rate(3)">★</span>
<span class="star" onclick="rate(4)">★</span>
<span class="star" onclick="rate(5)">★</span>
</div>

<textarea name="comment" placeholder="Write your experience..." required></textarea>

<div class="actions">
<button type="submit" class="btn btn-primary">Submit Review</button>
</div>

</form>

<?php } ?>

<?php

$review_query = mysqli_query($conn,"
SELECT r.*, u.name
FROM reviews r
JOIN users u ON r.user_id=u.user_id
WHERE r.pg_id='$pg_id'
ORDER BY r.created_at DESC
");

if(mysqli_num_rows($review_query)>0){

while($rev=mysqli_fetch_assoc($review_query)){
?>

<div class="review">

<div class="review-top">

<div class="review-name"><?php echo $rev['name']; ?></div>

<div class="review-stars">
<?php
for($x=1;$x<=5;$x++){
echo ($x <= $rev['rating']) ? "★" : "☆";
}
?>
</div>

</div>

<div class="review-text">
<?php echo $rev['comment']; ?>
</div>

<div class="review-date">
<?php echo $rev['created_at']; ?>
</div>

</div>

<?php }} else { ?>

<div class="empty">
No reviews yet.
</div>

<?php } ?>

</div>

</div>

<script>

let slides = document.querySelectorAll(".slide");
let dotsContainer = document.querySelector(".dots");
let current = 0;

slides.forEach((s,i)=>{
let dot = document.createElement("span");
dot.classList.add("dot");
dot.onclick = ()=>showSlide(i);
dotsContainer.appendChild(dot);
});

let dots = document.querySelectorAll(".dot");

function showSlide(i){

slides.forEach(s=>s.classList.remove("active"));
dots.forEach(d=>d.classList.remove("active"));

slides[i].classList.add("active");
dots[i].classList.add("active");

current = i;
}

if(slides.length > 0){

showSlide(0);

setInterval(()=>{
current++;
if(current >= slides.length){
current = 0;
}
showSlide(current);
},3000);

}

/* REVIEW STAR PICKER */
function rate(num){

document.getElementById("rating").value = num;

let stars = document.querySelectorAll(".star");

stars.forEach((star,index)=>{
if(index < num){
star.classList.add("active");
}else{
star.classList.remove("active");
}
});

}

</script>
<!-- ================= FOOTER ================= -->

<footer class="footer">

<div class="footer-grid">

<div>

<div class="footer-logo">
Stay<span>Ease</span>
</div>

<p class="footer-text">
Find verified PGs, hostels and rental spaces with premium comfort and modern living experience.
</p>

</div>

<div>

<h3>Quick Links</h3>

<div class="footer-links">

<a href="index.php">Home</a>
<a href="search.php">Browse PG</a>
<a href="wishlist.php">Wishlist</a>
<a href="profile.php">Profile</a>

</div>

</div>

<div>

<h3>Support</h3>

<div class="footer-links">

<a href="help.php">Help Center</a>
<a href="messages.php">Messages</a>
<a href="contact.php">Contact Us</a>

</div>

</div>

</div>

<div class="footer-bottom">
© 2026 StayEase. All Rights Reserved.
</div>

</footer>
</body>
</html>