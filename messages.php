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
GET USER MESSAGES
========================= */

$query = "
SELECT 
c.*,
p.pg_name,
p.location
FROM contact_messages c
LEFT JOIN pg_listings p
ON c.pg_id = p.pg_id
WHERE c.user_id='$user_id'
ORDER BY c.created_at DESC
";

$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Messages | StayEase</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<link rel="stylesheet" href="assets/css/global.css">
<link rel="stylesheet" href="assets/css/messages.css">

</head>

<body>

<?php include("includes/navbar.php"); ?>

<section class="messages-hero">

<div class="container">

<div class="hero-content">

<div>

<div class="hero-badge">
Secure Conversation Center
</div>

<h1>Your Messages</h1>

<p>
Manage all conversations with PG owners in one beautiful and secure place.
</p>

</div>

<a href="search.php" class="browse-btn">
Browse PGs
</a>

</div>

</div>

</section>

<section class="messages-section">

<div class="container">

<?php if(mysqli_num_rows($result) > 0){ ?>

<div class="messages-grid">

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<?php
$hasReply = !empty($row['reply']);

$initial = strtoupper(substr($row['pg_name'] ?? 'P',0,1));
?>

<div class="message-card">

<div class="card-top">

<div class="owner-wrap">

<div class="avatar">
<?php echo $initial; ?>
</div>

<div>

<h3>
<?php echo htmlspecialchars($row['pg_name'] ?? 'PG Owner'); ?>
</h3>

<p>
<?php echo htmlspecialchars($row['location'] ?? ''); ?>
</p>

</div>

</div>

<?php if($hasReply){ ?>

<div class="status replied">
Replied
</div>

<?php } elseif($row['is_seen']==1){ ?>

<div class="status seen">
Seen
</div>

<?php } else { ?>

<div class="status waiting">
Unread
</div>

<?php } ?>

</div>

<div class="message-topic">

<?php echo htmlspecialchars($row['subject']); ?>

</div>

<div class="chat-area">

<div class="chat user-chat">

<div class="chat-label">
You
</div>

<div class="chat-text">
<?php echo nl2br(htmlspecialchars($row['message'])); ?>
</div>

</div>

<?php if($hasReply){ ?>

<div class="chat owner-chat">

<div class="chat-label">
Owner
</div>

<div class="chat-text">
<?php echo nl2br(htmlspecialchars($row['reply'])); ?>
</div>

</div>

<?php } ?>

</div>

<div class="message-footer">

<div class="time">

Sent:
<?php echo date("d M Y • h:i A",strtotime($row['created_at'])); ?>

<?php if(!empty($row['replied_at'])){ ?>

<br>

Reply:
<?php echo date("d M Y • h:i A",strtotime($row['replied_at'])); ?>

<?php } ?>

</div>
<a href="pg_details.php?pg_id=<?php echo $row['pg_id']; ?>" class="view-btn">
View PG
</a>

</div>

</div>

<?php } ?>

</div>

<?php } else { ?>

<div class="empty-state">

<div class="empty-icon">
✉
</div>

<h2>No Conversations Yet</h2>

<p>
You haven’t contacted any PG owners yet. Start exploring premium PGs and connect directly with owners.
</p>

<a href="search.php" class="empty-btn">
Explore PGs
</a>

</div>

<?php } ?>

</div>

</section>

<?php include("includes/footer.php"); ?>

<script src="assets/js/app.js"></script>

</body>
</html>