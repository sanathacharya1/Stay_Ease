<?php
session_start();
include("includes/db.php");

/* ================= LOGIN CHECK ================= */

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* ================= GET USER DETAILS ================= */

$stmt = mysqli_prepare($conn,"
SELECT name,email
FROM users
WHERE user_id=?
");

mysqli_stmt_bind_param($stmt,"i",$user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

$name  = $user['name'];
$email = $user['email'];

/* ================= SEND MESSAGE ================= */

if(isset($_POST['send'])){

    $message = trim($_POST['message']);

    if(strlen($message) < 10){

        $error = "Please describe your issue with more details.";

    }else{

        $stmt = mysqli_prepare($conn,"
        INSERT INTO admin_messages
        (
            user_id,
            name,
            email,
            message,
            status,
            is_seen,
            created_at
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            'Pending',
            0,
            NOW()
        )
        ");

        mysqli_stmt_bind_param(
            $stmt,
            "isss",
            $user_id,
            $name,
            $email,
            $message
        );

        if(mysqli_stmt_execute($stmt)){

            $success = "Support request submitted successfully.";

        }else{

            $error = "Something went wrong. Please try again.";

        }

    }

}

/* ================= FETCH USER SUPPORT HISTORY ================= */

$history_query = mysqli_prepare($conn,"
SELECT *
FROM admin_messages
WHERE user_id=?
ORDER BY id DESC
LIMIT 5
");

mysqli_stmt_bind_param($history_query,"i",$user_id);
mysqli_stmt_execute($history_query);

$history_result = mysqli_stmt_get_result($history_query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Help & Support | StayEase</title>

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
--text:#334155;
--muted:#64748b;
--border:#e2e8f0;
--white:#ffffff;
--success:#059669;
--danger:#dc2626;
--warning:#d97706;
--bg:#f8fafc;
}

body{
background:
radial-gradient(circle at top left,#dbeafe 0%,transparent 30%),
radial-gradient(circle at bottom right,#ede9fe 0%,transparent 28%),
linear-gradient(180deg,#ffffff,#f8fafc);
min-height:100vh;
overflow-x:hidden;
color:var(--dark);
}

/* ================= NAVBAR ================= */

.navbar{
position:sticky;
top:0;
z-index:1000;
display:flex;
justify-content:space-between;
align-items:center;
padding:18px 40px;
background:rgba(255,255,255,0.72);
backdrop-filter:blur(18px);
border-bottom:1px solid rgba(255,255,255,0.7);
box-shadow:0 10px 30px rgba(15,23,42,0.05);
flex-wrap:wrap;
gap:15px;
}

.nav-left{
display:flex;
align-items:center;
gap:14px;
}

.back-btn{
width:46px;
height:46px;
display:flex;
align-items:center;
justify-content:center;
text-decoration:none;
border-radius:16px;
background:white;
font-size:22px;
font-weight:900;
color:#111827;
box-shadow:0 10px 25px rgba(0,0,0,0.06);
transition:.3s;
}

.back-btn:hover{
transform:translateY(-3px);
background:#eef2ff;
color:var(--primary);
}

.logo{
font-size:30px;
font-weight:900;
letter-spacing:-1px;
}

.logo span{
background:linear-gradient(135deg,var(--primary),var(--primary2));
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.nav-links{
display:flex;
gap:12px;
flex-wrap:wrap;
}

.nav-links a{
text-decoration:none;
padding:12px 18px;
border-radius:14px;
font-size:14px;
font-weight:700;
color:#475569;
transition:.3s;
}

.nav-links a:hover{
background:#eef2ff;
color:var(--primary);
}

.active{
background:#111827;
color:white !important;
}

/* ================= MAIN WRAPPER ================= */

.wrapper{
max-width:1400px;
margin:auto;
padding:60px 24px 80px;
display:grid;
grid-template-columns:1.1fr 520px;
gap:55px;
align-items:start;
}

/* ================= HERO ================= */

.hero small{
display:inline-flex;
align-items:center;
gap:8px;
padding:10px 18px;
border-radius:999px;
background:#eef2ff;
color:var(--primary);
font-size:14px;
font-weight:800;
margin-bottom:24px;
}

.hero h1{
font-size:68px;
font-weight:900;
line-height:1.02;
letter-spacing:-2.5px;
margin-bottom:22px;
max-width:720px;
}

.hero h1 span{
background:linear-gradient(135deg,var(--primary),var(--primary2));
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.hero p{
font-size:18px;
line-height:1.9;
color:var(--muted);
max-width:650px;
margin-bottom:38px;
}

/* ================= FEATURES ================= */

.feature-grid{
display:grid;
grid-template-columns:repeat(2,1fr);
gap:18px;
}

.feature{
background:rgba(255,255,255,0.75);
border:1px solid rgba(255,255,255,0.8);
backdrop-filter:blur(18px);
padding:24px;
border-radius:28px;
box-shadow:0 18px 40px rgba(15,23,42,0.05);
transition:.3s;
}

.feature:hover{
transform:translateY(-5px);
}

.feature-icon{
width:55px;
height:55px;
display:flex;
align-items:center;
justify-content:center;
border-radius:18px;
font-size:22px;
background:linear-gradient(135deg,var(--primary),var(--primary2));
color:white;
margin-bottom:18px;
box-shadow:0 16px 32px rgba(99,102,241,0.22);
}

.feature h4{
font-size:17px;
font-weight:800;
margin-bottom:10px;
}

.feature p{
font-size:14px;
line-height:1.8;
color:var(--muted);
}

/* ================= CARD ================= */

.card{
position:relative;
background:rgba(255,255,255,0.8);
backdrop-filter:blur(22px);
border:1px solid rgba(255,255,255,0.9);
border-radius:36px;
padding:34px;
box-shadow:0 30px 70px rgba(15,23,42,0.08);
overflow:hidden;
}

.card::before{
content:'';
position:absolute;
top:-90px;
right:-90px;
width:220px;
height:220px;
border-radius:50%;
background:linear-gradient(135deg,#6366f115,#8b5cf615);
}

.card h2{
font-size:38px;
font-weight:900;
letter-spacing:-1px;
margin-bottom:10px;
position:relative;
z-index:2;
}

.card-sub{
font-size:15px;
line-height:1.8;
color:var(--muted);
margin-bottom:28px;
position:relative;
z-index:2;
}

/* ================= ALERTS ================= */

.alert{
padding:16px 18px;
border-radius:18px;
font-size:14px;
font-weight:700;
margin-bottom:18px;
position:relative;
z-index:2;
}

.success{
background:#ecfdf5;
border:1px solid #bbf7d0;
color:var(--success);
}

.error{
background:#fef2f2;
border:1px solid #fecaca;
color:var(--danger);
}

/* ================= FORM ================= */

.form-group{
margin-bottom:20px;
position:relative;
z-index:2;
}

.label{
display:block;
font-size:14px;
font-weight:800;
margin-bottom:10px;
color:#334155;
}

.input-wrap{
position:relative;
}

.input-icon{
position:absolute;
left:16px;
top:16px;
font-size:15px;
color:#94a3b8;
}

input,
textarea{
width:100%;
padding:16px 18px 16px 48px;
border-radius:18px;
border:1px solid var(--border);
background:white;
font-size:15px;
outline:none;
transition:.3s;
}

textarea{
height:160px;
resize:none;
padding-top:18px;
}

input:focus,
textarea:focus{
border-color:var(--primary);
box-shadow:0 0 0 5px rgba(99,102,241,0.08);
}

input[readonly]{
background:#f8fafc;
color:#64748b;
font-weight:700;
}

/* ================= BUTTON ================= */

button{
width:100%;
border:none;
padding:17px;
border-radius:20px;
background:linear-gradient(135deg,var(--dark),var(--primary));
color:white;
font-size:15px;
font-weight:800;
cursor:pointer;
transition:.3s;
margin-top:8px;
position:relative;
z-index:2;
box-shadow:0 18px 35px rgba(99,102,241,0.22);
}

button:hover{
transform:translateY(-3px);
}

/* ================= NOTE ================= */

.support-note{
margin-top:22px;
padding:18px;
border-radius:18px;
background:#f8fafc;
border:1px solid #e2e8f0;
font-size:13px;
line-height:1.8;
color:#64748b;
position:relative;
z-index:2;
}

/* ================= HISTORY ================= */

.history{
margin-top:28px;
position:relative;
z-index:2;
}

.history-title{
font-size:16px;
font-weight:800;
margin-bottom:16px;
}

.ticket{
padding:18px;
border-radius:20px;
background:#f8fafc;
border:1px solid #eef2f7;
margin-bottom:14px;
}

.ticket-top{
display:flex;
justify-content:space-between;
align-items:center;
gap:12px;
margin-bottom:10px;
flex-wrap:wrap;
}

.ticket-date{
font-size:12px;
font-weight:700;
color:#64748b;
}

.status{
padding:8px 14px;
border-radius:999px;
font-size:12px;
font-weight:800;
}

.pending{
background:#fff7ed;
color:#b45309;
border:1px solid #fed7aa;
}

.solved{
background:#ecfdf5;
color:#047857;
border:1px solid #bbf7d0;
}

.ticket-message{
font-size:14px;
line-height:1.8;
color:#475569;
}

/* ================= MOBILE ================= */

@media(max-width:1100px){

.wrapper{
grid-template-columns:1fr;
}

.hero h1{
font-size:50px;
}

}

@media(max-width:768px){

.navbar{
padding:16px;
}

.wrapper{
padding:30px 16px 60px;
gap:35px;
}

.hero h1{
font-size:38px;
letter-spacing:-1px;
}

.feature-grid{
grid-template-columns:1fr;
}

.card{
padding:24px;
border-radius:28px;
}

.card h2{
font-size:30px;
}

}

</style>

</head>

<body>

<!-- ================= NAVBAR ================= -->

<div class="navbar">

<div class="nav-left">

<a href="javascript:history.back()" class="back-btn">
←
</a>

<div class="logo">
Stay<span>Ease</span>
</div>

</div>

<div class="nav-links">

<a href="index.php">Home</a>

<a href="search.php">Browse PG</a>

<a href="messages.php">Messages</a>

<a href="help.php" class="active">Support</a>

</div>

</div>

<!-- ================= MAIN ================= -->

<div class="wrapper">

<!-- ================= HERO ================= -->

<div class="hero">

<small>
⚡ Premium Support System
</small>

<h1>
Need Help?
<span>We're Here.</span>
</h1>

<p>
Contact the StayEase support team regarding account issues, booking problems, payment concerns, technical bugs, or general support enquiries. 
Our team reviews every request carefully to provide fast assistance.
</p>

<div class="feature-grid">

<div class="feature">

<div class="feature-icon">
⚡
</div>

<h4>Quick Resolution</h4>

<p>
Support tickets are reviewed and managed efficiently by the admin team.
</p>

</div>

<div class="feature">

<div class="feature-icon">
🔒
</div>

<h4>Secure Support</h4>

<p>
Every request is securely connected with your StayEase account.
</p>

</div>

<div class="feature">

<div class="feature-icon">
💬
</div>

<h4>Professional Tracking</h4>

<p>
Monitor your latest support requests and their current status in real-time.
</p>

</div>

<div class="feature">

<div class="feature-icon">
✨
</div>

<h4>Modern Experience</h4>

<p>
Beautiful SaaS-inspired support system designed for a premium user experience.
</p>

</div>

</div>

</div>

<!-- ================= FORM CARD ================= -->

<div class="card">

<h2>Contact Support</h2>

<p class="card-sub">
Submit your issue or feedback and our admin team will review it shortly.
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

<div class="form-group">

<label class="label">
Full Name
</label>

<div class="input-wrap">

<div class="input-icon">
👤
</div>

<input
type="text"
value="<?php echo htmlspecialchars($name); ?>"
readonly
>

</div>

</div>

<div class="form-group">

<label class="label">
Email Address
</label>

<div class="input-wrap">

<div class="input-icon">
✉️
</div>

<input
type="email"
value="<?php echo htmlspecialchars($email); ?>"
readonly
>

</div>

</div>

<div class="form-group">

<label class="label">
Describe Your Issue
</label>

<div class="input-wrap">

<div class="input-icon">
💬
</div>

<textarea
name="message"
placeholder="Explain your issue, payment problem, booking issue, or any support request..."
required
></textarea>

</div>

</div>

<button type="submit" name="send">
Submit Support Ticket
</button>

</form>

<div class="support-note">
Our support team usually reviews requests within 24 hours. 
Please provide clear details for faster resolution.
</div>

<!-- ================= HISTORY ================= -->

<div class="history">

<div class="history-title">
Recent Support Tickets
</div>

<?php if(mysqli_num_rows($history_result) > 0){ ?>

<?php while($ticket = mysqli_fetch_assoc($history_result)){ ?>

<div class="ticket">

<div class="ticket-top">

<div class="ticket-date">
<?php echo date("d M Y • h:i A",strtotime($ticket['created_at'])); ?>
</div>

<div class="status <?php echo strtolower($ticket['status']) == 'solved' ? 'solved' : 'pending'; ?>">

<?php echo htmlspecialchars($ticket['status']); ?>

</div>

</div>

<div class="ticket-message">
<?php echo nl2br(htmlspecialchars($ticket['message'])); ?>
</div>

</div>

<?php } ?>

<?php } else { ?>

<div class="ticket">
<div class="ticket-message">
No support tickets submitted yet.
</div>
</div>

<?php } ?>

</div>

</div>

</div>

</body>
</html>