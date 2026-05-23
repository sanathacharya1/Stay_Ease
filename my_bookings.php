<?php
session_start();
include("includes/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* BOOKINGS QUERY */

$query = "
SELECT bookings.*, 
pg_listings.pg_name, 
pg_listings.location, 
pg_listings.price,
payments.payment_status,
payments.refund_amount,
payments.refund_status

FROM bookings

JOIN pg_listings 
ON bookings.pg_id = pg_listings.pg_id

LEFT JOIN payments 
ON bookings.booking_id = payments.booking_id

WHERE bookings.user_id='$user_id'

ORDER BY bookings.created_at DESC
";

$result = mysqli_query($conn,$query);

$total_bookings = mysqli_num_rows($result);

$confirmed = 0;
$pending = 0;
$cancelled = 0;

mysqli_data_seek($result,0);

while($count = mysqli_fetch_assoc($result)){

    if($count['booking_status']=="Confirmed"){
        $confirmed++;
    }

    if($count['booking_status']=="Pending"){
        $pending++;
    }

    if($count['booking_status']=="Cancelled"){
        $cancelled++;
    }

}

mysqli_data_seek($result,0);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>My Bookings | StayEase</title>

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
--muted:#64748b;
--border:#e2e8f0;
--bg:#f8fafc;
}

