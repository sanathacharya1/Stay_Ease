<?php
include("owner_auth.php");

if(isset($_GET['id'])){

$id = $_GET['id'];

/* GET IMAGE NAME */
$data = mysqli_query($conn,"SELECT * FROM pg_images WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

/* DELETE FILE FROM FOLDER */
unlink("../uploads/".$row['image']);

/* DELETE FROM DB */
mysqli_query($conn,"DELETE FROM pg_images WHERE id='$id'");

header("Location: ".$_SERVER['HTTP_REFERER']);
}
?>