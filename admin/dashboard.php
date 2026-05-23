<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

include("../includes/db.php");

/* TOTAL USERS */
$user_query = "SELECT COUNT(*) as total_users FROM users";
$user_result = mysqli_query($conn,$user_query);
$user_data = mysqli_fetch_assoc($user_result);

/* TOTAL OWNERS */
$owner_query = "SELECT COUNT(*) as total_owners FROM pg_owner";
$owner_result = mysqli_query($conn,$owner_query);
$owner_data = mysqli_fetch_assoc($owner_result);

/* ACTIVE OWNERS */
$owner_query2 = "SELECT COUNT(*) as active_owners FROM pg_owner WHERE status='active'";
$owner_result2 = mysqli_query($conn,$owner_query2);
$owner_data2 = mysqli_fetch_assoc($owner_result2);

/* BLOCKED OWNERS */
$owner_query1 = "SELECT COUNT(*) as blocked_owners FROM pg_owner WHERE status='blocked'";
$owner_result1 = mysqli_query($conn,$owner_query1);
$owner_data1 = mysqli_fetch_assoc($owner_result1);

/* TOTAL PG */
$pg_query = "SELECT COUNT(*) as total_pg FROM pg_listings";
$pg_result = mysqli_query($conn,$pg_query);
$pg_data = mysqli_fetch_assoc($pg_result);

/* BOOKINGS */
$booking_query = "
SELECT COUNT(*) as total_bookings 
FROM bookings
JOIN pg_listings ON bookings.pg_id = pg_listings.pg_id
WHERE booking_status != 'Cancelled'
";
$booking_result = mysqli_query($conn,$booking_query);
$booking_data = mysqli_fetch_assoc($booking_result);

/* COMMISSION */
/* COMMISSION */
$commission_query = "
SELECT SUM(
CASE
WHEN b.booking_status != 'Cancelled'
THEN payments.admin_commission
ELSE 0
END
) as commission

FROM payments

JOIN bookings b
ON payments.booking_id = b.booking_id

WHERE payments.payment_status='Completed'
";
$commission_result = mysqli_query($conn,$commission_query);
$commission_data = mysqli_fetch_assoc($commission_result);

$totalCommission = $commission_data['commission'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin Dashboard | StayEase</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Inter,Segoe UI,sans-serif;
}

