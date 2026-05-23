<?php
session_start();
include("includes/db.php");

/* =========================
   LOGIN CHECK
========================= */
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* =========================
   GET PG ID + DATE
========================= */
if(!isset($_GET['pg_id']) || empty($_GET['pg_id'])){
    $error_title = "Invalid Request";
    $error_msg   = "PG details not found.";
}

$pg_id = intval($_GET['pg_id'] ?? 0);
$check_in_date = $_GET['check_in_date'] ?? date("Y-m-d");

/* =========================
   FETCH PG DETAILS
========================= */
if(!isset($error_title)){

$query = "SELECT * FROM pg_listings WHERE pg_id='$pg_id' AND status='active'";
$result = mysqli_query($conn,$query);
$pg = mysqli_fetch_assoc($result);

if(!$pg){
    $error_title = "PG Not Found";
    $error_msg   = "This PG may be removed or inactive.";
}

}

/* =========================
   OWNER VALIDATION
========================= */
if(!isset($error_title)){

$owner_id = $pg['owner_id'];

$owner_check = mysqli_query($conn,"
SELECT owner_id FROM pg_owner WHERE owner_id='$owner_id'
");

if(mysqli_num_rows($owner_check) == 0){
    $error_title = "Invalid Owner";
    $error_msg   = "Please contact admin.";
}

}

/* =========================
   CHECK ROOMS
========================= */
if(!isset($error_title)){

if($pg['available_rooms'] <= 0){
    $error_title = "No Rooms Available";
    $error_msg   = "This PG is fully booked right now. Please check other PGs.";
}

}

/* =========================
   CREATE BOOKING
========================= */
if(!isset($error_title)){

if(!isset($_SESSION['booking_created_'.$pg_id])){

    $dup = mysqli_query($conn,"
        SELECT booking_id FROM bookings
        WHERE user_id='$user_id'
        AND pg_id='$pg_id'
        AND booking_status='Pending'
        LIMIT 1
    ");

    if(mysqli_num_rows($dup) > 0){

        $old = mysqli_fetch_assoc($dup);
        $booking_id = $old['booking_id'];

    }else{

        mysqli_query($conn,"
            INSERT INTO bookings
            (user_id, pg_id, owner_id, check_in_date, booking_status)
            VALUES
            ('$user_id','$pg_id','$owner_id','$check_in_date','Pending')
        ");

        $booking_id = mysqli_insert_id($conn);

        mysqli_query($conn,"
            INSERT INTO payments
            (booking_id, amount, payment_method, payment_status)
            VALUES
            ('$booking_id','".$pg['price']."','QR','Pending')
        ");
    }

    $_SESSION['booking_id_'.$pg_id] = $booking_id;
    $_SESSION['booking_created_'.$pg_id] = true;

}else{
    $booking_id = $_SESSION['booking_id_'.$pg_id];
}

}

/* =========================
   CONFIRM PAYMENT
========================= */
if(!isset($error_title) && isset($_POST['confirm_payment'])){

$total = $pg['price'];

$commission   = $total * 0.20;
$owner_profit = $total * 0.80;

mysqli_query($conn,"
UPDATE payments
SET payment_status='Completed',
    amount='$total',
    admin_commission='$commission',
    owner_profit='$owner_profit',
    payment_date=NOW()
WHERE booking_id='$booking_id'
");

mysqli_query($conn,"
UPDATE bookings
SET booking_status='Confirmed'
WHERE booking_id='$booking_id'
");

mysqli_query($conn,"
UPDATE pg_listings
SET available_rooms = available_rooms - 1
WHERE pg_id='$pg_id'
AND available_rooms > 0
");

unset($_SESSION['booking_id_'.$pg_id]);
unset($_SESSION['booking_created_'.$pg_id]);

header("Location: my_bookings.php");
exit();

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Payment | StayEase</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Inter,Segoe UI,sans-serif;
}

body{
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
padding:24px;
background:
radial-gradient(circle at top left,#eef2ff,#ffffff 40%,#f8fafc 100%);
color:#111827;
}

.wrapper{
width:100%;
max-width:470px;
}

.card{
background:rgba(255,255,255,.88);
border:1px solid rgba(255,255,255,.95);
backdrop-filter:blur(18px);
border-radius:30px;
padding:30px;
box-shadow:0 25px 60px rgba(15,23,42,.10);
animation:fadeUp .5s ease;
}

@keyframes fadeUp{
from{opacity:0;transform:translateY(20px);}
to{opacity:1;transform:translateY(0);}
}

.brand{
text-align:center;
font-size:30px;
font-weight:800;
margin-bottom:12px;
}

.brand span{
color:#4f46e5;
}

.tag{
text-align:center;
font-size:13px;
font-weight:700;
color:#6366f1;
background:#eef2ff;
padding:8px 14px;
border-radius:999px;
width:max-content;
margin:0 auto 22px;
}

/* ERROR PAGE */
.error-icon{
font-size:58px;
text-align:center;
margin-bottom:12px;
}

.error-title{
font-size:28px;
font-weight:800;
text-align:center;
margin-bottom:10px;
}

.error-msg{
text-align:center;
color:#6b7280;
line-height:1.7;
margin-bottom:22px;
}

.btn-row{
display:flex;
gap:12px;
flex-wrap:wrap;
}

.link-btn{
flex:1;
text-align:center;
text-decoration:none;
padding:14px;
border-radius:16px;
font-weight:800;
transition:.25s;
}

.primary{
background:linear-gradient(135deg,#4f46e5,#7c3aed);
color:white;
}

.secondary{
background:#f3f4f6;
color:#111827;
}

.link-btn:hover{
transform:translateY(-2px);
}

/* PAYMENT UI */
.pg-name{
font-size:26px;
font-weight:800;
text-align:center;
margin-bottom:10px;
}

.checkin{
text-align:center;
color:#6b7280;
margin-bottom:18px;
}

.price-box{
background:linear-gradient(135deg,#4f46e5,#7c3aed);
color:white;
padding:18px;
border-radius:22px;
text-align:center;
margin-bottom:22px;
}

.price-label{
font-size:13px;
opacity:.9;
margin-bottom:6px;
}

.price{
font-size:34px;
font-weight:800;
}

.qr-box{
background:#f8fafc;
border:1px solid #e5e7eb;
padding:18px;
border-radius:24px;
text-align:center;
margin-bottom:22px;
}

.qr-box p{
font-size:14px;
font-weight:700;
margin-bottom:14px;
}

.qr{
width:220px;
height:220px;
object-fit:cover;
background:white;
padding:10px;
border-radius:18px;
border:1px solid #e5e7eb;
}

button{
width:100%;
border:none;
padding:15px;
border-radius:16px;
font-size:15px;
font-weight:800;
cursor:pointer;
background:linear-gradient(135deg,#4f46e5,#7c3aed);
color:white;
transition:.25s;
margin-top:10px;
}

button:hover{
transform:translateY(-2px);
}

.footer{
margin-top:16px;
text-align:center;
font-size:13px;
color:#6b7280;
}

.back{
display:inline-block;
margin-top:10px;
text-decoration:none;
font-weight:700;
color:#4f46e5;
}

@media(max-width:520px){

.card{
padding:22px;
border-radius:24px;
}

.btn-row{
flex-direction:column;
}

.qr{
width:190px;
height:190px;
}

}

</style>
</head>
<body>

<div class="wrapper">
<div class="card">

<div class="brand">Stay<span>Ease</span></div>

<?php if(isset($error_title)){ ?>

<div class="tag">Booking Notice</div>

<div class="error-icon">⚠️</div>

<div class="error-title">
<?php echo $error_title; ?>
</div>

<div class="error-msg">
<?php echo $error_msg; ?>
</div>

<div class="btn-row">
<a href="search.php" class="link-btn primary">Browse PGs</a>
<a href="javascript:history.back()" class="link-btn secondary">Go Back</a>
</div>

<?php } else { ?>

<div class="tag">Secure Payment Portal</div>

<div class="pg-name">
<?php echo $pg['pg_name']; ?>
</div>

<div class="checkin">
Check-in:
<strong><?php echo date("d M Y", strtotime($check_in_date)); ?></strong>
</div>

<div class="price-box">
<div class="price-label">Amount Payable</div>
<div class="price">₹<?php echo $pg['price']; ?></div>
</div>

<?php

$user_query = mysqli_query($conn,"
SELECT upi_id_1, upi_id_2
FROM users
WHERE user_id='$user_id'
");

$user_upi = mysqli_fetch_assoc($user_query);

?>

<form action="verify_payment.php" method="POST">

<input
type="hidden"
name="booking_id"
value="<?php echo $booking_id; ?>"
>

<input
type="hidden"
name="pg_id"
value="<?php echo $pg_id; ?>"
>

<div class="qr-box">

<p style="
margin-bottom:18px;
">
Select UPI ID for payment
</p>

<?php

$has_upi = false;

if(!empty($user_upi['upi_id_1'])){

$has_upi = true;

?>

<label style="
display:flex;
align-items:center;
gap:12px;
padding:16px;
background:white;
border-radius:16px;
margin-bottom:12px;
border:1px solid #e5e7eb;
cursor:pointer;
font-weight:700;
">

<input
type="radio"
name="upi_id"
value="<?php echo $user_upi['upi_id_1']; ?>"
required
>

<?php echo htmlspecialchars($user_upi['upi_id_1']); ?>

</label>

<?php } ?>

<?php

if(!empty($user_upi['upi_id_2'])){

$has_upi = true;

?>

<label style="
display:flex;
align-items:center;
gap:12px;
padding:16px;
background:white;
border-radius:16px;
margin-bottom:12px;
border:1px solid #e5e7eb;
cursor:pointer;
font-weight:700;
">

<input
type="radio"
name="upi_id"
value="<?php echo $user_upi['upi_id_2']; ?>"
required
>

<?php echo htmlspecialchars($user_upi['upi_id_2']); ?>

</label>

<?php } ?>

<?php if(!$has_upi){ ?>

<div style="
padding:18px;
background:#fee2e2;
border-radius:18px;
color:#991b1b;
font-weight:700;
line-height:1.8;
">
No UPI ID added.
<br>
Please add a UPI ID in Edit Profile.
</div>

<?php } ?>

</div>

<?php if($has_upi){ ?>

<button type="submit">
Continue Payment →
</button>

<?php } ?>

</form>

<div class="footer">
Booking confirms instantly after payment.
<br>
<a href="pg_details.php?pg_id=<?php echo $pg_id; ?>" class="back">
← Back to PG Details
</a>
</div>

<?php } ?>

</div>
</div>

</body>
</html>