<?php
session_start();
include("owner_auth.php");

$owner_id = $_SESSION['owner_id'];

$query = "SELECT b.*, u.name 
FROM bookings b
JOIN users u ON b.user_id = u.user_id
JOIN pg_listings p ON b.pg_id = p.pg_id
WHERE p.owner_id='$owner_id'";

$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result)){
echo $row['name']." booked PG ID ".$row['pg_id']."<br>";
}