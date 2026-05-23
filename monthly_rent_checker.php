<?php

include("includes/db.php");

$query = mysqli_query($conn,"
SELECT
m.*,
b.owner_id,
b.user_id,
b.booking_id,
b.pg_id
FROM monthly_rent_payments m
JOIN bookings b
ON m.booking_id=b.booking_id
WHERE m.payment_status='Pending'
");

while($row=mysqli_fetch_assoc($query)){

$today = date('Y-m-d');

/* SEND NOTIFICATION */

if($today >= $row['due_date']){

$title = "Monthly Rent Pending";

$message =
"Rent payment pending for Booking ID #".$row['booking_id'];

mysqli_query($conn,"
INSERT INTO notifications
(
sender_type,
receiver_owner_id,
title,
message
)
VALUES
(
'System',
'".$row['owner_id']."',
'$title',
'$message'
)
");

}

/* AUTO CANCEL */

if($today > $row['due_date']){

mysqli_query($conn,"
UPDATE monthly_rent_payments
SET payment_status='Cancelled'
WHERE rent_id='".$row['rent_id']."'
");

mysqli_query($conn,"
UPDATE bookings
SET
booking_status='Cancelled',
booking_cancel_reason='Monthly rent not paid'
WHERE booking_id='".$row['booking_id']."'
");

/* RESTORE ROOM */

mysqli_query($conn,"
UPDATE pg_listings
SET available_rooms = available_rooms + 1
WHERE pg_id='".$row['pg_id']."'
");

}

}
?>