<?php
include("../includes/db.php");

$id = $_GET['id'];
$status = $_GET['status'];

/* UPDATE STATUS */
mysqli_query($conn,"UPDATE bookings SET booking_status='$status' WHERE booking_id='$id'");

/* REDUCE ROOM IF APPROVED */
if($status == "Approved"){

$get = mysqli_query($conn,"SELECT pg_id FROM bookings WHERE booking_id='$id'");
$data = mysqli_fetch_assoc($get);

$pg_id = $data['pg_id'];

mysqli_query($conn,"
UPDATE pg_listings 
SET available_rooms = available_rooms - 1 
WHERE pg_id='$pg_id' AND available_rooms > 0
");

}

header("Location: dashboard.php");
?>