<?php
session_start();
include("includes/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_FILES['profile_image'])){

    $file = $_FILES['profile_image'];

    $allowed = ['jpg','jpeg','png','webp'];

    $ext = strtolower(pathinfo($file['name'],PATHINFO_EXTENSION));

    if(in_array($ext,$allowed)){

        $new_name = time().'_'.rand(1000,9999).'.'.$ext;

        $path = "uploads/profile/".$new_name;

        move_uploaded_file($file['tmp_name'],$path);

        mysqli_query($conn,"
        UPDATE users
        SET profile_image='$new_name'
        WHERE user_id='$user_id'
        ");

        mysqli_query($conn,"
        INSERT INTO user_activity(user_id,activity)
        VALUES('$user_id','Updated profile picture')
        ");

        header("Location: edit_profile.php");
        exit();

    }else{

        echo "Invalid image type.";

    }

}
?>