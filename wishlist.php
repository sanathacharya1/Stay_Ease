<?php
session_start();
include("includes/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "SELECT p.* 
FROM wishlist w
JOIN pg_listings p ON w.pg_id = p.pg_id
WHERE w.user_id='$user_id'";

$result = mysqli_query($conn,$query);
$total_items = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>My Wishlist | StayEase</title>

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

/* ================= NAVBAR ================= */

.navbar{
position:sticky;
top:0;
z-index:999;
display:flex;
justify-content:space-between;
align-items:center;
padding:18px 38px;
background:rgba(255,255,255,.72);
backdrop-filter:blur(20px);
border-bottom:1px solid rgba(255,255,255,.8);
box-shadow:0 10px 35px rgba(15,23,42,.05);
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
border-radius:16px;
background:white;
color:#111827;
font-size:22px;
font-weight:900;
box-shadow:0 10px 25px rgba(0,0,0,0.06);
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

.nav-actions{
display:flex;
gap:12px;
flex-wrap:wrap;
}

.nav-btn{
text-decoration:none;
padding:12px 18px;
border-radius:14px;
font-size:14px;
font-weight:800;
transition:.25s ease;
}

.home-btn{
background:#eef2ff;
color:#4338ca;
}

.home-btn:hover{
background:linear-gradient(135deg,#4f46e5,#7c3aed);
color:white;
transform:translateY(-2px);
}

.profile-btn{
background:#f3f4f6;
color:#111827;
}

.profile-btn:hover{
background:#111827;
color:white;
transform:translateY(-2px);
}

/* ================= WRAPPER ================= */

.wrapper{
max-width:1450px;
margin:auto;
padding:42px 24px 80px;
}

/* ================= HERO ================= */

.hero{
position:relative;
overflow:hidden;
background:rgba(255,255,255,.76);
backdrop-filter:blur(20px);
border:1px solid rgba(255,255,255,.8);
border-radius:38px;
padding:40px;
box-shadow:0 25px 60px rgba(15,23,42,.06);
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

.hero-content{
display:flex;
justify-content:space-between;
align-items:center;
gap:25px;
flex-wrap:wrap;
position:relative;
z-index:2;
}

.hero-left h1{
font-size:48px;
font-weight:900;
letter-spacing:-2px;
margin-bottom:12px;
line-height:1;
}

.hero-left p{
font-size:16px;
line-height:1.9;
color:var(--muted);
max-width:700px;
}

.hero-stats{
display:flex;
gap:18px;
flex-wrap:wrap;
}

.stat-box{
min-width:200px;
padding:28px;
border-radius:28px;
background:white;
box-shadow:0 18px 45px rgba(15,23,42,.06);
border:1px solid #eef2f7;
}

.stat-box h3{
font-size:42px;
font-weight:900;
margin-bottom:8px;
}

.stat-box p{
font-size:14px;
color:#64748b;
font-weight:600;
}

/* ================= GRID ================= */

.grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(360px,1fr));
gap:28px;
}

/* ================= CARD ================= */

.card{
position:relative;
overflow:hidden;
background:rgba(255,255,255,.88);
backdrop-filter:blur(20px);
border:1px solid rgba(255,255,255,.85);
border-radius:34px;
padding:18px;
box-shadow:0 22px 55px rgba(15,23,42,.07);
transition:.32s;
}

.card:hover{
transform:translateY(-8px);
box-shadow:0 35px 70px rgba(15,23,42,.10);
}

.card::before{
content:'';
position:absolute;
top:0;
left:0;
width:100%;
height:5px;
background:linear-gradient(90deg,#4f46e5,#8b5cf6);
}

/* ================= IMAGE ================= */

.image-wrap{
position:relative;
overflow:hidden;
border-radius:26px;
margin-bottom:22px;
}

.pg-image{
width:100%;
height:250px;
object-fit:cover;
transition:.4s;
display:block;
}

.card:hover .pg-image{
transform:scale(1.05);
}

.wishlist-badge{
position:absolute;
top:16px;
right:16px;
padding:10px 14px;
border-radius:999px;
background:rgba(255,255,255,.92);
backdrop-filter:blur(12px);
font-size:13px;
font-weight:800;
color:#e11d48;
box-shadow:0 10px 25px rgba(0,0,0,.08);
}

/* ================= TEXT ================= */

.pg-name{
font-size:28px;
font-weight:900;
letter-spacing:-1px;
margin-bottom:18px;
color:#111827;
}

/* ================= INFO ================= */

.info-list{
display:grid;
gap:12px;
margin-bottom:22px;
}

.info-row{
display:flex;
justify-content:space-between;
align-items:center;
gap:14px;
padding:14px 16px;
background:#f8fafc;
border-radius:18px;
border:1px solid #eef2f7;
}

.label{
font-size:14px;
font-weight:700;
color:#64748b;
}

.value{
font-size:14px;
font-weight:800;
color:#111827;
text-align:right;
}

/* ================= PRICE ================= */

.bottom{
display:flex;
justify-content:space-between;
align-items:center;
gap:18px;
flex-wrap:wrap;
margin-top:10px;
}

.price{
font-size:32px;
font-weight:900;
color:#059669;
letter-spacing:-1px;
}

.price span{
font-size:15px;
font-weight:700;
color:#64748b;
}

/* ================= BUTTONS ================= */

.actions{
display:flex;
gap:12px;
flex-wrap:wrap;
}

.btn{
text-decoration:none;
padding:14px 18px;
border-radius:16px;
font-size:14px;
font-weight:800;
transition:.25s;
}

.btn-view{
background:linear-gradient(135deg,#4f46e5,#7c3aed);
color:white;
box-shadow:0 15px 30px rgba(79,70,229,.18);
}

.btn-view:hover{
transform:translateY(-2px);
}

.btn-remove{
background:#fff1f2;
color:#be123c;
border:1px solid #fecdd3;
}

.btn-remove:hover{
background:#e11d48;
color:white;
transform:translateY(-2px);
}

/* ================= EMPTY ================= */

.empty{
text-align:center;
padding:90px 30px;
border-radius:38px;
background:rgba(255,255,255,.85);
backdrop-filter:blur(20px);
border:1px solid rgba(255,255,255,.8);
box-shadow:0 25px 60px rgba(15,23,42,.06);
}

.empty-icon{
font-size:80px;
margin-bottom:20px;
}

.empty h2{
font-size:38px;
font-weight:900;
margin-bottom:14px;
letter-spacing:-1px;
}

.empty p{
font-size:16px;
color:#64748b;
margin-bottom:28px;
line-height:1.8;
}

.empty a{
display:inline-block;
text-decoration:none;
padding:16px 24px;
border-radius:18px;
background:linear-gradient(135deg,#4f46e5,#7c3aed);
color:white;
font-weight:800;
font-size:15px;
box-shadow:0 15px 35px rgba(79,70,229,.22);
transition:.25s;
}

.empty a:hover{
transform:translateY(-2px);
}

/* ================= FOOTER ================= */

.footer{
margin-top:70px;
padding:30px;
text-align:center;
font-size:14px;
color:#64748b;
}

/* ================= MOBILE ================= */

@media(max-width:768px){

.navbar{
padding:16px;
}

.wrapper{
padding:26px 16px 60px;
}

.hero{
padding:26px;
border-radius:28px;
}

.hero-left h1{
font-size:36px;
}

.hero-left p{
font-size:14px;
}

.grid{
grid-template-columns:1fr;
}

.card{
border-radius:28px;
}

.pg-name{
font-size:24px;
}

.price{
font-size:26px;
}

.stat-box{
width:100%;
}

.hero-stats{
width:100%;
}

.bottom{
flex-direction:column;
align-items:flex-start;
}

.actions{
width:100%;
}

.btn{
flex:1;
text-align:center;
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

<div class="nav-actions">

<a href="index.php" class="nav-btn home-btn">
Home
</a>

<a href="profile.php" class="nav-btn profile-btn">
Profile
</a>

</div>

</div>

<!-- ================= MAIN ================= -->

<div class="wrapper">

<!-- ================= HERO ================= -->

<div class="hero">

<div class="hero-content">

<div class="hero-left">

<h1>My Wishlist</h1>

<p>
Save your favourite PGs, compare properties easily, and book your perfect stay anytime with StayEase.
</p>

</div>

<div class="hero-stats">

<div class="stat-box">

<h3>
<?php echo $total_items; ?>
</h3>

<p>Saved Properties</p>

</div>

</div>

</div>

</div>

<?php if($total_items > 0){ ?>

<!-- ================= GRID ================= -->

<div class="grid">

<?php while($row=mysqli_fetch_assoc($result)){ 

$pg_id = $row['pg_id'];

$img_query = mysqli_query($conn,
"SELECT image FROM pg_images WHERE pg_id='$pg_id' LIMIT 1");

$img = mysqli_fetch_assoc($img_query);

$image = $img['image'] ?? 'default.png';

?>

<div class="card">

<div class="image-wrap">

<img
src="uploads/<?php echo $image; ?>"
class="pg-image"
>

<div class="wishlist-badge">
❤ Saved
</div>

</div>

<div class="pg-name">
<?php echo htmlspecialchars($row['pg_name']); ?>
</div>

<div class="info-list">

<div class="info-row">

<div class="label">
📍 Location
</div>

<div class="value">
<?php echo htmlspecialchars($row['location']); ?>
</div>

</div>

<div class="info-row">

<div class="label">
🛏 Room Type
</div>

<div class="value">
<?php echo htmlspecialchars($row['room_type']); ?>
</div>

</div>

<div class="info-row">

<div class="label">
👥 Suitable For
</div>

<div class="value">
<?php echo htmlspecialchars($row['gender']); ?>
</div>

</div>

</div>

<div class="bottom">

<div class="price">

₹<?php echo number_format($row['price']); ?>

<span>/month</span>

</div>

<div class="actions">

<a
class="btn btn-view"
href="pg_details.php?pg_id=<?php echo $row['pg_id']; ?>"
>
View Details
</a>

<a
class="btn btn-remove"
href="toggle_wishlist.php?pg_id=<?php echo $row['pg_id']; ?>"
>
Remove
</a>

</div>

</div>

</div>

<?php } ?>

</div>

<?php } else { ?>

<!-- ================= EMPTY ================= -->

<div class="empty">

<div class="empty-icon">
💜
</div>

<h2>Wishlist is Empty</h2>

<p>
You haven’t saved any PGs yet. Explore top-rated properties and add them to your wishlist for quick access later.
</p>

<a href="search.php">
Browse PGs
</a>

</div>

<?php } ?>

<!-- ================= FOOTER ================= -->

<div class="footer">

© <?php echo date("Y"); ?> StayEase. Designed for comfortable student living.

</div>

</div>

</body>
</html>