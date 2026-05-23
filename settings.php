<?php
session_start();
include("includes/db.php");

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn,"
SELECT * FROM users
WHERE user_id='$user_id'
");

$user = mysqli_fetch_assoc($query);

$success = "";

if(isset($_POST['update'])){

$name  = mysqli_real_escape_string($conn,$_POST['name']);
$email = mysqli_real_escape_string($conn,$_POST['email']);
$phone = mysqli_real_escape_string($conn,$_POST['phone']);

mysqli_query($conn,"
UPDATE users
SET
name='$name',
email='$email',
phone='$phone'
WHERE user_id='$user_id'
");

$_SESSION['user_name'] = $name;

$success = "Account settings updated successfully.";

header("Refresh:1");

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Account Settings | StayEase</title>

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
--border:#e2e8f0;
--white:#ffffff;
}

body{
background:
radial-gradient(circle at top left,#dbeafe 0%,transparent 30%),
radial-gradient(circle at bottom right,#ede9fe 0%,transparent 28%),
linear-gradient(180deg,#ffffff,#f8fafc);
min-height:100vh;
overflow-x:hidden;
color:var(--dark);
padding-bottom:110px;
}

/* ================= NAVBAR ================= */

.navbar{
position:sticky;
top:0;
z-index:999;
display:flex;
justify-content:space-between;
align-items:center;
padding:18px 40px;
background:rgba(255,255,255,.72);
backdrop-filter:blur(20px);
border-bottom:1px solid rgba(255,255,255,.7);
box-shadow:0 10px 35px rgba(0,0,0,.05);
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
text-decoration:none;
border-radius:15px;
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
align-items:center;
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
transform:translateY(-2px);
}

.active{
background:#111827;
color:white !important;
}

/* ================= PAGE ================= */

.wrapper{
max-width:1350px;
margin:auto;
padding:50px 24px 80px;
display:grid;
grid-template-columns:380px 1fr;
gap:32px;
align-items:start;
}

/* ================= SIDEBAR ================= */

.sidebar{
position:sticky;
top:110px;
}

.profile-card{
background:rgba(255,255,255,.82);
backdrop-filter:blur(20px);
border:1px solid rgba(255,255,255,.9);
border-radius:36px;
padding:34px;
box-shadow:0 25px 60px rgba(15,23,42,.08);
position:relative;
overflow:hidden;
}

.profile-card::before{
content:'';
position:absolute;
top:-100px;
right:-100px;
width:240px;
height:240px;
border-radius:50%;
background:linear-gradient(135deg,#6366f120,#8b5cf620);
}

.avatar{
width:135px;
height:135px;
margin:auto;
border-radius:36px;
overflow:hidden;
background:linear-gradient(135deg,#4f46e5,#7c3aed);
display:flex;
align-items:center;
justify-content:center;
font-size:52px;
font-weight:900;
color:white;
box-shadow:0 25px 50px rgba(79,70,229,.22);
border:5px solid white;
}

.avatar img{
width:100%;
height:100%;
object-fit:cover;
}

.profile-name{
font-size:30px;
font-weight:900;
margin-top:22px;
margin-bottom:8px;
text-align:center;
letter-spacing:-1px;
}

.profile-email{
text-align:center;
font-size:15px;
color:#64748b;
line-height:1.7;
}

.status{
display:flex;
justify-content:center;
margin-top:20px;
}

.status-badge{
padding:10px 18px;
border-radius:999px;
background:#ecfdf5;
color:#047857;
font-size:13px;
font-weight:800;
}

.quick-stats{
display:grid;
grid-template-columns:1fr 1fr;
gap:14px;
margin-top:28px;
}

.stat-box{
padding:18px;
border-radius:22px;
background:#f8fafc;
text-align:center;
border:1px solid #eef2f7;
}

.stat-box h3{
font-size:24px;
font-weight:900;
margin-bottom:6px;
}

.stat-box p{
font-size:13px;
color:#64748b;
font-weight:600;
}

/* ================= MAIN CARD ================= */

.main-card{
background:rgba(255,255,255,.84);
backdrop-filter:blur(24px);
border:1px solid rgba(255,255,255,.9);
border-radius:36px;
padding:42px;
box-shadow:0 30px 70px rgba(15,23,42,.08);
position:relative;
overflow:hidden;
}

.main-card::before{
content:'';
position:absolute;
top:-120px;
right:-120px;
width:260px;
height:260px;
border-radius:50%;
background:linear-gradient(135deg,#6366f115,#8b5cf615);
}

.header{
display:flex;
justify-content:space-between;
align-items:center;
gap:20px;
flex-wrap:wrap;
margin-bottom:35px;
position:relative;
z-index:2;
}

.header h1{
font-size:46px;
font-weight:900;
letter-spacing:-2px;
margin-bottom:10px;
}

.header p{
font-size:15px;
color:#64748b;
line-height:1.8;
max-width:650px;
}

.settings-badge{
padding:18px 24px;
border-radius:24px;
background:linear-gradient(135deg,#111827,#374151);
color:white;
text-align:center;
box-shadow:0 18px 35px rgba(0,0,0,.12);
}

.settings-badge h2{
font-size:30px;
font-weight:900;
margin-bottom:4px;
}

.settings-badge small{
font-size:13px;
opacity:.8;
}

/* ================= ALERT ================= */

.success{
padding:16px 18px;
border-radius:18px;
font-size:14px;
font-weight:700;
margin-bottom:24px;
background:#ecfdf5;
border:1px solid #bbf7d0;
color:#047857;
position:relative;
z-index:2;
}

/* ================= FORM ================= */

.form-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:22px;
position:relative;
z-index:2;
}

.full{
grid-column:1/-1;
}

.input-box label{
display:block;
font-size:14px;
font-weight:800;
margin-bottom:10px;
color:#334155;
}

.input-wrap{
position:relative;
}

.input-icon{
position:absolute;
left:16px;
top:17px;
font-size:15px;
color:#94a3b8;
}

.input-box input{
width:100%;
padding:17px 18px 17px 48px;
border-radius:18px;
border:1px solid var(--border);
background:white;
font-size:15px;
outline:none;
transition:.25s;
}

.input-box input:focus{
border-color:var(--primary);
box-shadow:0 0 0 5px rgba(99,102,241,0.08);
}

/* ================= BUTTON ================= */

.save-btn{
width:100%;
border:none;
padding:18px;
border-radius:22px;
background:linear-gradient(135deg,#4f46e5,#7c3aed);
color:white;
font-size:16px;
font-weight:900;
cursor:pointer;
transition:.3s;
margin-top:28px;
box-shadow:0 18px 35px rgba(79,70,229,.18);
position:relative;
z-index:2;
}

.save-btn:hover{
transform:translateY(-3px);
}

/* ================= FOOTER NAVBAR ================= */

.bottom-navbar{
position:fixed;
bottom:0;
left:0;
width:100%;
padding:14px 20px;
background:rgba(255,255,255,.85);
backdrop-filter:blur(20px);
border-top:1px solid rgba(255,255,255,.8);
display:flex;
justify-content:space-around;
align-items:center;
z-index:9999;
box-shadow:0 -10px 30px rgba(0,0,0,.06);
}

.bottom-navbar a{
text-decoration:none;
display:flex;
flex-direction:column;
align-items:center;
gap:6px;
font-size:12px;
font-weight:700;
color:#64748b;
transition:.25s;
}

.bottom-navbar a span{
font-size:22px;
}

.bottom-navbar a:hover{
color:var(--primary);
transform:translateY(-2px);
}

.bottom-active{
color:var(--primary) !important;
}

/* ================= MOBILE ================= */

@media(max-width:1100px){

.wrapper{
grid-template-columns:1fr;
}

.sidebar{
position:relative;
top:0;
}

}

@media(max-width:768px){

.navbar{
padding:16px;
}

.wrapper{
padding:30px 16px 60px;
}

.main-card,
.profile-card{
padding:24px;
border-radius:28px;
}

.header{
flex-direction:column;
align-items:flex-start;
}

.header h1{
font-size:34px;
}

.form-grid{
grid-template-columns:1fr;
}

.avatar{
width:110px;
height:110px;
font-size:42px;
}

.profile-name{
font-size:26px;
}

.nav-links{
display:none;
}

}

</style>

</head>

<body>

<!-- ================= NAVBAR ================= -->

<div class="navbar">

<div class="nav-left">

<a href="profile.php" class="back-btn">
←
</a>

<div class="logo">
Stay<span>Ease</span>
</div>

</div>

<div class="nav-links">

<a href="index.php">Home</a>

<a href="my_bookings.php">Bookings</a>

<a href="wishlist.php">Wishlist</a>

<a href="profile.php" class="active">
Settings
</a>

</div>

</div>

<!-- ================= PAGE ================= -->

<div class="wrapper">

<!-- ================= SIDEBAR ================= -->

<div class="sidebar">

<div class="profile-card">

<div class="avatar">

<?php if(!empty($user['profile_image'])){ ?>

<img src="uploads/profile/<?php echo $user['profile_image']; ?>">

<?php } else { ?>

<?php echo strtoupper(substr($user['name'],0,1)); ?>

<?php } ?>

</div>

<div class="profile-name">
<?php echo htmlspecialchars($user['name']); ?>
</div>

<div class="profile-email">
<?php echo htmlspecialchars($user['email']); ?>
</div>

<div class="status">

<div class="status-badge">
✔ Secure Account
</div>

</div>

<div class="quick-stats">

<div class="stat-box">
<h3>24/7</h3>
<p>Access</p>
</div>

<div class="stat-box">
<h3>100%</h3>
<p>Protected</p>
</div>

</div>

</div>

</div>

<!-- ================= MAIN CONTENT ================= -->

<div class="main-card">

<div class="header">

<div>

<h1>Account Settings</h1>

<p>
Manage your personal information, update your account details and keep your StayEase profile secure and professional.
</p>

</div>

<div class="settings-badge">

<h2>PRO</h2>

<small>Account Active</small>

</div>

</div>

<?php if($success){ ?>

<div class="success">
✅ <?php echo $success; ?>
</div>

<?php } ?>

<form method="POST">

<div class="form-grid">

<div class="input-box">

<label>Full Name</label>

<div class="input-wrap">

<div class="input-icon">
👤
</div>

<input
type="text"
name="name"
value="<?php echo htmlspecialchars($user['name']); ?>"
required
>

</div>

</div>

<div class="input-box">

<label>Phone Number</label>

<div class="input-wrap">

<div class="input-icon">
📞
</div>

<input
type="text"
name="phone"
value="<?php echo htmlspecialchars($user['phone']); ?>"
required
>

</div>

</div>

<div class="input-box full">

<label>Email Address</label>

<div class="input-wrap">

<div class="input-icon">
✉️
</div>

<input
type="email"
name="email"
value="<?php echo htmlspecialchars($user['email']); ?>"
required
>

</div>

</div>

</div>

<button
type="submit"
name="update"
class="save-btn"
>
Save Account Changes
</button>

</form>

</div>

</div>

<!-- ================= BOTTOM NAVBAR ================= -->

<div class="bottom-navbar">

<a href="index.php">
<span>🏠</span>
Home
</a>

<a href="search.php">
<span>🔍</span>
Search
</a>

<a href="wishlist.php">
<span>❤️</span>
Wishlist
</a>

<a href="my_bookings.php">
<span>📖</span>
Bookings
</a>

<a href="profile.php" class="bottom-active">
<span>👤</span>
Profile
</a>

</div>

</body>
</html>