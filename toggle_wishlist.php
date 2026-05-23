<?php
session_start();
include("includes/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$pg_id = $_GET['pg_id'];

/* CHECK EXIST */
$check = "SELECT * FROM wishlist 
WHERE user_id='$user_id' AND pg_id='$pg_id'";

$result = mysqli_query($conn,$check);

if(mysqli_num_rows($result) > 0){
    /* REMOVE FROM WISHLIST */
    mysqli_query($conn,
    "DELETE FROM wishlist WHERE user_id='$user_id' AND pg_id='$pg_id'");
}else{
    /* ADD TO WISHLIST */
    mysqli_query($conn,
    "INSERT INTO wishlist(user_id,pg_id) VALUES('$user_id','$pg_id')");
}

/* REDIRECT BACK */
header("Location: " . $_SERVER['HTTP_REFERER']);
?>