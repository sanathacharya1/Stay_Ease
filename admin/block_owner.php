<?php
session_start();

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

include("../includes/db.php");

/* ADMIN CHECK */
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* CHECK ID */
if(isset($_GET['id'])){

$id = intval($_GET['id']);

/* BLOCK OWNER */
mysqli_query($conn,
"UPDATE pg_owner 
SET status='blocked' 
WHERE owner_id='$id'");

/* BLOCK ALL PGs OF OWNER */
mysqli_query($conn,
"UPDATE pg_listings 
SET status='blocked' 
WHERE owner_id='$id'");

/* REDIRECT */
header("Location: manage_owners.php");
exit();

}else{

header("Location: manage_owners.php");
exit();

}
?>