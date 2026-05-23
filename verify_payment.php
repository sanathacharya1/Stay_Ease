<?php
session_start();
include("includes/db.php");

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

$user_id = $_SESSION['user_id'];

if(!isset($_POST['booking_id'])){
header("Location:index.php");
exit();
}

$booking_id = intval($_POST['booking_id']);
$pg_id = intval($_POST['pg_id']);
$upi_id = mysqli_real_escape_string($conn,$_POST['upi_id']);

$error = "";

/* FETCH USER */
$user_query = mysqli_query($conn,"
SELECT * FROM users
WHERE user_id='$user_id'
");

$user = mysqli_fetch_assoc($user_query);

/* FETCH BOOKING */
$booking_query = mysqli_query($conn,"
SELECT b.*,p.price
FROM bookings b
JOIN pg_listings p
ON b.pg_id=p.pg_id
WHERE b.booking_id='$booking_id'
");

$booking = mysqli_fetch_assoc($booking_query);

if(!$booking){
die("Invalid booking");
}

/* VERIFY PASSWORD */
if(isset($_POST['pay_now'])){

$password = $_POST['password'];

if(password_verify($password,$user['password'])){

$total = $booking['price'];

$commission = $total * 0.20;
$owner_profit = $total * 0.80;

mysqli_query($conn,"
UPDATE payments
SET
payment_status='Completed',
amount='$total',
payment_method='UPI',
payment_date=NOW(),
admin_commission='$commission',
owner_profit='$owner_profit'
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

$_SESSION['payment_success'] =
"Your PG booking payment has been completed successfully.";

header("Location: payment_success.php");
exit();
}else{
$error = "Incorrect password.";
}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Verify Payment</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

body{
margin:0;
font-family:Inter,sans-serif;
background:#f8fafc;
display:flex;
justify-content:center;
align-items:center;
min-height:100vh;
padding:20px;
}

.box{
width:100%;
max-width:420px;
background:white;
padding:35px;
border-radius:30px;
box-shadow:0 20px 50px rgba(0,0,0,.08);
}

.title{
font-size:30px;
font-weight:900;
margin-bottom:10px;
}

.sub{
color:#64748b;
line-height:1.8;
margin-bottom:25px;
}

.upi{
padding:16px;
border-radius:16px;
background:#eef2ff;
color:#4338ca;
font-weight:800;
margin-bottom:20px;
}

input{
width:100%;
padding:16px;
border-radius:16px;
border:1px solid #dbe2ea;
outline:none;
font-size:15px;
margin-bottom:18px;
}

button{
width:100%;
padding:16px;
border:none;
border-radius:16px;
background:linear-gradient(135deg,#4f46e5,#7c3aed);
color:white;
font-weight:800;
font-size:15px;
cursor:pointer;
}

.error{
padding:14px;
border-radius:14px;
background:#fee2e2;
color:#991b1b;
font-weight:700;
margin-bottom:18px;
}

</style>

</head>

<body>

<div class="box">

<div class="title">
Verify Payment
</div>

<div class="sub">
Enter your account password to securely complete payment.
</div>

<div class="upi">
UPI ID: <?php echo $upi_id; ?>
</div>

<?php if($error){ ?>
<div class="error">
<?php echo $error; ?>
</div>
<?php } ?>

<form method="POST">

<input type="hidden" name="booking_id" value="<?php echo $booking_id; ?>">
<input type="hidden" name="pg_id" value="<?php echo $pg_id; ?>">
<input type="hidden" name="upi_id" value="<?php echo $upi_id; ?>">

<input
type="password"
name="password"
placeholder="Enter account password"
required
>

<button type="submit" name="pay_now">
Pay ₹<?php echo $booking['price']; ?>
</button>

</form>

</div>

</body>
</html>