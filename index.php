
<?php
session_start();
include("includes/db.php");

/* TOTAL SPENT */
$total_spent = 0;
$user_name = "Guest";

if(isset($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];

    $user_query = mysqli_query($conn,"SELECT * FROM users WHERE user_id='$user_id'");
    $user_data = mysqli_fetch_assoc($user_query);

    if($user_data){
        $user_name = $user_data['name'];
    }

    $query = "SELECT SUM(p.price) AS total
              FROM bookings b
              JOIN pg_listings p ON b.pg_id = p.pg_id
              WHERE b.user_id='$user_id'";

    $result = mysqli_query($conn,$query);
    $data = mysqli_fetch_assoc($result);

    $total_spent = $data['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>StayEase | Luxury PG Booking Platform</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

html{
scroll-behavior:smooth;
}

body{
background:#f4f7fb;
color:#111827;
overflow-x:hidden;
}

body::-webkit-scrollbar{
width:8px;
}

body::-webkit-scrollbar-thumb{
background:#2563eb;
border-radius:20px;
}

/* NAVBAR */
.navbar{
position:fixed;
top:0;
left:0;
width:100%;
padding:18px 70px;
display:flex;
justify-content:space-between;
align-items:center;
background:rgba(255,255,255,0.78);
backdrop-filter:blur(16px);
box-shadow:0 8px 35px rgba(0,0,0,0.05);
z-index:999;
}

.logo{
display:flex;
align-items:center;
gap:12px;
}

.logo img{
width:52px;
height:52px;
object-fit:cover;
border-radius:50%;
box-shadow:0 8px 20px rgba(0,0,0,0.1);
}

.brand{
font-size:28px;
font-weight:800;
background:linear-gradient(135deg,#2563eb,#06b6d4);
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.nav-links{
display:flex;
align-items:center;
gap:28px;
}

.nav-links a{
text-decoration:none;
font-size:15px;
font-weight:600;
color:#374151;
transition:.3s;
position:relative;
}

.nav-links a::after{
content:'';
position:absolute;
left:0;
bottom:-5px;
width:0;
height:2px;
background:#2563eb;
transition:.3s;
}

.nav-links a:hover::after{
width:100%;
}

.nav-links a:hover{
color:#2563eb;
}

.nav-btn{
padding:12px 22px;
border-radius:50px;
background:linear-gradient(135deg,#2563eb,#06b6d4);
color:white !important;
box-shadow:0 10px 20px rgba(37,99,235,0.25);
}

/* PROFILE */
.profile-menu{
position:relative;
}

.profile-btn{
border:none;
padding:12px 18px;
border-radius:50px;
background:#111827;
color:white;
font-weight:600;
cursor:pointer;
}

.dropdown{
display:none;
position:absolute;
top:60px;
right:0;
width:260px;
background:white;
border-radius:22px;
overflow:hidden;
box-shadow:0 25px 55px rgba(0,0,0,0.15);
}

.profile-top{
padding:22px;
background:linear-gradient(135deg,#111827,#1e293b);
color:white;
}

.profile-top h3{
font-size:18px;
margin-bottom:5px;
}

.profile-top p{
font-size:13px;
opacity:.8;
}

.dropdown a{
display:block;
padding:15px 20px;
text-decoration:none;
color:#374151;
font-weight:500;
border-bottom:1px solid #f1f5f9;
transition:.3s;
}

.dropdown a:hover{
background:#f8fafc;
padding-left:28px;
}

.logout{
color:#dc2626 !important;
}

/* HERO */
.hero{
min-height:100vh;
padding:150px 70px 70px;
display:grid;
grid-template-columns:1.1fr 1fr;
gap:60px;
align-items:center;
background:
radial-gradient(circle at top left,#ffffff,#eef4ff 40%,#dbeafe 100%);
}

.hero-left h1{
font-size:74px;
line-height:1.05;
font-weight:800;
margin-bottom:25px;
color:#0f172a;
}

.hero-left h1 span{
background:linear-gradient(135deg,#2563eb,#06b6d4);
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.hero-left p{
font-size:18px;
line-height:1.9;
color:#64748b;
max-width:650px;
margin-bottom:35px;
}

.hero-buttons{
display:flex;
gap:18px;
margin-top:25px;
}

.primary-btn,
.secondary-btn{
text-decoration:none;
padding:16px 28px;
border-radius:18px;
font-weight:700;
transition:.3s;
}

.primary-btn{
background:linear-gradient(135deg,#2563eb,#06b6d4);
color:white;
box-shadow:0 15px 30px rgba(37,99,235,0.25);
}

.secondary-btn{
background:white;
color:#111827;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.primary-btn:hover,
.secondary-btn:hover{
transform:translateY(-4px);
}

/* SEARCH */
.search-panel{
margin-top:35px;
background:rgba(255,255,255,0.85);
padding:20px;
border-radius:28px;
box-shadow:0 18px 45px rgba(0,0,0,0.08);
max-width:760px;
}

.search-grid{
display:grid;
grid-template-columns:2fr 1fr 1fr auto;
gap:15px;
}

.search-grid input,
.search-grid select{
padding:17px 18px;
border:none;
outline:none;
background:#f8fafc;
border-radius:16px;
font-size:14px;
}

.search-grid button{
border:none;
padding:17px 25px;
border-radius:16px;
background:linear-gradient(135deg,#2563eb,#06b6d4);
color:white;
font-weight:700;
cursor:pointer;
transition:.3s;
}

.search-grid button:hover{
transform:scale(1.04);
}

/* HERO RIGHT */
.hero-right{
position:relative;
height:700px;
}

.main-image{
width:100%;
height:100%;
border-radius:35px;
object-fit:cover;
box-shadow:0 25px 60px rgba(0,0,0,0.12);
}

.floating-card{
position:absolute;
background:rgba(255,255,255,0.9);
backdrop-filter:blur(14px);
padding:22px;
border-radius:25px;
box-shadow:0 20px 45px rgba(0,0,0,0.1);
}

.card-one{
top:30px;
right:-20px;
width:240px;
}

.card-two{
bottom:40px;
left:-20px;
width:240px;
}

.floating-card h2{
font-size:34px;
margin-bottom:8px;
color:#2563eb;
}

.floating-card p{
font-size:14px;
line-height:1.7;
color:#64748b;
}

/* STATS */
.stats{
padding:40px 70px;
display:grid;
grid-template-columns:repeat(4,1fr);
gap:25px;
margin-top:-40px;
}

.stat-box{
background:white;
padding:35px;
border-radius:28px;
text-align:center;
box-shadow:0 15px 35px rgba(0,0,0,0.06);
}

.stat-box h2{
font-size:40px;
color:#2563eb;
margin-bottom:8px;
}

.stat-box p{
color:#64748b;
font-size:15px;
}

/* SECTION */
.section{
padding:90px 70px;
}

.section-title{
text-align:center;
font-size:48px;
font-weight:800;
margin-bottom:18px;
color:#0f172a;
}

.section-sub{
max-width:760px;
margin:auto;
text-align:center;
line-height:1.9;
color:#64748b;
margin-bottom:55px;
}

/* CARDS */
.pg-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
gap:32px;
}

.pg-card{
background:white;
border-radius:30px;
overflow:hidden;
box-shadow:0 18px 40px rgba(0,0,0,0.06);
transition:.35s;
position:relative;
}

.pg-card:hover{
transform:translateY(-10px);
box-shadow:0 25px 55px rgba(0,0,0,0.1);
}

.pg-image{
width:100%;
height:260px;
object-fit:cover;
}

.tag{
position:absolute;
top:18px;
left:18px;
background:#22c55e;
color:white;
padding:8px 16px;
border-radius:50px;
font-size:13px;
font-weight:600;
}

.pg-content{
padding:25px;
}

.pg-content h3{
font-size:26px;
margin-bottom:10px;
}

.location{
font-size:14px;
color:#64748b;
margin-bottom:12px;
}

.features-list{
display:flex;
flex-wrap:wrap;
gap:10px;
margin-bottom:18px;
}

.features-list span{
background:#eff6ff;
color:#2563eb;
padding:8px 12px;
border-radius:50px;
font-size:12px;
font-weight:600;
}

.price{
font-size:30px;
font-weight:800;
color:#2563eb;
margin-bottom:18px;
}

.price small{
font-size:14px;
font-weight:500;
color:#64748b;
}

.card-actions{
display:flex;
justify-content:space-between;
align-items:center;
}

.view-btn{
text-decoration:none;
padding:13px 20px;
border-radius:16px;
background:linear-gradient(135deg,#111827,#1e293b);
color:white;
font-weight:700;
}

.wishlist-btn{
width:50px;
height:50px;
display:flex;
align-items:center;
justify-content:center;
background:#fff1f2;
color:#e11d48;
font-size:20px;
border-radius:16px;
text-decoration:none;
}

/* FEATURES */
.features-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:30px;
}

.feature-box{
background:white;
padding:35px;
border-radius:30px;
box-shadow:0 15px 35px rgba(0,0,0,0.06);
transition:.3s;
}

.feature-box:hover{
transform:translateY(-8px);
}

.feature-icon{
font-size:42px;
margin-bottom:18px;
}

.feature-box h3{
font-size:25px;
margin-bottom:14px;
}

.feature-box p{
line-height:1.9;
color:#64748b;
}

/* TESTIMONIALS */
.testimonials{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
gap:30px;
}

.testimonial{
background:white;
padding:35px;
border-radius:30px;
box-shadow:0 15px 35px rgba(0,0,0,0.06);
}

.testimonial p{
line-height:1.9;
color:#64748b;
margin-bottom:20px;
}

.user{
display:flex;
align-items:center;
gap:15px;
}

.user img{
width:60px;
height:60px;
border-radius:50%;
object-fit:cover;
}

.user h4{
margin-bottom:5px;
}

/* CTA */
.cta{
margin:70px;
padding:70px;
border-radius:40px;
background:linear-gradient(135deg,#2563eb,#06b6d4);
text-align:center;
color:white;
}

.cta h2{
font-size:52px;
margin-bottom:20px;
}

.cta p{
max-width:700px;
margin:auto;
line-height:1.9;
margin-bottom:35px;
}

.cta a{
display:inline-block;
padding:18px 30px;
border-radius:18px;
background:white;
color:#111827;
font-weight:700;
text-decoration:none;
}

/* FOOTER */
.footer{
background:#0f172a;
color:white;
padding:90px 70px 30px;
}

.footer-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
gap:35px;
margin-bottom:50px;
}

.footer h2,
.footer h3{
margin-bottom:20px;
}

.footer p,
.footer a{
line-height:2;
color:#cbd5e1;
text-decoration:none;
}

.footer a:hover{
color:white;
}

.footer-bottom{
border-top:1px solid rgba(255,255,255,0.08);
padding-top:25px;
text-align:center;
color:#94a3b8;
}

/* MOBILE */
@media(max-width:1100px){

.hero{
grid-template-columns:1fr;
}

.hero-left h1{
font-size:56px;
}

.hero-right{
height:500px;
}

.stats{
grid-template-columns:repeat(2,1fr);
}

.search-grid{
grid-template-columns:1fr;
}

}

@media(max-width:768px){

.navbar{
padding:18px 20px;
flex-direction:column;
gap:16px;
}

.nav-links{
flex-wrap:wrap;
justify-content:center;
gap:18px;
}

.hero{
padding:170px 20px 60px;
}

.hero-left h1{
font-size:42px;
}

.hero-right{
height:380px;
}

.card-one,
.card-two{
display:none;
}

.stats,
.section,
.footer{
padding-left:20px;
padding-right:20px;
}

.stats{
grid-template-columns:1fr;
}

.section-title{
font-size:34px;
}

.cta{
margin:20px;
padding:40px 20px;
}

.cta h2{
font-size:34px;
}

}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

<div class="logo">
<img src="images/logo.jpeg">
<div class="brand">StayEase</div>
</div>

<div class="nav-links">
<a href="index.php">Home</a>
<a href="search.php">Browse PGs</a>
<a href="about.php">About</a>
<a href="contact.php">Contact</a>
<a href="messages.php">Messages</a>
<a href="help.php">Support</a>

<?php if(isset($_SESSION['user_id'])){ ?>

<div class="profile-menu">

<button class="profile-btn" onclick="toggleMenu()">
👤 <?php echo $user_name; ?>
</button>

<div class="dropdown" id="dropdown">

<div class="profile-top">
<h3>Welcome Back</h3>
<p>Total Spent : ₹<?php echo $total_spent; ?></p>
</div>

<a href="profile.php">My Profile</a>
<a href="my_bookings.php">My Bookings</a>
<a href="wishlist.php">Wishlist</a>

<a href="settings.php">Account Settings</a>
<a href="logout.php" class="logout">Logout</a>

</div>
</div>

<?php } else { ?>

<a href="login.php" class="nav-btn">Login / Register</a>

<?php } ?>

</div>
</div>

<!-- HERO -->
<section class="hero">

<div class="hero-left">

<h1>
Find Your Perfect
<span>Premium PG Stay</span>
</h1>

<p>
StayEase helps students and professionals discover verified PGs with modern amenities, secure booking, smart filters, owner chat support and premium living experience.
</p>

<form action="search.php" method="GET">

<div class="search-panel">

<div class="search-grid">

<input type="text" name="location" placeholder="Enter city or location" required>

<select name="gender">
<option value="">Gender</option>
<option>Male</option>
<option>Female</option>
<option>Unisex</option>
</select>



<button type="submit">Search</button>

</div>

</div>

</form>

<div class="hero-buttons">
<a href="search.php" class="primary-btn">Explore PGs</a>
<a href="contact.php" class="secondary-btn">Talk to Support</a>
</div>

</div>

<div class="hero-right">

<img src="images/pg7.jfif" class="main-image">

<div class="floating-card card-one">
<h2>500+</h2>
<p>Verified PGs with CCTV, WiFi, food and laundry facilities.</p>
</div>

<div class="floating-card card-two">
<h2>4.9★</h2>
<p>Trusted by thousands of students and working professionals.</p>
</div>

</div>

</section>

<!-- STATS -->
<section class="stats">

<div class="stat-box">
<h2>10K+</h2>
<p>Happy Users</p>
</div>

<div class="stat-box">
<h2>500+</h2>
<p>Verified Properties</p>
</div>

<div class="stat-box">
<h2>24/7</h2>
<p>Customer Support</p>
</div>

<div class="stat-box">
<h2>20+</h2>
<p>Cities Covered</p>
</div>

</section>

<!-- FEATURED -->
<section class="section">

<div class="section-title">Featured Premium PGs</div>
<div class="section-sub">
Browse handpicked PGs with luxury interiors, secure environment and modern amenities.
</div>

<div class="pg-grid">

<?php
$query = "SELECT * FROM pg_listings WHERE status='active' LIMIT 6";
$result = mysqli_query($conn,$query);

while($row=mysqli_fetch_assoc($result)){

$pg_id = $row['pg_id'];

$img_query = mysqli_query($conn,"SELECT image FROM pg_images WHERE pg_id='$pg_id' LIMIT 1");
$img = mysqli_fetch_assoc($img_query);
?>

<div class="pg-card">

<div class="tag">Verified</div>

<img src="uploads/<?php echo $img['image'] ?? 'default.png'; ?>" class="pg-image">

<div class="pg-content">

<h3><?php echo $row['pg_name']; ?></h3>

<div class="location">📍 <?php echo $row['location']; ?></div>



<div class="price">
₹<?php echo $row['price']; ?>
<small>/month</small>
</div>

<div class="card-actions">
<a href="pg_details.php?pg_id=<?php echo $row['pg_id']; ?>" class="view-btn">View Details</a>

<a href="add_wishlist.php?pg_id=<?php echo $row['pg_id']; ?>" class="wishlist-btn">❤</a>
</div>

</div>
</div>

<?php } ?>

</div>

</section>

<!-- FEATURES -->
<section class="section">

<div class="section-title">Why Choose StayEase?</div>
<div class="section-sub">
Everything you need for smooth, secure and comfortable PG booking experience.
</div>

<div class="features-grid">

<div class="feature-box">
<div class="feature-icon">🏠</div>
<h3>Verified Listings</h3>
<p>Every property is manually verified to ensure trust, quality and safety for tenants.</p>
</div>

<div class="feature-box">
<div class="feature-icon">🔒</div>
<h3>Secure Booking</h3>
<p>Book your PG securely with transparent pricing and reliable booking confirmation.</p>
</div>

<div class="feature-box">
<div class="feature-icon">💬</div>
<h3>Direct Chat</h3>
<p>Communicate directly with owners and resolve your doubts instantly.</p>
</div>

<div class="feature-box">
<div class="feature-icon">⚡</div>
<h3>Fast Search</h3>
<p>Smart filters help you find PGs based on location, budget and facilities.</p>
</div>

<div class="feature-box">
<div class="feature-icon">🍽</div>
<h3>Food & Amenities</h3>
<p>Explore PGs with meals, WiFi, gym, laundry, parking and more.</p>
</div>

<div class="feature-box">
<div class="feature-icon">🛡</div>
<h3>Safe Environment</h3>
<p>Secure living spaces with CCTV, biometric entry and safety measures.</p>
</div>

</div>

</section>

<!-- TESTIMONIALS -->
<section class="section">

<div class="section-title">What Our Users Say</div>
<div class="section-sub">
Thousands of students and professionals trust StayEase every month.
</div>

<div class="testimonials">

<div class="testimonial">
<p>
"StayEase made my PG search incredibly easy. I found a fully furnished PG within two days."
</p>

<div class="user">
<img src="images/user1.jpg">
<div>
<h4>Rahul Sharma</h4>
<span>Software Engineer</span>
</div>
</div>
</div>

<div class="testimonial">
<p>
"The platform looks premium and the listings are genuine. Booking process was smooth and fast."
</p>

<div class="user">
<img src="images/user2.jpg">
<div>
<h4>Ananya Rao</h4>
<span>College Student</span>
</div>
</div>
</div>

<div class="testimonial">
<p>
"Best PG booking website I have used. Loved the UI, support team and verified properties."
</p>

<div class="user">
<img src="images/user3.jpg">
<div>
<h4>Arjun Mehta</h4>
<span>Marketing Executive</span>
</div>
</div>
</div>

</div>

</section>

<!-- CTA -->
<section class="cta">

<h2>Ready To Find Your Dream PG?</h2>

<p>
Join thousands of happy users who found comfortable and affordable PG stays using StayEase.
</p>

<a href="search.php">Start Exploring</a>

</section>

<!-- FOOTER -->
<footer class="footer">

<div class="footer-grid">

<div>
<h2>StayEase</h2>
<p>
Premium PG booking platform designed for students and working professionals.
</p>
</div>

<div>
<h3>Quick Links</h3>
<a href="index.php">Home</a>
<a href="search.php">Browse PG</a>
<a href="help.php">Contact Admin</a>
<a href="about.php">About</a>
</div>

<div>
<h3>Services</h3>
<a href="#">Verified PGs</a>
<a href="#">Luxury Rooms</a>
<a href="#">Affordable Stays</a>
<a href="#">Owner Support</a>
</div>

<div>
<h3>Need Help?</h3>
<p>Email : support@stayease.com</p>
<p>Phone : +91 9876543210</p>
<p>Available 24/7</p>
</div>

</div>

<div class="footer-bottom">
© 2026 StayEase. All Rights Reserved.
</div>

</footer>

<script>

function toggleMenu(){
let menu = document.getElementById("dropdown");

menu.style.display =
(menu.style.display == "block") ? "none" : "block";
}

window.onclick = function(e){
if(!e.target.closest('.profile-menu')){
let d = document.getElementById("dropdown");
if(d) d.style.display = "none";
}
}

</script>

</body>
</html>