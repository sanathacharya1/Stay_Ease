<?php

session_start();
include("includes/db.php");

if(!isset($_SESSION['user_id'])){
header("Location: login.php");
exit();
}

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn,"
SELECT
m.*,
p.pg_name
FROM monthly_rent_payments m
JOIN bookings b ON m.booking_id=b.booking_id
JOIN pg_listings p ON b.pg_id=p.pg_id
WHERE b.user_id='$user_id'
AND m.payment_status='Pending'
ORDER BY m.month_number ASC
");

?>

<!DOCTYPE html>
<html>
<head>
<title>Monthly Payments</title>
</head>
<body>

<h2>Pending Monthly Payments</h2>

<?php while($row=mysqli_fetch_assoc($query)){ ?>

<div style="
padding:20px;
margin-bottom:20px;
border:1px solid #ddd;
border-radius:12px;
">

<h3><?php echo $row['pg_name']; ?></h3>

<p>
Month:
<?php echo $row['month_number']; ?>
</p>

<p>
Amount:
₹<?php echo $row['amount']; ?>
</p>

<p>
Due Date:
<?php echo $row['due_date']; ?>
</p>

<form action="pay_monthly_rent.php" method="POST">

<input
type="hidden"
name="rent_id"
value="<?php echo $row['rent_id']; ?>"
>

<button type="submit">
Pay Now
</button>

</form>

</div>

<?php } ?>

</body>
</html>