<?php
session_start();
include("owner_auth.php");

if(!isset($_SESSION['owner_id'])){
    header("Location: login.php");
    exit();
}

$owner_id = $_SESSION['owner_id'];

$query = mysqli_query($conn,"
SELECT * 
FROM pg_owner 
WHERE owner_id='$owner_id'
");

$data = mysqli_fetch_assoc($query);

/* TOTAL PG COUNT */
$total_pg_query = mysqli_query($conn,"
SELECT COUNT(*) as total_pg 
FROM pg_listings 
WHERE owner_id='$owner_id'
");

$total_pg = mysqli_fetch_assoc($total_pg_query)['total_pg'];

/* TOTAL MESSAGES */
$total_msg_query = mysqli_query($conn,"
SELECT COUNT(*) as total_msg 
FROM contact_messages 
WHERE owner_id='$owner_id'
");

$total_msg = mysqli_fetch_assoc($total_msg_query)['total_msg'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Owner Profile | StayEase</title>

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
--dark:#111827;
--text:#1f2937;
--muted:#6b7280;
--line:#e5e7eb;
--bg:#f8fafc;
--white:#ffffff;
}

body{
background:
radial-gradient(circle at top left,#dbeafe 0%,transparent 30%),
radial-gradient(circle at bottom right,#ede9fe 0%,transparent 30%),
linear-gradient(180deg,#ffffff,#f8fafc);
min-height:100vh;
overflow-x:hidden;
color:var(--text);
}

/* ================= NAVBAR ================= */

.navbar{
position:sticky;
top:0;
z-index:1000;
display:flex;
justify-content:space-between;
align-items:center;
padding:18px 34px;
background:rgba(255,255,255,0.78);
backdrop-filter:blur(18px);
border-bottom:1px solid rgba(255,255,255,0.7);
box-shadow:0 10px 30px rgba(0,0,0,0.04);
flex-wrap:wrap;
gap:15px;
}

.nav-left{
display:flex;
align-items:center;
gap:14px;
}

.back-btn{
width:46px;
height:46px;
display:flex;
align-items:center;
justify-content:center;
background:white;
border-radius:14px;
text-decoration:none;
font-size:22px;
font-weight:900;
color:#111827;
box-shadow:0 10px 20px rgba(0,0,0,0.06);
transition:.3s;
}

.back-btn:hover{
transform:translateY(-3px);
background:#eef2ff;
color:var(--primary);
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
color:#374151;
transition:.3s;
}

.nav-links a:hover{
background:#eef2ff;
color:var(--primary);
transform:translateY(-2px);
}

.logout{
background:#111827;
color:white !important;
}

.logout:hover{
background:var(--primary) !important;
}

/* ================= WRAPPER ================= */

.wrapper{
max-width:1400px;
margin:auto;
padding:45px 24px 80px;
}

/* ================= PROFILE HERO ================= */

.profile-hero{
position:relative;
background:rgba(255,255,255,0.72);
backdrop-filter:blur(18px);
border-radius:38px;
padding:45px;
overflow:hidden;
border:1px solid rgba(255,255,255,0.8);
box-shadow:0 25px 60px rgba(0,0,0,0.06);
margin-bottom:35px;
}

.profile-hero::before{
content:'';
position:absolute;
width:420px;
height:420px;
background:linear-gradient(135deg,#6366f118,#8b5cf618);
border-radius:50%;
top:-180px;
right:-120px;
}

.profile-top{
display:flex;
justify-content:space-between;
align-items:center;
gap:30px;
flex-wrap:wrap;
position:relative;
z-index:2;
}

.profile-left{
display:flex;
align-items:center;
gap:24px;
flex-wrap:wrap;
}

.avatar{
width:120px;
height:120px;
border-radius:34px;
background:linear-gradient(135deg,var(--primary),var(--primary2));
display:flex;
align-items:center;
justify-content:center;
font-size:48px;
font-weight:900;
color:white;
box-shadow:0 20px 40px rgba(99,102,241,0.28);
}

.profile-info h1{
font-size:52px;
font-weight:900;
line-height:1;
letter-spacing:-2px;
margin-bottom:12px;
color:var(--dark);
}

.profile-info p{
font-size:16px;
line-height:1.8;
color:var(--muted);
max-width:650px;
}

.badges{
display:flex;
gap:12px;
flex-wrap:wrap;
margin-top:18px;
}

.badge{
padding:10px 16px;
border-radius:999px;
font-size:13px;
font-weight:800;
background:#eef2ff;
color:var(--primary);
}

/* ================= STATS ================= */

.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
gap:22px;
margin-bottom:35px;
}

.stat-card{
background:rgba(255,255,255,0.78);
backdrop-filter:blur(18px);
border-radius:30px;
padding:30px;
position:relative;
overflow:hidden;
border:1px solid rgba(255,255,255,0.8);
box-shadow:0 18px 45px rgba(0,0,0,0.05);
transition:.3s;
}

.stat-card:hover{
transform:translateY(-5px);
box-shadow:0 25px 60px rgba(0,0,0,0.08);
}

.stat-card::before{
content:'';
position:absolute;
width:180px;
height:180px;
background:linear-gradient(135deg,#6366f112,#8b5cf612);
border-radius:50%;
top:-70px;
right:-70px;
}

.stat-icon{
font-size:34px;
margin-bottom:14px;
position:relative;
z-index:2;
}

.stat-card h3{
font-size:14px;
color:var(--muted);
margin-bottom:10px;
position:relative;
z-index:2;
}

.stat-card h2{
font-size:40px;
font-weight:900;
position:relative;
z-index:2;
}

/* ================= DETAILS CARD ================= */

.details-card{
background:rgba(255,255,255,0.78);
backdrop-filter:blur(18px);
border-radius:36px;
padding:35px;
border:1px solid rgba(255,255,255,0.8);
box-shadow:0 18px 45px rgba(0,0,0,0.05);
}

.card-head{
display:flex;
justify-content:space-between;
align-items:center;
flex-wrap:wrap;
gap:15px;
margin-bottom:28px;
}

.card-head h2{
font-size:34px;
font-weight:900;
letter-spacing:-1px;
}

.card-head p{
font-size:15px;
color:var(--muted);
margin-top:6px;
}

/* ================= INFO GRID ================= */

.info-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
gap:22px;
}

.info-box{
background:#f8fafc;
border:1px solid #eef2f7;
padding:24px;
border-radius:24px;
transition:.3s;
}

.info-box:hover{
transform:translateY(-4px);
background:white;
box-shadow:0 16px 35px rgba(0,0,0,0.05);
}

.info-label{
font-size:13px;
font-weight:800;
letter-spacing:.7px;
text-transform:uppercase;
color:var(--primary);
margin-bottom:12px;
}

.info-value{
font-size:18px;
font-weight:700;
line-height:1.7;
color:var(--dark);
word-break:break-word;
}

/* ================= ACTION BUTTONS ================= */

.actions{
display:flex;
gap:16px;
flex-wrap:wrap;
margin-top:35px;
}

.btn{
flex:1;
min-width:220px;
padding:16px 24px;
border-radius:18px;
text-decoration:none;
font-size:15px;
font-weight:800;
display:flex;
align-items:center;
justify-content:center;
gap:10px;
transition:.3s;
}

.primary-btn{
background:linear-gradient(135deg,var(--primary),var(--primary2));
color:white;
box-shadow:0 16px 28px rgba(99,102,241,0.25);
}

.primary-btn:hover{
transform:translateY(-3px);
}

.secondary-btn{
background:white;
border:1px solid var(--line);
color:var(--dark);
}

.secondary-btn:hover{
background:#f9fafb;
transform:translateY(-3px);
}

.logout-btn{
background:#111827;
color:white;
}

.logout-btn:hover{
background:var(--primary);
transform:translateY(-3px);
}

/* ================= MOBILE ================= */

@media(max-width:900px){

.navbar{
padding:16px;
}

.wrapper{
padding:30px 16px 70px;
}

.profile-hero{
padding:30px 24px;
}

.profile-info h1{
font-size:40px;
}

.card-head h2{
font-size:28px;
}

}

@media(max-width:700px){

.profile-left{
flex-direction:column;
align-items:flex-start;
}

.avatar{
width:100px;
height:100px;
font-size:40px;
border-radius:28px;
}

.profile-info h1{
font-size:34px;
}

.actions{
flex-direction:column;
}

.btn{
width:100%;
}

}

</style>

</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

<div class="nav-left">

<a href="dashboard.php" class="back-btn">
←
</a>

<div class="logo">
Stay<span>Ease</span>
</div>

</div>

<div class="nav-links">

<a href="dashboard.php">Dashboard</a>

<a href="manage_pg.php">Manage PG</a>

<a href="messages.php">Messages</a>

<a href="add_pg.php">+ Add PG</a>

<a href="logout.php" class="logout">Logout</a>

</div>

</div>

<!-- MAIN WRAPPER -->

<div class="wrapper">

<!-- PROFILE HERO -->

<div class="profile-hero">

<div class="profile-top">

<div class="profile-left">

<div class="avatar">
<?php echo strtoupper(substr($data['name'],0,1)); ?>
</div>

<div class="profile-info">

<h1>
<?php echo htmlspecialchars($data['name']); ?>
</h1>

<p>
Welcome back to your professional StayEase owner dashboard. Manage your PG listings, connect with tenants and grow your rental business with a premium experience.
</p>

<div class="badges">

<div class="badge">
✨ Verified Owner
</div>

<div class="badge">
🏠 <?php echo $total_pg; ?> Active Listings
</div>

<div class="badge">
📩 <?php echo $total_msg; ?> Messages
</div>

</div>

</div>

</div>

</div>

</div>

<!-- STATS -->

<div class="stats">

<div class="stat-card">

<div class="stat-icon">
🏠
</div>

<h3>Total PG Listings</h3>

<h2>
<?php echo $total_pg; ?>
</h2>

</div>

<div class="stat-card">

<div class="stat-icon">
📩
</div>

<h3>Total Messages</h3>

<h2>
<?php echo $total_msg; ?>
</h2>

</div>

<div class="stat-card">

<div class="stat-icon">
⭐
</div>

<h3>Account Status</h3>

<h2>
Active
</h2>

</div>

</div>

<!-- DETAILS -->

<div class="details-card">

<div class="card-head">

<div>

<h2>Profile Information</h2>

<p>
Your account and PG owner details
</p>

</div>

</div>

<div class="info-grid">

<div class="info-box">

<div class="info-label">
Owner Name
</div>

<div class="info-value">
<?php echo htmlspecialchars($data['name']); ?>
</div>

</div>

<div class="info-box">

<div class="info-label">
PG Name
</div>

<div class="info-value">
<?php echo htmlspecialchars($data['pg_name']); ?>
</div>

</div>

<div class="info-box">

<div class="info-label">
Email Address
</div>

<div class="info-value">
<?php echo htmlspecialchars($data['email']); ?>
</div>

</div>

<div class="info-box">

<div class="info-label">
Phone Number
</div>

<div class="info-value">
<?php echo htmlspecialchars($data['phone']); ?>
</div>

</div>

<div class="info-box" style="grid-column:1/-1;">

<div class="info-label">
Joined On
</div>

<div class="info-value">
<?php echo date("d M Y • h:i A", strtotime($data['created_at'])); ?>
</div>

</div>

</div>

<!-- ACTIONS -->

<div class="actions">

<a href="dashboard.php" class="btn primary-btn">
🏠 Back to Dashboard
</a>

<a href="manage_pg.php" class="btn secondary-btn">
📋 Manage Listings
</a>

<a href="logout.php" class="btn logout-btn">
🚪 Logout
</a>

</div>

</div>

</div>

</body>
</html>