body{
background:
radial-gradient(circle at top left,#eef2ff 0%,transparent 28%),
radial-gradient(circle at bottom right,#ede9fe 0%,transparent 28%),
linear-gradient(180deg,#ffffff,#f8fafc);
color:#111827;
min-height:100vh;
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
background:rgba(255,255,255,.82);
backdrop-filter:blur(18px);
border-bottom:1px solid rgba(0,0,0,.06);
}

.brand{
display:flex;
align-items:center;
gap:12px;
}

.logo{
width:42px;
height:42px;
border-radius:14px;
display:flex;
align-items:center;
justify-content:center;
font-weight:800;
color:white;
background:linear-gradient(135deg,#111827,#4f46e5);
box-shadow:0 12px 22px rgba(79,70,229,.25);
}

.brand-text h2{
font-size:22px;
font-weight:900;
line-height:1;
}

.brand-text p{
font-size:13px;
color:#6b7280;
margin-top:4px;
}

.nav-links{
display:flex;
gap:10px;
flex-wrap:wrap;
}

.nav-links a{
text-decoration:none;
padding:11px 16px;
border-radius:14px;
font-size:14px;
font-weight:700;
color:#374151;
transition:.25s;
}

.nav-links a:hover{
background:#eef2ff;
color:#4f46e5;
}

/* ================= HEADER ================= */

.hero{
padding:38px 38px 10px;
}

.hero h1{
font-size:42px;
font-weight:900;
letter-spacing:-1.5px;
margin-bottom:10px;
}

.hero p{
font-size:16px;
color:#6b7280;
max-width:700px;
line-height:1.7;
}

/* ================= GRID ================= */

.dashboard{
padding:25px 38px 60px;
display:grid;
grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
gap:22px;
}

/* ================= CARD ================= */

.card{
position:relative;
overflow:hidden;
background:rgba(255,255,255,.88);
border:1px solid rgba(255,255,255,.9);
backdrop-filter:blur(18px);
border-radius:26px;
padding:24px;
box-shadow:0 18px 45px rgba(15,23,42,.08);
transition:.28s;
cursor:pointer;
}

.card:hover{
transform:translateY(-6px);
box-shadow:0 25px 55px rgba(15,23,42,.12);
}

.card::after{
content:'';
position:absolute;
top:0;
left:0;
width:100%;
height:4px;
background:linear-gradient(90deg,#4f46e5,#7c3aed);
}

.card-top{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:18px;
}

.icon{
width:52px;
height:52px;
border-radius:18px;
display:flex;
align-items:center;
justify-content:center;
font-size:24px;
background:#eef2ff;
}

.badge{
font-size:12px;
font-weight:800;
padding:8px 12px;
border-radius:999px;
background:#f8fafc;
color:#64748b;
}

.label{
font-size:15px;
font-weight:700;
color:#6b7280;
margin-bottom:10px;
}

.value{
font-size:40px;
font-weight:900;
letter-spacing:-1px;
color:#111827;
line-height:1;
}

.sub{
margin-top:10px;
font-size:13px;
color:#94a3b8;
}

/* COLORS */

.users .icon{background:#dbeafe;}
.owners .icon{background:#dcfce7;}
.active .icon{background:#ecfccb;}
.blocked .icon{background:#fee2e2;}
.pg .icon{background:#f3e8ff;}
.booking .icon{background:#fef3c7;}
.money .icon{background:#ccfbf1;}

/* ================= MODAL ================= */

.modal{
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(15,23,42,.45);
backdrop-filter:blur(6px);
z-index:9999;
padding:20px;
}

.modal-box{
background:white;
max-width:950px;
width:100%;
margin:45px auto;
border-radius:28px;
padding:28px;
max-height:85vh;
overflow-y:auto;
box-shadow:0 25px 60px rgba(0,0,0,.18);
animation:fadeUp .25s ease;
}

@keyframes fadeUp{
from{
opacity:0;
transform:translateY(20px);
}
to{
opacity:1;
transform:translateY(0);
}
}

.modal-head{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}

.modal-head h2{
font-size:28px;
font-weight:900;
}

.close{
width:42px;
height:42px;
border:none;
border-radius:14px;
cursor:pointer;
font-size:24px;
background:#f3f4f6;
transition:.2s;
}

.close:hover{
background:#eef2ff;
color:#4f46e5;
}

table{
width:100%;
border-collapse:collapse;
}

table th{
text-align:left;
padding:14px;
font-size:14px;
background:#f8fafc;
color:#475569;
}

table td{
padding:14px;
border-bottom:1px solid #eef2f7;
font-size:14px;
}

/* ================= MOBILE ================= */

@media(max-width:768px){

.navbar{
padding:16px;
flex-direction:column;
gap:14px;
align-items:flex-start;
}

.hero{
padding:26px 16px 8px;
}

.hero h1{
font-size:30px;
}

.dashboard{
padding:18px 16px 45px;
grid-template-columns:1fr;
}

.card{
padding:20px;
}

.value{
font-size:32px;
}

.modal-box{
padding:18px;
margin-top:20px;
}

}

</style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">

<div class="brand">
<div class="logo">S</div>

<div class="brand-text">
<h2>StayEase</h2>
<p>Admin Control Center</p>
</div>
</div>

<div class="nav-links">
<a href="../index.php">Website</a>
<a href="manage_owners.php">Owners</a>
<a href="manage_pg.php">PGs</a>
<a href="messages.php">Messages</a>
<a href="../logout.php">Logout</a>
</div>

</div>

<!-- HERO -->
<div class="hero">
<h1>Dashboard Overview</h1>
<p>
Track platform growth, monitor listings, bookings and commissions with a clean modern control panel.
</p>
</div>

<!-- DASHBOARD -->
<div class="dashboard">

<div class="card users" onclick="openModal('users')">
<div class="card-top">
<div class="icon">👤</div>
<div class="badge">Users</div>
</div>
<div class="label">Total Users</div>
<div class="value count" data-target="<?php echo $user_data['total_users']; ?>">0</div>
<div class="sub">Registered users</div>
</div>

<div class="card owners">
<div class="card-top">
<div class="icon">🏠</div>
<div class="badge">Owners</div>
</div>
<div class="label">Total Owners</div>
<div class="value count" data-target="<?php echo $owner_data['total_owners']; ?>">0</div>
<div class="sub">All PG owners</div>
</div>

<div class="card active" onclick="openModal('active_owners')">
<div class="card-top">
<div class="icon">✅</div>
<div class="badge">Active</div>
</div>
<div class="label">Active Owners</div>
<div class="value count" data-target="<?php echo $owner_data2['active_owners']; ?>">0</div>
<div class="sub">Currently active</div>
</div>

<div class="card blocked" onclick="openModal('blocked_owners')">
<div class="card-top">
<div class="icon">⛔</div>
<div class="badge">Blocked</div>
</div>
<div class="label">Blocked Owners</div>
<div class="value count" data-target="<?php echo $owner_data1['blocked_owners']; ?>">0</div>
<div class="sub">Restricted accounts</div>
</div>

<div class="card pg" onclick="openModal('pg')">
<div class="card-top">
<div class="icon">🏢</div>
<div class="badge">Listings</div>
</div>
<div class="label">Total PGs</div>
<div class="value count" data-target="<?php echo $pg_data['total_pg']; ?>">0</div>
<div class="sub">Live properties</div>
</div>

<div class="card booking" onclick="openModal('bookings')">
<div class="card-top">
<div class="icon">📅</div>
<div class="badge">Bookings</div>
</div>
<div class="label">Total Bookings</div>
<div class="value count" data-target="<?php echo $booking_data['total_bookings']; ?>">0</div>
<div class="sub">Non-cancelled</div>
</div>

<div class="card money">
<div class="card-top">
<div class="icon">💰</div>
<div class="badge">Revenue</div>
</div>
<div class="label">Commission Earned</div>
<div class="value count-money" data-target="<?php echo $totalCommission; ?>">₹0</div>
<div class="sub">Completed payments only</div>
</div>

</div>

<!-- MODAL -->
<div class="modal" id="dataModal">

<div class="modal-box">

<div class="modal-head">
<h2 id="modalTitle">Details</h2>
<button class="close" onclick="closeModal()">×</button>
</div>

<div id="modalData">Loading...</div>

</div>

</div>

<script>

/* ================= COUNT ANIMATION ================= */

function animateCount(el, prefix=""){
let target = parseInt(el.getAttribute("data-target")) || 0;
let duration = 3000;
let start = 0;
let startTime = null;

function update(timestamp){
if(!startTime) startTime = timestamp;

let progress = Math.min((timestamp - startTime) / duration, 1);

let value = Math.floor(progress * target);

el.innerText = prefix + value.toLocaleString();

if(progress < 1){
requestAnimationFrame(update);
}else{
el.innerText = prefix + target.toLocaleString();
}
}

requestAnimationFrame(update);
}

document.querySelectorAll(".count").forEach(el=>{
animateCount(el);
});

document.querySelectorAll(".count-money").forEach(el=>{
animateCount(el,"₹");
});

/* ================= MODAL ================= */

function openModal(type){

document.getElementById("dataModal").style.display = "block";
document.getElementById("modalData").innerHTML = "Loading...";

fetch("fetch_data.php?type="+type)
.then(res => res.text())
.then(data => {

document.getElementById("modalData").innerHTML = data;

let titles = {
users:"All Users",
active_owners:"Active Owners",
blocked_owners:"Blocked Owners",
pg:"PG Listings",
bookings:"Bookings"
};

document.getElementById("modalTitle").innerText = titles[type] || "Details";

});

}

function closeModal(){
document.getElementById("dataModal").style.display = "none";
}

window.onclick = function(e){
if(e.target.id === "dataModal"){
closeModal();
}
}

</script>

</body>
</html>