body{
background:
radial-gradient(circle at top left,#dbeafe 0%,transparent 28%),
radial-gradient(circle at bottom right,#ede9fe 0%,transparent 28%),
linear-gradient(180deg,#ffffff,#f8fafc);
min-height:100vh;
overflow-x:hidden;
color:#111827;
}

/* NAVBAR */

.navbar{
position:sticky;
top:0;
z-index:999;
display:flex;
justify-content:space-between;
align-items:center;
padding:18px 34px;
background:rgba(255,255,255,.72);
backdrop-filter:blur(20px);
border-bottom:1px solid rgba(255,255,255,.8);
box-shadow:0 10px 30px rgba(15,23,42,.05);
flex-wrap:wrap;
gap:14px;
}

.nav-left{
display:flex;
align-items:center;
gap:14px;
}

.back-btn{
width:46px;
height:46px;
border-radius:15px;
display:flex;
align-items:center;
justify-content:center;
text-decoration:none;
background:white;
font-size:22px;
font-weight:900;
color:#111827;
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
transition:.25s;
}

.home-btn{
background:#eef2ff;
color:var(--primary);
}

.profile-btn{
background:#111827;
color:white;
}

.nav-btn:hover{
transform:translateY(-2px);
}

/* WRAPPER */

.wrapper{
max-width:1400px;
margin:auto;
padding:40px 22px 80px;
}

/* HERO */

.hero{
display:flex;
justify-content:space-between;
align-items:center;
gap:20px;
flex-wrap:wrap;
margin-bottom:35px;
}

.hero h1{
font-size:52px;
font-weight:900;
letter-spacing:-2px;
margin-bottom:10px;
}

.hero p{
font-size:16px;
color:var(--muted);
line-height:1.8;
max-width:700px;
}

/* STATS */

.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
margin-bottom:40px;
}

.stat{
padding:28px;
border-radius:30px;
color:white;
position:relative;
overflow:hidden;
box-shadow:0 20px 45px rgba(15,23,42,.08);
}

.stat::after{
content:'';
position:absolute;
right:-30px;
top:-30px;
width:120px;
height:120px;
border-radius:50%;
background:rgba(255,255,255,.12);
}

.stat h2{
font-size:42px;
font-weight:900;
margin-bottom:8px;
position:relative;
z-index:2;
}

.stat p{
position:relative;
z-index:2;
}

.stat:nth-child(1){
background:linear-gradient(135deg,#4f46e5,#6366f1);
}

.stat:nth-child(2){
background:linear-gradient(135deg,#10b981,#059669);
}

.stat:nth-child(3){
background:linear-gradient(135deg,#f59e0b,#f97316);
}

.stat:nth-child(4){
background:linear-gradient(135deg,#ef4444,#dc2626);
}

/* GRID */

.grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(390px,1fr));
gap:26px;
}

/* CARD */

.card{
background:rgba(255,255,255,.82);
backdrop-filter:blur(20px);
border:1px solid rgba(255,255,255,.9);
border-radius:34px;
padding:28px;
box-shadow:0 20px 55px rgba(15,23,42,.07);
transition:.3s;
position:relative;
overflow:hidden;
}

.card::before{
content:'';
position:absolute;
top:0;
left:0;
width:100%;
height:5px;
background:linear-gradient(90deg,#6366f1,#8b5cf6);
}

.card:hover{
transform:translateY(-6px);
box-shadow:0 28px 60px rgba(15,23,42,.12);
}

/* TOP */

.card-top{
display:flex;
justify-content:space-between;
gap:15px;
margin-bottom:20px;
align-items:flex-start;
}

.pg-name{
font-size:26px;
font-weight:900;
margin-bottom:8px;
line-height:1.2;
}

.booking-id{
font-size:13px;
font-weight:700;
color:#64748b;
}

.price{
font-size:24px;
font-weight:900;
color:#4f46e5;
}

/* INFO */

.info{
display:grid;
gap:12px;
margin-bottom:22px;
}

.row{
display:flex;
justify-content:space-between;
padding:14px 16px;
border-radius:16px;
background:#f8fafc;
font-size:14px;
gap:14px;
}

.label{
color:#64748b;
font-weight:700;
}

.value{
font-weight:800;
text-align:right;
}

/* BADGES */

.badges{
display:flex;
gap:10px;
flex-wrap:wrap;
margin-bottom:24px;
}

.badge{
padding:9px 15px;
border-radius:999px;
font-size:12px;
font-weight:900;
}

.pending{
background:#fef3c7;
color:#92400e;
}

.confirmed{
background:#dcfce7;
color:#166534;
}

.cancelled{
background:#fee2e2;
color:#991b1b;
}

.payment{
background:#eef2ff;
color:#4338ca;
}

/* ACTIONS */

.actions{
display:flex;
gap:12px;
flex-wrap:wrap;
}

.btn{
flex:1;
text-align:center;
text-decoration:none;
padding:14px;
border-radius:18px;
font-size:14px;
font-weight:900;
transition:.25s;
}

.primary{
background:linear-gradient(135deg,#111827,#374151);
color:white;
}

.primary:hover{
transform:translateY(-2px);
}

.danger{
background:#fff1f2;
color:#be123c;
border:1px solid #fecdd3;
}

.danger:hover{
background:#be123c;
color:white;
}

/* REFUND */

.refund{
margin-top:22px;
padding:18px;
border-radius:20px;
background:#f8fafc;
border:1px dashed #cbd5e1;
line-height:1.8;
font-size:14px;
}

.refund strong{
color:#059669;
}

/* EMPTY */

.empty{
padding:80px 25px;
text-align:center;
background:white;
border-radius:34px;
box-shadow:0 20px 50px rgba(15,23,42,.06);
}

.empty h2{
font-size:36px;
margin-bottom:12px;
}

.empty p{
color:#64748b;
margin-bottom:22px;
}

.empty a{
display:inline-block;
text-decoration:none;
padding:14px 22px;
border-radius:18px;
background:linear-gradient(135deg,#6366f1,#8b5cf6);
color:white;
font-weight:800;
}

/* MOBILE */

@media(max-width:768px){

.navbar{
padding:16px;
}

.hero h1{
font-size:38px;
}

.wrapper{
padding:25px 16px 60px;
}

.grid{
grid-template-columns:1fr;
}

.stats{
grid-template-columns:1fr;
}

.card{
padding:22px;
border-radius:28px;
}

.pg-name{
font-size:22px;
}

.row{
flex-direction:column;
align-items:flex-start;
}

.value{
text-align:left;
}

.actions{
flex-direction:column;
}

}

</style>

</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

<div class="nav-left">

<a href="javascript:history.back()"
class="back-btn">
←
</a>

<div class="logo">
Stay<span>Ease</span>
</div>

</div>

<div class="nav-actions">

<a href="index.php"
class="nav-btn home-btn">
Home
</a>

<a href="profile.php"
class="nav-btn profile-btn">
Profile
</a>

</div>

</div>

<!-- CONTENT -->

<div class="wrapper">

<!-- HERO -->

<div class="hero">

<div>

<h1>My Bookings</h1>

<p>
Track your current stays, monitor payments,
continue pending bookings, and manage
your StayEase reservations professionally.
</p>

</div>

</div>

<!-- STATS -->

<div class="stats">

<div class="stat">
<h2><?php echo $total_bookings; ?></h2>
<p>Total Bookings</p>
</div>

<div class="stat">
<h2><?php echo $confirmed; ?></h2>
<p>Confirmed</p>
</div>

<div class="stat">
<h2><?php echo $pending; ?></h2>
<p>Pending</p>
</div>

<div class="stat">
<h2><?php echo $cancelled; ?></h2>
<p>Cancelled</p>
</div>

</div>

<?php if(mysqli_num_rows($result)>0){ ?>

<div class="grid">

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<div class="card">

<div class="card-top">

<div>

<div class="pg-name">
<?php echo htmlspecialchars($row['pg_name']); ?>
</div>

<div class="booking-id">
Booking ID :
#STAY<?php echo $row['booking_id']; ?>
</div>

</div>

<div class="price">
₹<?php echo number_format($row['price']); ?>
</div>

</div>

<div class="info">

<div class="row">
<div class="label">Location</div>
<div class="value">
<?php echo htmlspecialchars($row['location']); ?>
</div>
</div>

<div class="row">
<div class="label">Check In</div>
<div class="value">
<?php echo $row['check_in_date']; ?>
</div>
</div>

<div class="row">
<div class="label">Booked On</div>
<div class="value">
<?php echo date("d M Y",
strtotime($row['created_at'])); ?>
</div>
</div>

<?php if(!empty($row['payment_status']) && 
$row['payment_status'] == 'Completed'){ ?>

<div class="row">
<div class="label">Paid On</div>
<div class="value">

<?php

$payment_time = mysqli_query($conn,"
SELECT payment_date
FROM payments
WHERE booking_id='".$row['booking_id']."'
LIMIT 1
");

$payment_data = mysqli_fetch_assoc($payment_time);

if(!empty($payment_data['payment_date'])){

echo date(
"d M Y • h:i A",
strtotime($payment_data['payment_date'])
);

}else{

echo "Payment Completed";

}

?>

</div>
</div>

<?php } ?>

</div>

<div class="badges">

<div class="badge <?php echo strtolower($row['booking_status']); ?>">
<?php echo $row['booking_status']; ?>
</div>

<div class="badge payment">
<?php echo $row['payment_status']
? $row['payment_status']
: 'Pending Payment'; ?>
</div>

</div>

<div class="actions">

<?php
if($row['booking_status']=='Pending' &&
($row['payment_status']==NULL ||
$row['payment_status']=='Pending')){
?>

<a href="payment.php?pg_id=<?php echo $row['pg_id']; ?>&check_in_date=<?php echo $row['check_in_date']; ?>"
class="btn primary">

Continue Booking

</a>

<?php } ?>

<?php if($row['booking_status']!='Cancelled'){ ?>

<a href="cancel_booking.php?booking_id=<?php echo $row['booking_id']; ?>"
class="btn danger"
onclick="return confirm('Cancel this booking?')">

Cancel Booking

</a>

<?php } ?>

</div>

<?php if($row['booking_status']=='Cancelled'){ ?>

<div class="refund">

Refund Amount :
<strong>
₹<?php echo number_format($row['refund_amount']); ?>
</strong>

<br>



</div>

<?php } ?>

</div>

<?php } ?>

</div>

<?php } else { ?>

<div class="empty">

<h2>No Bookings Yet</h2>

<p>
You haven't booked any PG yet.
Start exploring premium stays now.
</p>

<a href="search.php">
Browse PGs
</a>

</div>

<?php } ?>

</div>

</body>
</html>