<?php
session_start();
include("auth.php");
include("../includes/db.php");

if(!isset($_SESSION['admin'])){
header("Location: admin_login.php");
exit();
}

$query="
SELECT 
bookings.booking_id,
users.name,
pg_listings.pg_name,
pg_listings.location,
pg_listings.price,
bookings.check_in_date,
bookings.booking_status,
bookings.created_at AS booking_date,
payments.payment_status
FROM bookings
JOIN users ON bookings.user_id = users.user_id
JOIN pg_listings ON bookings.pg_id = pg_listings.pg_id
LEFT JOIN payments ON bookings.booking_id=payments.booking_id
ORDER BY bookings.created_at DESC
";

$result=mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>

<head>

<title>All Bookings</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
margin:0;
}

.navbar{
background:#2c3e50;
color:white;
padding:15px;
text-align:center;
font-size:20px;
}

.menu{
background:#34495e;
padding:10px;
text-align:center;
}

.menu a{
color:white;
margin:15px;
text-decoration:none;
font-size:16px;
}

.container{
width:90%;
margin:40px auto;
background:white;
padding:20px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:12px;
border-bottom:1px solid #ddd;
text-align:center;
}

th{
background:#2c3e50;
color:white;
}

</style>

</head>

<body>

<div class="navbar">
StayEase Admin Panel
</div>

<div class="menu">

<a href="dashboard.php">Dashboard</a>
<a href="add_pg.php">Add PG</a>
<a href="manage_pg.php">Manage PG</a>
<a href="view_bookings.php">View Bookings</a>
<a href="../index.php">View Website</a>
<a href="../logout.php">Logout</a>

</div>

<div class="container">

<h2>All PG Bookings</h2>

<table>

<tr>
<th>Booking ID</th>
<th>User Name</th>
<th>PG Name</th>
<th>Location</th>
<th>Price</th>
<th>Payment Status</th>
<th>Booking Status</th>
<th>Check in Date</th>
<th>Booking Date</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result)){
?>

<tr>



<td><?php echo $row['booking_id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['pg_name']; ?></td>

<td><?php echo $row['location']; ?></td>

<td>₹<?php echo $row['price']; ?></td>

<td><?php echo $row['payment_status']? $row['payment_status']:"Pending"; ?></td>

<td><?php echo $row['booking_status']; ?></td>


<td><?php echo !empty($row['check_in_date'])? $row['check_in_date']:"Not selected"; ?></td>

<td><?php echo $row['booking_date'];?> </td>

</tr>

<?php
}
?>

</table>

</div>

</body>
</html>