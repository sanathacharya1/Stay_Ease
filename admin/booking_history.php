<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

include("../includes/db.php");

$query = mysqli_query($conn,"
SELECT
b.booking_id,
b.check_in_date,
b.booking_status,
b.created_at,

u.name AS user_name,
u.email,

p.pg_name,
p.location,
p.price,

o.name AS owner_name,

pay.payment_status,
pay.amount,
pay.payment_date,
pay.admin_commission

FROM bookings b

JOIN users u
ON b.user_id = u.user_id

JOIN pg_listings p
ON b.pg_id = p.pg_id

JOIN pg_owner o
ON b.owner_id = o.owner_id

LEFT JOIN payments pay
ON b.booking_id = pay.booking_id

ORDER BY b.booking_id DESC
");

$total = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>Admin Booking History | StayEase</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Inter',sans-serif;
}

body{
background:
radial-gradient(circle at top left,#dbeafe 0%,transparent 28%),
radial-gradient(circle at bottom right,#ede9fe 0%,transparent 28%),
linear-gradient(180deg,#ffffff,#f8fafc);
min-height:100vh;
color:#111827;
}

.navbar{
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 35px;
background:rgba(255,255,255,.8);
backdrop-filter:blur(18px);
border-bottom:1px solid #eef2f7;
position:sticky;
top:0;
z-index:999;
}

.logo{
font-size:30px;
font-weight:900;
}

.logo span{
background:linear-gradient(135deg,#6366f1,#8b5cf6);
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.back{
text-decoration:none;
padding:12px 18px;
border-radius:14px;
background:#111827;
color:white;
font-weight:800;
}

.wrapper{
max-width:1500px;
margin:auto;
padding:35px 24px 70px;
}

.hero{
margin-bottom:30px;
}

.hero h1{
font-size:48px;
font-weight:900;
margin-bottom:10px;
}

.hero p{
color:#64748b;
line-height:1.8;
max-width:750px;
}

.stats{
margin-bottom:28px;
display:inline-block;
padding:18px 24px;
border-radius:22px;
background:white;
box-shadow:0 15px 40px rgba(0,0,0,.05);
font-weight:800;
}

.table-box{
background:rgba(255,255,255,.85);
backdrop-filter:blur(18px);
border-radius:30px;
overflow:auto;
box-shadow:0 18px 45px rgba(0,0,0,.06);
}

table{
width:100%;
border-collapse:collapse;
min-width:1300px;
}

th{
background:#f8fafc;
padding:18px;
font-size:13px;
text-align:left;
color:#64748b;
font-weight:800;
}

td{
padding:18px;
border-bottom:1px solid #eef2f7;
font-size:14px;
vertical-align:top;
}

tr:hover{
background:#fafafa;
}

.bold{
font-weight:800;
}

.sub{
font-size:12px;
color:#64748b;
margin-top:4px;
}

.badge{
padding:9px 14px;
border-radius:999px;
font-size:12px;
font-weight:800;
display:inline-block;
}

.green{
background:#dcfce7;
color:#166534;
}

.orange{
background:#fef3c7;
color:#92400e;
}

.red{
background:#fee2e2;
color:#991b1b;
}

.blue{
background:#dbeafe;
color:#1d4ed8;
}

.price{
font-weight:900;
font-size:16px;
color:#4f46e5;
}

</style>

</head>

<body>

<div class="navbar">

<div class="logo">
Stay<span>Ease</span>
</div>

<a href="dashboard.php" class="back">
← Dashboard
</a>

</div>

<div class="wrapper">

<div class="hero">

<h1>Booking History</h1>

<p>
Monitor every booking, payment, commission and transaction happening across the StayEase platform.
</p>

</div>

<div class="stats">
Total Records : <?php echo $total; ?>
</div>

<div class="table-box">

<table>

<tr>

<th>Booking</th>
<th>User</th>
<th>Owner</th>
<th>PG Details</th>
<th>Check In</th>
<th>Booking</th>
<th>Payment</th>
<th>Revenue</th>

</tr>

<?php while($row=mysqli_fetch_assoc($query)){ ?>

<tr>

<td>

<div class="bold">
#STAY<?php echo $row['booking_id']; ?>
</div>

<div class="sub">
<?php echo date("d M Y",strtotime($row['created_at'])); ?>
</div>

</td>

<td>

<div class="bold">
<?php echo $row['user_name']; ?>
</div>

<div class="sub">
<?php echo $row['email']; ?>
</div>

</td>

<td>

<div class="bold">
<?php echo $row['owner_name']; ?>
</div>

</td>

<td>

<div class="bold">
<?php echo $row['pg_name']; ?>
</div>

<div class="sub">
<?php echo $row['location']; ?>
</div>

</td>

<td>

<div class="bold">
<?php echo date("d M Y",strtotime($row['check_in_date'])); ?>
</div>

</td>

<td>

<?php

$status = $row['booking_status'];

if($status=="Confirmed"){
echo "<span class='badge green'>Confirmed</span>";
}
elseif($status=="Pending"){
echo "<span class='badge orange'>Pending</span>";
}
elseif($status=="Completed"){
echo "<span class='badge blue'>Completed</span>";
}
else{
echo "<span class='badge red'>Cancelled</span>";
}

?>

</td>

<td>

<?php

$pay = $row['payment_status'];

if($pay=="Completed"){
echo "<span class='badge green'>Paid</span>";
}
elseif($pay=="Pending"){
echo "<span class='badge orange'>Pending</span>";
}
else{
echo "<span class='badge red'>Failed</span>";
}

?>

<div class="sub">

<?php

if($row['payment_date']){
echo date("d M Y • h:i A",
strtotime($row['payment_date']));
}

?>

</div>

</td>

<td>

<div class="price">
₹<?php echo number_format($row['amount']); ?>
</div>

<div class="sub">
Admin Commission:
₹<?php echo number_format($row['admin_commission']); ?>
</div>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>