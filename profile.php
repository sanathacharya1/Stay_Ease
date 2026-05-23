<?php
session_start();
include("includes/db.php");

/* ================= LOGIN CHECK ================= */

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* ================= USER DATA ================= */

$user_query = mysqli_query($conn,"
SELECT *
FROM users
WHERE user_id='$user_id'
");

$user = mysqli_fetch_assoc($user_query);

/* ================= TOTAL BOOKINGS ================= */

$booking_query = mysqli_query($conn,"
SELECT b.*,p.price
FROM bookings b
JOIN pg_listings p
ON b.pg_id=p.pg_id
WHERE b.user_id='$user_id'
AND b.booking_status='Confirmed'
");

$total_bookings = mysqli_num_rows($booking_query);

$total_spent = 0;

while($book = mysqli_fetch_assoc($booking_query)){
    $total_spent += $book['price'];
}

/* ================= PROFILE COMPLETION ================= */

$completion = 0;

if(!empty($user['name'])) $completion += 25;
if(!empty($user['email'])) $completion += 25;
if(!empty($user['phone'])) $completion += 25;
if(!empty($user['profile_image'])) $completion += 25;

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Profile | StayEase</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Inter',sans-serif;
}

:root{
--primary:#6366f1;
--primary2:#8b5cf6;
--dark:#0f172a;
--text:#334155;
--muted:#64748b;
--white:#ffffff;
--border:#e2e8f0;
}

body{
background:
radial-gradient(circle at top left,#dbeafe 0%,transparent 30%),
radial-gradient(circle at bottom right,#ede9fe 0%,transparent 28%),
linear-gradient(180deg,#ffffff,#f8fafc);
min-height:100vh;
overflow-x:hidden;
color:var(--dark);
}

/* NAVBAR */

.navbar{
position:sticky;
top:0;
z-index:999;
display:flex;
justify-content:space-between;
align-items:center;
padding:18px 35px;
background:rgba(255,255,255,.75);
backdrop-filter:blur(20px);
border-bottom:1px solid rgba(255,255,255,.7);
box-shadow:0 10px 35px rgba(0,0,0,.05);
flex-wrap:wrap;
gap:15px;
}

.logo{
font-size:30px;
font-weight:900;
letter-spacing:-1px;
}

.logo span{
background:linear-gradient(135deg,var(--primary),var(--primary2));
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.nav-links{
display:flex;
gap:12px;
flex-wrap:wrap;
}

.nav-links a{
text-decoration:none;
padding:12px 18px;
border-radius:14px;
font-size:14px;
font-weight:700;
color:#475569;
transition:.25s;
}

.nav-links a:hover{
background:#eef2ff;
color:var(--primary);
}

/* CONTAINER */

.container{
max-width:1450px;
margin:auto;
padding:35px 22px 80px;
}

/* HERO */

.hero{
background:rgba(255,255,255,.75);
backdrop-filter:blur(20px);
border:1px solid rgba(255,255,255,.8);
padding:38px;
border-radius:38px;
box-shadow:0 25px 60px rgba(15,23,42,.06);
position:relative;
overflow:hidden;
margin-bottom:35px;
}

.hero::before{
content:'';
position:absolute;
right:-100px;
top:-100px;
width:280px;
height:280px;
border-radius:50%;
background:linear-gradient(135deg,#6366f120,#8b5cf620);
}

.hero-top{
display:flex;
justify-content:space-between;
align-items:center;
flex-wrap:wrap;
gap:20px;
position:relative;
z-index:2;
}

.profile{
display:flex;
align-items:center;
gap:24px;
flex-wrap:wrap;
}

.avatar{
width:120px;
height:120px;
border-radius:36px;
overflow:hidden;
border:5px solid white;
box-shadow:0 20px 45px rgba(99,102,241,.25);
background:linear-gradient(135deg,var(--primary),var(--primary2));
display:flex;
align-items:center;
justify-content:center;
font-size:42px;
font-weight:900;
color:white;
}

.avatar img{
width:100%;
height:100%;
object-fit:cover;
}

.name{
font-size:40px;
font-weight:900;
letter-spacing:-1px;
margin-bottom:8px;
}

.sub{
font-size:15px;
line-height:1.9;
color:var(--muted);
}

.badges{
margin-top:14px;
display:flex;
gap:10px;
flex-wrap:wrap;
}

.badge{
padding:10px 16px;
border-radius:999px;
font-size:13px;
font-weight:800;
}

.verified{
background:#ecfdf5;
color:#047857;
}

.member{
background:#eef2ff;
color:#4338ca;
}

/* STATS */

.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:22px;
margin-top:35px;
}

.stat{
padding:35px;
border-radius:30px;
color:white;
position:relative;
overflow:hidden;
transition:.35s;
}

.stat::before{
content:'';
position:absolute;
right:-40px;
top:-40px;
width:140px;
height:140px;
border-radius:50%;
background:rgba(255,255,255,.08);
}

.stat:hover{
transform:translateY(-8px);
}

.stat:nth-child(1){
background:linear-gradient(135deg,#4f46e5,#6366f1);
}

.stat:nth-child(2){
background:linear-gradient(135deg,#059669,#10b981);
}

.stat h2{
font-size:52px;
font-weight:900;
margin-bottom:10px;
}

.stat p{
font-size:15px;
opacity:.92;
}

/* ACTIONS */

.section-title{
font-size:34px;
font-weight:900;
margin-bottom:25px;
letter-spacing:-1px;
}

.action-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:22px;
margin-bottom:35px;
}

.action-card{
background:rgba(255,255,255,.85);
border:1px solid rgba(255,255,255,.8);
padding:30px;
border-radius:30px;
text-decoration:none;
color:#111827;
transition:.28s;
box-shadow:0 18px 45px rgba(15,23,42,.05);
position:relative;
overflow:hidden;
}

.action-card::before{
content:'';
position:absolute;
right:-30px;
top:-30px;
width:120px;
height:120px;
border-radius:50%;
background:linear-gradient(135deg,#6366f110,#8b5cf610);
}

.action-card:hover{
transform:translateY(-6px);
box-shadow:0 25px 55px rgba(15,23,42,.08);
}

.action-card .icon{
font-size:42px;
margin-bottom:18px;
position:relative;
z-index:2;
}

.action-card h3{
font-size:22px;
font-weight:900;
margin-bottom:10px;
position:relative;
z-index:2;
}

.action-card p{
font-size:14px;
line-height:1.8;
color:#64748b;
position:relative;
z-index:2;
}

/* PROFILE COMPLETION */

.completion{
background:linear-gradient(135deg,#111827,#1f2937);
padding:35px;
border-radius:34px;
color:white;
box-shadow:0 25px 55px rgba(0,0,0,.12);
position:relative;
overflow:hidden;
}

.completion::before{
content:'';
position:absolute;
right:-80px;
top:-80px;
width:240px;
height:240px;
border-radius:50%;
background:rgba(255,255,255,.05);
}

.complete-top{
display:flex;
justify-content:space-between;
align-items:center;
flex-wrap:wrap;
gap:20px;
margin-bottom:20px;
position:relative;
z-index:2;
}

.percent{
font-size:52px;
font-weight:900;
}

.progress{
height:15px;
background:rgba(255,255,255,.1);
border-radius:999px;
overflow:hidden;
margin-bottom:24px;
position:relative;
z-index:2;
}

.progress-fill{
width:<?php echo $completion; ?>%;
height:100%;
background:linear-gradient(90deg,#6366f1,#8b5cf6);
border-radius:999px;
}

.tasks{
display:flex;
gap:12px;
flex-wrap:wrap;
position:relative;
z-index:2;
}

.task{
padding:12px 16px;
border-radius:14px;
background:rgba(255,255,255,.08);
font-size:14px;
font-weight:700;
}

.done{
background:#065f46;
}

/* FOOTER */

.footer{
margin-top:70px;
padding:40px 22px;
text-align:center;
color:#64748b;
font-size:14px;
}

.footer-logo{
font-size:34px;
font-weight:900;
margin-bottom:12px;
color:#111827;
}

.footer-logo span{
background:linear-gradient(135deg,#6366f1,#8b5cf6);
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

/* MOBILE */

@media(max-width:768px){

.navbar{
padding:16px;
}

.container{
padding:22px 14px 50px;
}

.hero{
padding:24px;
border-radius:28px;
}

.name{
font-size:30px;
}

.section-title{
font-size:28px;
}

.action-grid{
grid-template-columns:1fr;
}

.stats{
grid-template-columns:1fr;
}

.avatar{
width:95px;
height:95px;
font-size:34px;
}

.stat h2{
font-size:42px;
}

}

</style>

</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

<div class="logo">
Stay<span>Ease</span>
</div>

<div class="nav-links">
<a href="index.php">Home</a>
<a href="search.php">Browse PG</a>
<a href="messages.php">Messages</a>
<a href="help.php">Support</a>
<a href="logout.php">Logout</a>
</div>

</div>

<div class="container">

<!-- HERO -->

<div class="hero">

<div class="hero-top">

<div class="profile">

<div class="avatar">

<?php if(!empty($user['profile_image'])){ ?>

<img src="uploads/profile/<?php echo $user['profile_image']; ?>">

<?php } else { ?>

<?php echo strtoupper(substr($user['name'],0,1)); ?>

<?php } ?>

</div>

<div>

<div class="name">
<?php echo htmlspecialchars($user['name']); ?>
</div>

<div class="sub">
<?php echo htmlspecialchars($user['email']); ?><br>
<?php echo htmlspecialchars($user['phone']); ?>
</div>

<div class="badges">

<div class="badge verified">
✔ Verified Account
</div>

<div class="badge member">
⭐ Premium Member
</div>

</div>

</div>

</div>

</div>

<!-- STATS -->

<div class="stats">

<div class="stat">
<h2 class="counter" data-target="<?php echo $total_bookings; ?>">0</h2>
<p>Confirmed Bookings</p>
</div>

<div class="stat">
<h2>
₹<span class="counter" data-target="<?php echo $total_spent; ?>">0</span>
</h2>
<p>Total Spent</p>
</div>

</div>

</div>

<!-- QUICK ACTIONS -->

<h2 class="section-title">
Quick Actions
</h2>

<div class="action-grid">

<a href="my_bookings.php" class="action-card">
<div class="icon">📖</div>
<h3>My Bookings</h3>
<p>Manage all your confirmed and pending bookings.</p>
</a>

<a href="edit_profile.php" class="action-card">
<div class="icon">👤</div>
<h3>Edit Profile</h3>
<p>Update personal information and account details.</p>
</a>

<a href="messages.php" class="action-card">
<div class="icon">💬</div>
<h3>Messages</h3>
<p>Track all conversations with PG owners.</p>
</a>

<a href="help.php" class="action-card">
<div class="icon">🛟</div>
<h3>Support Center</h3>
<p>Contact support team regarding issues and help.</p>
</a>

<a href="security.php" class="action-card">
<div class="icon">🔒</div>
<h3>Security</h3>
<p>Manage password and improve account safety.</p>
</a>

<a href="logout.php" class="action-card">
<div class="icon">🚪</div>
<h3>Logout</h3>
<p>Securely sign out from your StayEase account.</p>
</a>

</div>

<!-- COMPLETION -->

<div class="completion">

<div class="complete-top">

<div>

<h2 style="margin-bottom:8px;">
Profile Completion
</h2>

<p style="color:#cbd5e1;">
Complete all details to improve profile trust score.
</p>

</div>

<div class="percent">
<?php echo $completion; ?>%
</div>

</div>

<div class="progress">
<div class="progress-fill"></div>
</div>

<div class="tasks">

<div class="task <?php if(!empty($user['email'])) echo 'done'; ?>">
✔ Email Added
</div>

<div class="task <?php if(!empty($user['phone'])) echo 'done'; ?>">
✔ Phone Added
</div>

<div class="task <?php if(!empty($user['profile_image'])) echo 'done'; ?>">
✔ Profile Image
</div>

<div class="task <?php if(!empty($user['name'])) echo 'done'; ?>">
✔ Name Added
</div>

</div>

</div>

</div>

<!-- FOOTER -->

<div class="footer">

<div class="footer-logo">
Stay<span>Ease</span>
</div>

<p>
Your trusted smart PG booking platform built for modern students and professionals.
</p>

</div>

<script>

/* COUNTER ANIMATION */

const counters = document.querySelectorAll('.counter');

counters.forEach(counter => {

const target = +counter.getAttribute('data-target');

const duration = 2000;
const increment = target / (duration / 16);

let current = 0;

const updateCounter = () => {

current += increment;

if(current < target){

counter.innerText = Math.floor(current).toLocaleString();

requestAnimationFrame(updateCounter);

}else{

counter.innerText = target.toLocaleString();

}

};

updateCounter();

});

</script>

</body>
</html>