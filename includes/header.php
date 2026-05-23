<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>

<title>StayEase</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<nav>

<a href="index.php">Home</a>

<a href="pg_list.php">Browse PG</a>

<a href="contact.php">Contact</a>

<?php
if(isset($_SESSION['user_id'])){
echo '<a href="my_bookings.php">My Bookings</a>';
echo '<a href="logout.php">Logout</a>';
}else{
echo '<a href="login.php">Login</a>';
}
?>

</nav>