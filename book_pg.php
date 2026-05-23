<?php
session_start();
include("includes/auth.php");
include("includes/db.php");

$user=$_SESSION['user_id'];
$pg=$_GET['pg_id'];

$query="INSERT INTO bookings(user_id,pg_id,check_in_date)
VALUES('$user','$pg',CURDATE())";

mysqli_query($conn,$query);

echo "Booking Successful";
?>