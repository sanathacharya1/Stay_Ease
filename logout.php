<?php
session_start();



if(isset($_SESSION['admin_id'])){
    session_unset();
session_destroy();
    header("Location: admin/login.php");
exit();
}
elseif(isset($_SESSION['owner_id'])){
      session_unset();
session_destroy();
    header("Location: owner/login.php");
exit();
}
elseif(isset($_SESSION['user_id'])){
     session_unset();
session_destroy();
    header("Location: login.php");
exit();
}
else{

/* REDIRECT */
header("Location: index.php");
exit();
}
?>