<?php
session_start();
include("../includes/db.php");

if(isset($_GET['id'])){

$id = $_GET['id'];

mysqli_query($conn,
"UPDATE pg_listings SET status='active' WHERE pg_id='$id'");

header("Location: manage_pg.php");
exit();
}
?>