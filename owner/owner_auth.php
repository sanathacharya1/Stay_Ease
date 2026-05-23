<?php
if(session_status()===PHP_SESSION_NONE){
    session_start();
}
include("../includes/db.php");

if(!isset($_SESSION['owner_id'])){
    header("Location: login.php");
    exit();
}

$owner_id = $_SESSION['owner_id'];

$query = mysqli_query($conn,"
SELECT status FROM pg_owner 
WHERE owner_id='$owner_id'
");

$data = mysqli_fetch_assoc($query);

if(!$data || $data['status'] == 'blocked'){

    session_unset();
    session_destroy();

    header("Location: login.php?blocked=1");
    exit();
}
?>