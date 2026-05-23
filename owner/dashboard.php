<?php
include("owner_auth.php");

$owner_id = $_SESSION['owner_id'];

/* TOTAL PG */
$pg_query = mysqli_query($conn,"
SELECT COUNT(*) as total_pg
FROM pg_listings
WHERE owner_id='$owner_id'
");
$pg_data = mysqli_fetch_assoc($pg_query);

/* ACTIVE BOOKINGS ONLY */
$booking_query = mysqli_query($conn,"
SELECT COUNT(*) as total_booking
FROM bookings
WHERE owner_id='$owner_id'
AND booking_status IN ('Pending','Confirmed','Completed')
");
$booking_data = mysqli_fetch_assoc($booking_query);

/* TOTAL REVENUE */
$revenue_query = mysqli_query($conn,"
SELECT SUM(
CASE
WHEN owner_profit IS NOT NULL AND owner_profit > 0
THEN owner_profit
ELSE amount * 0.80
END
) as revenue
FROM payments
JOIN bookings b ON payments.booking_id = b.booking_id
WHERE b.owner_id='$owner_id'
AND payments.payment_status='Completed'
");
$revenue_data = mysqli_fetch_assoc($revenue_query);

/* REVENUE GRAPH */
$chart_query = mysqli_query($conn,"
SELECT DATE(payment_date) as date,
SUM(
CASE
WHEN owner_profit IS NOT NULL AND owner_profit > 0
THEN owner_profit
ELSE amount * 0.80
END
) as revenue
FROM payments
JOIN bookings b ON payments.booking_id = b.booking_id
WHERE b.owner_id='$owner_id'
AND payments.payment_status='Completed'
GROUP BY DATE(payment_date)
ORDER BY DATE(payment_date)
");

$dates = [];
$revenues = [];

while($row = mysqli_fetch_assoc($chart_query)){
    $dates[] = date("d M", strtotime($row['date']));
    $revenues[] = $row['revenue'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>Owner Dashboard | StayEase</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Inter,'Segoe UI',sans-serif;
}

:root{
--accent:#6366f1;
--accent2:#8b5cf6;
--green:#10b981;
--red:#ef4444;
--orange:#f59e0b;
--blue:#3b82f6;
--text:#111827;
--muted:#6b7280;
}

body{
background:
radial-gradient(circle at top left,#e0e7ff 0%,transparent 28%),
radial-gradient(circle at bottom right,#dbeafe 0%,transparent 25%),
linear-gradient(180deg,#ffffff,#f8fafc);
min-height:100vh;
color:var(--text);
overflow-x:hidden;
}

/* NAVBAR */

.navbar{
position:sticky;
top:0;
z-index:1000;
display:flex;
justify-content:space-between;
align-items:center;
padding:18px 34px;
background:rgba(255,255,255,.75);
backdrop-filter:blur(18px);
box-shadow:0 10px 30px rgba(0,0,0,.05);
flex-wrap:wrap;
gap:14px;
}

.logo{
font-size:30px;
font-weight:900;
}

.logo span{
background:linear-gradient(135deg,var(--accent),var(--accent2));
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.nav-links{
display:flex;
gap:10px;
flex-wrap:wrap;
}

.nav-links a{
text-decoration:none;
padding:12px 16px;
border-radius:14px;
font-size:14px;
font-weight:800;
color:#374151;
transition:.25s;
}

.nav-links a:hover{
background:#eef2ff;
color:var(--accent);
transform:translateY(-2px);
}

.logout{
background:#111827;
color:white !important;
}

/* WRAPPER */

.wrapper{
max-width:1450px;
margin:auto;
padding:35px 22px 70px;
}

/* HERO */

.hero{
margin-bottom:35px;
}

.hero h1{
font-size:52px;
font-weight:900;
line-height:1.1;
margin-bottom:10px;
}

.hero h1 span{
background:linear-gradient(135deg,var(--accent),var(--accent2));
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.hero p{
font-size:16px;
color:var(--muted);
line-height:1.7;
max-width:700px;
}

/* STATS */

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:22px;
margin-bottom:35px;
}

.card{
background:rgba(255,255,255,.82);
backdrop-filter:blur(18px);
border-radius:28px;
padding:28px;
position:relative;
overflow:hidden;
box-shadow:0 18px 45px rgba(0,0,0,.06);
transition:.3s;
}

.card:hover{
transform:translateY(-6px);
}

.card::before{
content:'';
position:absolute;
width:180px;
height:180px;
background:linear-gradient(135deg,#6366f120,#8b5cf620);
border-radius:50%;
top:-60px;
right:-60px;
}

.card-icon{
font-size:34px;
margin-bottom:16px;
}

.card h3{
font-size:15px;
color:var(--muted);
margin-bottom:10px;
}

.card h2{
font-size:42px;
font-weight:900;
}

/* CHART */

.chart-card{
background:rgba(255,255,255,.85);
backdrop-filter:blur(18px);
border-radius:30px;
padding:28px;
margin-bottom:40px;
box-shadow:0 18px 45px rgba(0,0,0,.05);
}

.chart-head{
margin-bottom:25px;
}

.chart-head h2{
font-size:30px;
font-weight:900;
margin-bottom:6px;
}

.chart-head p{
color:var(--muted);
}

.chart-box{
width:100%;
height:420px;
position:relative;
}

/* HISTORY */

.table-card{
background:rgba(255,255,255,.86);
backdrop-filter:blur(18px);
border-radius:30px;
padding:26px;
box-shadow:0 18px 45px rgba(0,0,0,.05);
}

.table-head{
margin-bottom:24px;
}

.table-head h2{
font-size:32px;
font-weight:900;
margin-bottom:6px;
}

.table-head p{
color:var(--muted);
}

.booking-list{
display:flex;
flex-direction:column;
gap:18px;
}

/* BOOKING ITEM */

.booking-item{
background:#fff;
border-radius:24px;
padding:22px;
display:grid;
grid-template-columns:1.6fr 2fr 1.2fr 1.5fr 1.5fr 1.3fr 1.2fr;
gap:18px;
align-items:center;
border:1px solid #eef2f7;
transition:.25s;
}

.booking-item:hover{
transform:translateY(-3px);
box-shadow:0 10px 30px rgba(0,0,0,.06);
}

.label{
font-size:12px;
font-weight:700;
color:#94a3b8;
margin-bottom:6px;
text-transform:uppercase;
}

.value{
font-size:15px;
font-weight:800;
color:#111827;
line-height:1.5;
}

.sub{
font-size:12px;
color:#6b7280;
margin-top:4px;
}

/* BADGES */

.badge{
display:inline-flex;
align-items:center;
justify-content:center;
padding:10px 16px;
border-radius:999px;
font-size:12px;
font-weight:800;
width:fit-content;
}

.green{
background:#ecfdf5;
color:#047857;
}

.red{
background:#fef2f2;
color:#dc2626;
}

.orange{
background:#fff7ed;
color:#c2410c;
}

.blue{
background:#eff6ff;
color:#1d4ed8;
}

/* BUTTONS */

.action-btn{
display:inline-block;
padding:11px 16px;
border-radius:14px;
text-decoration:none;
font-size:13px;
font-weight:800;
transition:.25s;
margin:2px;
}

.reject{
background:#fef2f2;
color:#dc2626;
}

.reject:hover{
background:#ef4444;
color:white;
}

/* MOBILE */

@media(max-width:1100px){

.booking-item{
grid-template-columns:1fr;
}

.hero h1{
font-size:38px;
}

.navbar{
padding:16px;
}

.wrapper{
padding:22px 14px 50px;
}

.chart-box{
height:320px;
}

}

</style>
</head>

<body>

<div class="navbar">

<div class="logo">
Stay<span>Ease</span>
</div>

<div class="nav-links">
<a href="add_pg.php">Add PG</a>
<a href="manage_pg.php">Manage PG</a>
<a href="messages.php">Messages</a>
<a href="profile.php">Profile</a>
<a href="../logout.php" class="logout">Logout</a>
</div>

</div>

<div class="wrapper">

<!-- HERO -->

<div class="hero">

<h1>
Welcome,
<span><?php echo $_SESSION['owner_name']; ?></span>
</h1>

<p>
Track bookings, monitor revenue and manage your PG listings with a premium smart dashboard experience.
</p>

</div>

<!-- STATS -->

<div class="cards">

<div class="card">
<div class="card-icon">🏠</div>
<h3>Total PG Listings</h3>
<h2 class="counter" data-target="<?php echo $pg_data['total_pg']; ?>">0</h2>
</div>

<div class="card">
<div class="card-icon">📅</div>
<h3>Active Bookings</h3>
<h2 class="counter" data-target="<?php echo $booking_data['total_booking']; ?>">0</h2>
</div>

<div class="card">
<div class="card-icon">💰</div>
<h3>Total Revenue</h3>
<h2>
₹<span class="counter" data-target="<?php echo $revenue_data['revenue'] ?? 0; ?>">0</span>
</h2>
</div>

</div>

<!-- CHART -->

<div class="chart-card">

<div class="chart-head">
<h2>Revenue Overview</h2>
<p>Track daily revenue and earnings growth</p>
</div>

<div class="chart-box">
<canvas id="revenueChart"></canvas>
</div>

</div>

<!-- BOOKING HISTORY -->

<div class="table-card">

<div class="table-head">
<h2>Booking History</h2>
<p>All booking records including pending, confirmed, completed and cancelled bookings</p>
</div>

<div class="booking-list">

<?php
$query = mysqli_query($conn,"
SELECT 
b.booking_id,
u.name AS user_name,
p.pg_name,
p.location,
b.check_in_date,
b.booking_status,
pay.payment_status,
pay.payment_date
FROM bookings b
JOIN users u ON b.user_id = u.user_id
JOIN pg_listings p ON b.pg_id = p.pg_id
LEFT JOIN payments pay ON b.booking_id = pay.booking_id
WHERE b.owner_id='$owner_id'
ORDER BY b.booking_id DESC
");

while($row = mysqli_fetch_assoc($query)){
?>

<div class="booking-item">

<div>
<div class="label">Customer</div>
<div class="value"><?php echo $row['user_name']; ?></div>
<div class="sub">Guest Booking</div>
</div>

<div>
<div class="label">Property</div>
<div class="value">
<?php echo $row['pg_name']; ?>
</div>

<div class="sub">
<?php echo $row['location']; ?>
</div>
</div>

<div>
<div class="label">Check-in</div>
<div class="value">
<?php echo date("d M Y", strtotime($row['check_in_date'])); ?>
</div>
</div>

<div>
<div class="label">Payment Date</div>

<div class="value">

<?php
if(!empty($row['payment_date'])){
?>

<?php echo date("d M Y", strtotime($row['payment_date'])); ?>

<div class="sub">
<?php echo date("h:i A", strtotime($row['payment_date'])); ?>
</div>

<?php
}else{
    echo "Not Paid Yet";
}
?>

</div>
</div>

<div>
<div class="label">Booking</div>

<?php
$status = $row['booking_status'];

if($status=="Pending"){
echo "<span class='badge orange'>Pending</span>";
}elseif($status=="Confirmed"){
echo "<span class='badge green'>Confirmed</span>";
}elseif($status=="Completed"){
echo "<span class='badge blue'>Completed</span>";
}else{
echo "<span class='badge red'>Cancelled</span>";
}
?>

</div>

<div>
<div class="label">Payment</div>

<?php
$pay = $row['payment_status'] ?? 'Pending';

if($pay=="Completed"){
echo "<span class='badge green'>Paid</span>";
}elseif($pay=="Failed"){
echo "<span class='badge red'>Failed</span>";
}else{
echo "<span class='badge orange'>Pending</span>";
}
?>

</div>

<div>

<div class="label">Action</div>

<?php if($row['booking_status']=="Pending"){ ?>

<a class="action-btn reject"
href="update_booking.php?id=<?php echo $row['booking_id']; ?>&status=Cancelled">
Reject
</a>

<?php } elseif($row['booking_status']=="Confirmed"){ ?>

<span class="badge green">Confirmed</span>

<?php } elseif($row['booking_status']=="Completed"){ ?>

<span class="badge blue">Completed</span>

<?php } else { ?>

<span class="badge red">Cancelled</span>

<?php } ?>

</div>

</div>

<?php } ?>

</div>

</div>

</div>

<script>

/* COUNTER ANIMATION */

const counters = document.querySelectorAll('.counter');

counters.forEach(counter => {

const updateCounter = () => {

const target = +counter.getAttribute('data-target');

const current = +counter.innerText.replace(/,/g,'');

const increment = target / 100;

if(current < target){

counter.innerText = Math.ceil(current + increment).toLocaleString();

setTimeout(updateCounter,30);

}else{

counter.innerText = target.toLocaleString();

}

};

updateCounter();

});

/* CHART */

const ctx = document.getElementById('revenueChart');

new Chart(ctx, {

type:'line',

data:{

labels: <?php echo json_encode($dates); ?>,

datasets:[{

label:'Revenue',

data: <?php echo json_encode($revenues); ?>,

fill:true,
tension:0.4,
borderWidth:4,
pointRadius:5,
pointHoverRadius:8,
pointBackgroundColor:'#6366f1',
borderColor:'#6366f1',
backgroundColor:'rgba(99,102,241,0.12)'

}]

},

options:{

responsive:true,

maintainAspectRatio:false,

plugins:{

legend:{
display:false
},

tooltip:{
backgroundColor:'#111827',
padding:14,
displayColors:false,
callbacks:{
label:function(context){
return " Revenue: ₹" + context.parsed.y;
}
}
}

},

scales:{

x:{
grid:{
display:false
}
},

y:{
beginAtZero:true,
grid:{
color:'#eef2f7'
},
ticks:{
callback:function(value){
return '₹' + value;
}
}
}

},

animation:{
duration:2000,
easing:'easeOutQuart'
}

}

});

</script>

</body>
</html>