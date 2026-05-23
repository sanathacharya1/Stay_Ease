<?php
session_start();
include("owner_auth.php");

if(!isset($_SESSION['owner_id'])){
    header("Location: login.php");
    exit();
}

$owner_id = $_SESSION['owner_id'];

/* =========================
   HANDLE REPLY
========================= */

if(isset($_POST['reply'])){

    $message_id = intval($_POST['message_id']);

    $reply = trim($_POST['reply_text']);

    if(!empty($reply)){

        $reply = mysqli_real_escape_string($conn,$reply);

        mysqli_query($conn,"
        UPDATE contact_messages
        SET 
        reply='$reply',
        replied_at=NOW(),
        is_seen=1
        WHERE message_id='$message_id'
        AND owner_id='$owner_id'
        ");

    }

    header("Location: messages.php");
    exit();

}

/* =========================
   FETCH MESSAGES
========================= */

$query = "
SELECT 
c.*,
p.pg_name,
p.location
FROM contact_messages c
LEFT JOIN pg_listings p
ON c.pg_id = p.pg_id
WHERE c.owner_id='$owner_id'
ORDER BY 
CASE WHEN c.reply IS NULL OR c.reply='' THEN 0 ELSE 1 END,
c.created_at DESC
";

$result = mysqli_query($conn,$query);

/* COUNTS */

$total_messages = mysqli_num_rows($result);

$pending_query = mysqli_query($conn,"
SELECT COUNT(*) as total
FROM contact_messages
WHERE owner_id='$owner_id'
AND (reply IS NULL OR reply='')
");

$pending = mysqli_fetch_assoc($pending_query)['total'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Owner Messages | StayEase</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Inter',sans-serif;
}

:root{
--primary:#6366f1;
--primary2:#8b5cf6;
--dark:#0f172a;
--text:#1e293b;
--muted:#64748b;
--line:#e2e8f0;
--white:#ffffff;
--bg:#f8fafc;
--green:#10b981;
--red:#ef4444;
--orange:#f59e0b;
}

html{
scroll-behavior:smooth;
}

body{
background:
radial-gradient(circle at top left,#dbeafe 0%,transparent 25%),
radial-gradient(circle at bottom right,#ede9fe 0%,transparent 25%),
linear-gradient(to bottom,#ffffff,#f8fafc);
min-height:100vh;
overflow-x:hidden;
color:var(--text);
}

/* =========================
   NAVBAR
========================= */

.navbar{
position:sticky;
top:0;
z-index:1000;
display:flex;
justify-content:space-between;
align-items:center;
padding:18px 40px;
background:rgba(255,255,255,0.75);
backdrop-filter:blur(18px);
border-bottom:1px solid rgba(255,255,255,0.7);
box-shadow:0 10px 30px rgba(15,23,42,0.05);
flex-wrap:wrap;
gap:18px;
}

.nav-left{
display:flex;
align-items:center;
gap:16px;
}

.back-btn{
width:46px;
height:46px;
display:flex;
align-items:center;
justify-content:center;
border-radius:14px;
background:white;
text-decoration:none;
font-size:22px;
font-weight:900;
color:#111827;
box-shadow:0 10px 20px rgba(0,0,0,0.06);
transition:.3s;
}

.back-btn:hover{
transform:translateY(-2px);
background:#eef2ff;
color:var(--primary);
}

.logo{
font-size:30px;
font-weight:900;
letter-spacing:-1px;
color:#111827;
}

.logo span{
background:linear-gradient(135deg,var(--primary),var(--primary2));
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.nav-links{
display:flex;
align-items:center;
gap:12px;
flex-wrap:wrap;
}

.nav-links a{
text-decoration:none;
padding:12px 18px;
border-radius:14px;
font-size:14px;
font-weight:700;
color:#334155;
transition:.25s;
}

.nav-links a:hover{
background:#eef2ff;
color:var(--primary);
transform:translateY(-2px);
}

.active-link{
background:linear-gradient(135deg,var(--primary),var(--primary2));
color:white !important;
box-shadow:0 10px 25px rgba(99,102,241,0.25);
}

.logout{
background:#111827;
color:white !important;
}

/* =========================
   WRAPPER
========================= */

.wrapper{
max-width:1450px;
margin:auto;
padding:45px 24px 80px;
}

/* =========================
   HERO
========================= */

.hero{
display:flex;
justify-content:space-between;
align-items:flex-end;
gap:30px;
flex-wrap:wrap;
margin-bottom:35px;
}

.hero h1{
font-size:64px;
font-weight:900;
line-height:1;
letter-spacing:-2px;
margin-bottom:16px;
color:#0f172a;
}

.hero h1 span{
background:linear-gradient(135deg,var(--primary),var(--primary2));
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.hero p{
max-width:760px;
font-size:16px;
line-height:1.9;
color:var(--muted);
}

/* =========================
   STATS
========================= */

.stats{
display:flex;
gap:18px;
flex-wrap:wrap;
margin-top:26px;
}

.stat-card{
min-width:180px;
padding:20px;
border-radius:24px;
background:rgba(255,255,255,0.78);
backdrop-filter:blur(18px);
border:1px solid rgba(255,255,255,0.8);
box-shadow:0 15px 40px rgba(15,23,42,0.05);
}

.stat-label{
font-size:13px;
font-weight:700;
color:var(--muted);
margin-bottom:10px;
}

.stat-value{
font-size:36px;
font-weight:900;
color:#111827;
}

/* =========================
   GRID
========================= */

.grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(420px,1fr));
gap:28px;
}

/* =========================
   CARD
========================= */

.card{
position:relative;
background:rgba(255,255,255,0.8);
backdrop-filter:blur(18px);
border-radius:34px;
padding:28px;
overflow:hidden;
border:1px solid rgba(255,255,255,0.7);
box-shadow:0 25px 60px rgba(15,23,42,0.06);
transition:.35s;
}

.card:hover{
transform:translateY(-6px);
box-shadow:0 35px 70px rgba(15,23,42,0.10);
}

.card::before{
content:'';
position:absolute;
top:0;
left:0;
width:100%;
height:5px;
background:linear-gradient(90deg,var(--primary),var(--primary2));
}

/* =========================
   TOP
========================= */

.top{
display:flex;
justify-content:space-between;
align-items:flex-start;
gap:15px;
margin-bottom:24px;
}

.user{
display:flex;
align-items:center;
gap:15px;
}

.avatar{
width:58px;
height:58px;
border-radius:18px;
display:flex;
align-items:center;
justify-content:center;
background:linear-gradient(135deg,var(--primary),var(--primary2));
color:white;
font-size:22px;
font-weight:800;
box-shadow:0 14px 30px rgba(99,102,241,0.22);
}

.user-details h3{
font-size:20px;
font-weight:800;
margin-bottom:5px;
color:#111827;
}

.user-email{
font-size:14px;
color:var(--muted);
}

.badge{
padding:10px 14px;
border-radius:999px;
font-size:12px;
font-weight:800;
}

.pending{
background:#fff7ed;
color:#c2410c;
border:1px solid #fed7aa;
}

.replied{
background:#ecfdf5;
color:#047857;
border:1px solid #bbf7d0;
}

/* =========================
   PG INFO
========================= */

.pg-box{
padding:18px;
border-radius:22px;
background:#f8fafc;
border:1px solid #e2e8f0;
margin-bottom:22px;
}

.pg-label{
font-size:12px;
font-weight:800;
text-transform:uppercase;
letter-spacing:1px;
color:var(--primary);
margin-bottom:10px;
}

.pg-name{
font-size:18px;
font-weight:800;
margin-bottom:8px;
color:#111827;
}

.pg-location{
font-size:14px;
color:var(--muted);
}

/* =========================
   MESSAGE
========================= */

.section-title{
font-size:13px;
font-weight:800;
text-transform:uppercase;
letter-spacing:1px;
color:var(--primary);
margin-bottom:12px;
}

.message-box{
padding:20px;
border-radius:24px;
background:#ffffff;
border:1px solid #e5e7eb;
font-size:15px;
line-height:1.9;
color:#334155;
}

/* =========================
   REPLY BOX
========================= */

.reply-box{
margin-top:22px;
padding:22px;
border-radius:24px;
background:#ecfdf5;
border:1px solid #bbf7d0;
}

.reply-title{
font-size:14px;
font-weight:800;
color:#047857;
margin-bottom:10px;
}

.reply-text{
font-size:15px;
line-height:1.9;
color:#14532d;
}

/* =========================
   FORM
========================= */

.reply-form{
margin-top:22px;
}

textarea{
width:100%;
height:130px;
padding:18px;
border-radius:22px;
border:1px solid #dbeafe;
background:white;
outline:none;
resize:none;
font-size:15px;
transition:.3s;
}

textarea:focus{
border-color:var(--primary);
box-shadow:0 0 0 5px rgba(99,102,241,0.08);
}

.send-btn{
margin-top:16px;
border:none;
padding:15px 24px;
border-radius:18px;
background:linear-gradient(135deg,var(--primary),var(--primary2));
color:white;
font-size:14px;
font-weight:800;
cursor:pointer;
transition:.3s;
box-shadow:0 14px 28px rgba(99,102,241,0.22);
}

.send-btn:hover{
transform:translateY(-3px);
}

/* =========================
   TIME
========================= */

.time{
margin-top:20px;
padding-top:16px;
border-top:1px solid #eef2f7;
display:flex;
justify-content:space-between;
align-items:center;
gap:10px;
flex-wrap:wrap;
font-size:13px;
color:#94a3b8;
}

/* =========================
   EMPTY
========================= */

.empty{
padding:90px 30px;
text-align:center;
background:rgba(255,255,255,0.8);
backdrop-filter:blur(18px);
border-radius:34px;
box-shadow:0 25px 60px rgba(15,23,42,0.06);
}

.empty-icon{
font-size:70px;
margin-bottom:22px;
}

.empty h2{
font-size:38px;
font-weight:900;
margin-bottom:12px;
}

.empty p{
font-size:16px;
color:var(--muted);
}

/* =========================
   MOBILE
========================= */

@media(max-width:900px){

.navbar{
padding:16px;
}

.hero h1{
font-size:42px;
letter-spacing:-1px;
}

.grid{
grid-template-columns:1fr;
}

.card{
padding:22px;
}

}

@media(max-width:600px){

.hero h1{
font-size:34px;
}

.stats{
flex-direction:column;
}

.stat-card{
width:100%;
}

.top{
flex-direction:column;
align-items:flex-start;
}

}

</style>

</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

<div class="nav-left">

<a href="dashboard.php" class="back-btn">
←
</a>

<div class="logo">
Stay<span>Ease</span>
</div>

</div>

<div class="nav-links">

<a href="dashboard.php">Dashboard</a>

<a href="manage_pg.php">Manage PG</a>

<a href="bookings.php">Bookings</a>

<a href="messages.php" class="active-link">
Messages
</a>

<a href="../logout.php" class="logout">
Logout
</a>

</div>

</div>

<!-- WRAPPER -->

<div class="wrapper">

<!-- HERO -->

<div class="hero">

<div>

<h1>
Owner <span>Inbox</span>
</h1>

<p>
Manage user enquiries, reply professionally, and build trust with potential tenants through a premium communication experience.
</p>

<div class="stats">

<div class="stat-card">
<div class="stat-label">
Total Messages
</div>
<div class="stat-value">
<?php echo $total_messages; ?>
</div>
</div>

<div class="stat-card">
<div class="stat-label">
Pending Replies
</div>
<div class="stat-value">
<?php echo $pending; ?>
</div>
</div>

</div>

</div>

</div>

<?php if(mysqli_num_rows($result) > 0){ ?>

<div class="grid">

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<div class="card">

<!-- TOP -->

<div class="top">

<div class="user">

<div class="avatar">
<?php echo strtoupper(substr($row['name'],0,1)); ?>
</div>

<div class="user-details">

<h3>
<?php echo htmlspecialchars($row['name']); ?>
</h3>

<div class="user-email">
<?php echo htmlspecialchars($row['email']); ?>
</div>

</div>

</div>

<?php if(empty($row['reply'])){ ?>

<div class="badge pending">
Pending Reply
</div>

<?php } else { ?>

<div class="badge replied">
Replied
</div>

<?php } ?>

</div>

<!-- PG -->

<div class="pg-box">

<div class="pg-label">
Interested PG
</div>

<div class="pg-name">
<?php echo htmlspecialchars($row['pg_name'] ?? 'PG Listing'); ?>
</div>

<div class="pg-location">
📍 <?php echo htmlspecialchars($row['location'] ?? 'Location not available'); ?>
</div>

</div>

<!-- USER MESSAGE -->

<div class="section-title">
User Message
</div>

<div class="message-box">
<?php echo nl2br(htmlspecialchars($row['message'])); ?>
</div>

<!-- REPLY -->

<?php if(!empty($row['reply'])){ ?>

<div class="reply-box">

<div class="reply-title">
Your Reply
</div>

<div class="reply-text">
<?php echo nl2br(htmlspecialchars($row['reply'])); ?>
</div>

</div>

<?php } else { ?>

<form method="POST" class="reply-form">

<input
type="hidden"
name="message_id"
value="<?php echo $row['message_id']; ?>"
>

<div class="section-title">
Send Professional Reply
</div>

<textarea
name="reply_text"
placeholder="Hello, thank you for your interest. The room is available from next month..."
required
></textarea>

<button
type="submit"
name="reply"
class="send-btn"
>
Send Reply
</button>

</form>

<?php } ?>

<!-- TIME -->

<div class="time">

<div>
🕒 Received:
<?php echo date("d M Y • h:i A", strtotime($row['created_at'])); ?>
</div>

<?php if(!empty($row['replied_at'])){ ?>

<div>
✅ Replied:
<?php echo date("d M Y • h:i A", strtotime($row['replied_at'])); ?>
</div>

<?php } ?>

</div>

</div>

<?php } ?>

</div>

<?php } else { ?>

<div class="empty">

<div class="empty-icon">
📭
</div>

<h2>No Messages Yet</h2>

<p>
You haven't received any enquiries from users yet.
</p>

</div>

<?php } ?>

</div>

</body>
</html>