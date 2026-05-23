<?php
session_start();
include("includes/db.php");

/* =========================
LOGIN CHECK
========================= */

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* =========================
GET USER
========================= */

$user_query = mysqli_query(
$conn,
"SELECT name,email
FROM users
WHERE user_id='$user_id'"
);

$user = mysqli_fetch_assoc($user_query);

$name  = $user['name'];
$email = $user['email'];

/* =========================
GET PG ID
========================= */

$pg_id = intval($_GET['pg_id'] ?? 0);

/* =========================
SEND MESSAGE
========================= */

if(isset($_POST['send'])){

    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    $pg_id   = intval($_POST['pg_id']);

    if(empty($subject) || empty($message)){

        $error = "Please fill all required fields.";

    }else{

        $owner_query = mysqli_query(
        $conn,
        "SELECT owner_id
        FROM pg_listings
        WHERE pg_id='$pg_id'"
        );

        if(mysqli_num_rows($owner_query) > 0){

            $owner = mysqli_fetch_assoc($owner_query);

            $owner_id = $owner['owner_id'];

            $subject = mysqli_real_escape_string($conn,$subject);
            $message = mysqli_real_escape_string($conn,$message);

            $insert = mysqli_query(
            $conn,
            "INSERT INTO contact_messages
            (
            name,
            email,
            subject,
            message,
            user_id,
            owner_id,
            pg_id
            )
            VALUES
            (
            '$name',
            '$email',
            '$subject',
            '$message',
            '$user_id',
            '$owner_id',
            '$pg_id'
            )"
            );

            if($insert){
                $success = "Message sent successfully.";
            }else{
                $error = "Failed to send message.";
            }

        }else{
            $error = "Invalid PG selected.";
        }

    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Contact Owner | StayEase</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/contact.css">

</head>

<body>

<?php include("includes/navbar.php"); ?>

<section class="contact-hero">

<div class="container hero-grid">

<div class="hero-left">

<div class="hero-badge">
Premium Communication System
</div>

<h1>
Talk directly with <span>PG Owners</span>
</h1>

<p>
Connect instantly with verified PG owners to ask about room availability, pricing, facilities, food, security and booking details.
</p>

<div class="hero-stats">

<div class="stat-card">
<h3>500+</h3>
<p>Verified Properties</p>
</div>

<div class="stat-card">
<h3>24/7</h3>
<p>Fast Responses</p>
</div>

<div class="stat-card">
<h3>100%</h3>
<p>Secure Messaging</p>
</div>

</div>

</div>

<!-- CONTACT CARD -->

<div class="contact-card">

<h2>Send Message</h2>

<p class="card-sub">
Your message will be delivered securely to the PG owner.
</p>

<?php if(isset($success)){ ?>
<div class="alert success">
<?php echo $success; ?>
</div>
<?php } ?>

<?php if(isset($error)){ ?>
<div class="alert error">
<?php echo $error; ?>
</div>
<?php } ?>

<form method="POST">

<?php
if($pg_id){

$pg_query = mysqli_query(
$conn,
"SELECT pg_name,location
FROM pg_listings
WHERE pg_id='$pg_id'"
);

$pg = mysqli_fetch_assoc($pg_query);
?>

<div class="form-group">

<label>Selected PG</label>

<div class="selected-pg">

<h4>
<?php echo htmlspecialchars($pg['pg_name']); ?>
</h4>

<p>
<?php echo htmlspecialchars($pg['location']); ?>
</p>

</div>

<input type="hidden"
name="pg_id"
value="<?php echo $pg_id; ?>">

</div>

<?php } else { ?>

<div class="form-group">

<label>Select PG</label>

<select name="pg_id" required>

<option value="">Choose PG</option>

<?php

$pgs = mysqli_query(
$conn,
"SELECT pg_id,pg_name,location
FROM pg_listings
ORDER BY pg_name ASC"
);

while($row=mysqli_fetch_assoc($pgs)){
?>

<option value="<?php echo $row['pg_id']; ?>">

<?php echo $row['pg_name']; ?>
-
<?php echo $row['location']; ?>

</option>

<?php } ?>

</select>

</div>

<?php } ?>

<div class="form-group">

<label>Your Name</label>

<input type="text"
value="<?php echo htmlspecialchars($name); ?>"
readonly>

</div>

<div class="form-group">

<label>Email Address</label>

<input type="email"
value="<?php echo htmlspecialchars($email); ?>"
readonly>

</div>

<div class="form-group">

<label>Subject</label>

<input
type="text"
name="subject"
placeholder="Ask about availability, pricing or facilities"
required
>

</div>

<div class="form-group">

<label>Message</label>

<textarea
name="message"
placeholder="Write your message here..."
required
></textarea>

</div>

<button type="submit" name="send" class="send-btn">
Send Message
</button>

</form>

</div>

</div>

</section>

<?php include("includes/footer.php"); ?>

<script src="assets/js/app.js"></script>

</body>
</html>