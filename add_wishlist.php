<?php
session_start();
include("includes/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$pg_id = $_GET['pg_id'];

/* Prevent duplicate */
$check = "SELECT * FROM wishlist WHERE user_id='$user_id' AND pg_id='$pg_id'";
$result = mysqli_query($conn,$check);

if(mysqli_num_rows($result)==0){
    $insert = "INSERT INTO wishlist(user_id,pg_id) VALUES('$user_id','$pg_id')";
    mysqli_query($conn,$insert);
}

header("Location: index.php");
?>