<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<div class="navbar">
    

<div class="container nav-inner">
    

<a href="index.php" class="logo">

<img src="images/logo.jpeg">

<h2>StayEase</h2>

</a>

<div class="mobile-toggle">☰</div>

<div class="nav-links">

<a href="index.php">Home</a>
<a href="search.php">Browse PG</a>
<a href="about.php">About</a>
<a href="contact.php">Contact</a>

<?php if(isset($_SESSION['user_id'])){ ?>

<a href="wishlist.php">Wishlist</a>
<a href="profile.php" class="nav-btn">My Account</a>

<?php } else { ?>

<a href="login.php" class="nav-btn">Login</a>

<?php } ?>

</div>

</div>

</div>