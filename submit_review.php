<?php
session_start();
include("includes/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user_id'];

$pg = intval($_POST['pg_id'] ?? 0);
$rating = intval($_POST['rating'] ?? 0);
$comment = mysqli_real_escape_string($conn, trim($_POST['comment'] ?? ''));

/* VALIDATION */
if($pg <= 0 || $rating < 1 || $rating > 5 || empty($comment)){
    header("Location: pg_details.php?pg_id=".$pg);
    exit();
}

/* ONLY PAID USERS CAN REVIEW */
$check_booking = mysqli_query($conn,"
SELECT booking_id FROM bookings
WHERE user_id='$user'
AND pg_id='$pg'
AND booking_status='Confirmed'
");

if(mysqli_num_rows($check_booking) == 0){
    header("Location: pg_details.php?pg_id=".$pg);
    exit();
}

/* PREVENT MULTIPLE REVIEWS */
$check_review = mysqli_query($conn,"
SELECT review_id FROM reviews
WHERE user_id='$user'
AND pg_id='$pg'
");

if(mysqli_num_rows($check_review) > 0){
    header("Location: pg_details.php?pg_id=".$pg);
    exit();
}

/* INSERT REVIEW */
mysqli_query($conn,"
INSERT INTO reviews(user_id,pg_id,rating,comment)
VALUES('$user','$pg','$rating','$comment')
");

header("Location: pg_details.php?pg_id=".$pg);
exit();
?>