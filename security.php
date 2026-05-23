<?php
session_start();
include("includes/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$success = "";
$error = "";

if(isset($_POST['change'])){

    $current = $_POST['current_password'];
    $new     = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $query = mysqli_query($conn,
    "SELECT * FROM users WHERE user_id='$user_id'");

    $user = mysqli_fetch_assoc($query);

    if(!password_verify($current,$user['password'])){

        $error = "Current password is incorrect.";

    }elseif($new != $confirm){

        $error = "New passwords do not match.";

    }elseif(strlen($new) < 6){

        $error = "Password must be at least 6 characters.";

    }else{

        $new_password =
        password_hash($new,PASSWORD_DEFAULT);

        mysqli_query($conn,"
        UPDATE users SET
        password='$new_password'
        WHERE user_id='$user_id'
        ");

        $success = "Password updated successfully.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Security Settings | StayEase</title>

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
--bg:#f8fafc;
}

body{
background:
radial-gradient(circle at top left,#dbeafe 0%,transparent 30%),
radial-gradient(circle at bottom right,#ede9fe 0%,transparent 30%),
linear-gradient(180deg,#ffffff,#f8fafc);
min-height:100vh;
overflow-x:hidden;
color:var(--dark);
display:flex;
flex-direction:column;
}

/* ================= NAVBAR ================= */

.navbar{
position:sticky;
top:0;
z-index:999;
display:flex;
justify-content:space-between;
align-items:center;
padding:18px 40px;
background:rgba(255,255,255,0.72);
backdrop-filter:blur(20px);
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
border-radius:15px;
background:white;
color:#111827;
font-size:22px;
font-weight:900;
box-shadow:0 10px 25px rgba(0,0,0,0.06);
transition:.25s;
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
color:#475569;
transition:.25s;
}

.nav-links a:hover{
background:#eef2ff;
color:var(--primary);
transform:translateY(-2px);
}

.active{
background:#111827;
color:white !important;
}

/* ================= PAGE ================= */

.page{
flex:1;
display:flex;
justify-content:center;
align-items:center;
padding:60px 20px;
}

/* ================= MAIN CARD ================= */

.card{
width:100%;
max-width:760px;
background:rgba(255,255,255,.86);
backdrop-filter:blur(20px);
border:1px solid rgba(255,255,255,.9);
border-radius:36px;
padding:42px;
box-shadow:0 30px 70px rgba(15,23,42,.08);
position:relative;
overflow:hidden;
}

.card::before{
content:'';
position:absolute;
right:-90px;
top:-90px;
width:240px;
height:240px;
border-radius:50%;
background:linear-gradient(135deg,#6366f1,#8b5cf6);
opacity:.08;
}

.card::after{
content:'';
position:absolute;
left:-80px;
bottom:-80px;
width:220px;
height:220px;
border-radius:50%;
background:linear-gradient(135deg,#06b6d4,#6366f1);
opacity:.06;
}

/* ================= HEADER ================= */

.badge{
display:inline-flex;
align-items:center;
gap:8px;
padding:10px 18px;
border-radius:999px;
background:#eef2ff;
color:#4338ca;
font-size:13px;
font-weight:800;
margin-bottom:24px;
position:relative;
z-index:2;
}

.title{
font-size:46px;
font-weight:900;
line-height:1.1;
margin-bottom:12px;
position:relative;
z-index:2;
letter-spacing:-2px;
}

.sub{
font-size:15px;
line-height:1.9;
color:#64748b;
margin-bottom:34px;
position:relative;
z-index:2;
}

/* ================= ALERTS ================= */

.success,
.error{
padding:18px;
border-radius:18px;
margin-bottom:24px;
font-weight:700;
font-size:14px;
position:relative;
z-index:2;
}

.success{
background:#ecfdf5;
border:1px solid #bbf7d0;
color:#047857;
}

.error{
background:#fef2f2;
border:1px solid #fecaca;
color:#dc2626;
}

/* ================= FORM ================= */

.form-group{
margin-bottom:24px;
position:relative;
z-index:2;
}

label{
display:block;
margin-bottom:10px;
font-size:14px;
font-weight:800;
color:#111827;
}

.input-wrap{
position:relative;
}

.input-icon{
position:absolute;
left:18px;
top:17px;
font-size:16px;
color:#94a3b8;
}

input{
width:100%;
padding:17px 18px 17px 52px;
border-radius:20px;
border:1px solid #dbe2ea;
font-size:15px;
outline:none;
transition:.25s;
background:white;
}

input:focus{
border-color:#6366f1;
box-shadow:0 0 0 4px rgba(99,102,241,.10);
}

.eye{
position:absolute;
right:18px;
top:50%;
transform:translateY(-50%);
cursor:pointer;
font-size:18px;
user-select:none;
}

/* ================= STRENGTH ================= */

.strength{
height:10px;
background:#e5e7eb;
border-radius:999px;
margin-top:14px;
overflow:hidden;
}

.strength-fill{
height:100%;
width:0%;
background:#ef4444;
transition:.3s;
border-radius:999px;
}

.strength-text{
margin-top:10px;
font-size:13px;
font-weight:700;
color:#6b7280;
}

/* ================= FEATURES ================= */

.features{
display:grid;
grid-template-columns:1fr 1fr;
gap:18px;
margin:34px 0;
position:relative;
z-index:2;
}

.feature{
padding:20px;
border-radius:24px;
background:#f8fafc;
border:1px solid #eef2f7;
display:flex;
gap:14px;
align-items:flex-start;
transition:.25s;
}

.feature:hover{
transform:translateY(-3px);
background:white;
box-shadow:0 18px 35px rgba(15,23,42,.06);
}

.feature-icon{
width:50px;
height:50px;
border-radius:16px;
background:#eef2ff;
display:flex;
align-items:center;
justify-content:center;
font-size:22px;
flex-shrink:0;
}

.feature h4{
font-size:15px;
margin-bottom:6px;
}

.feature p{
font-size:13px;
line-height:1.7;
color:#6b7280;
}

/* ================= BUTTON ================= */

button{
width:100%;
padding:18px;
border:none;
border-radius:22px;
background:linear-gradient(135deg,#111827,#374151);
color:white;
font-size:16px;
font-weight:900;
cursor:pointer;
transition:.3s;
position:relative;
z-index:2;
box-shadow:0 18px 35px rgba(15,23,42,.12);
}

button:hover{
transform:translateY(-3px);
}

/* ================= BACK ================= */

.back{
display:inline-flex;
align-items:center;
gap:8px;
margin-top:24px;
text-decoration:none;
color:#4f46e5;
font-weight:800;
font-size:15px;
position:relative;
z-index:2;
}

/* ================= FOOTER ================= */

.footer{
margin-top:auto;
padding:28px 20px;
text-align:center;
background:rgba(255,255,255,0.65);
backdrop-filter:blur(12px);
border-top:1px solid rgba(255,255,255,.7);
}

.footer-logo{
font-size:28px;
font-weight:900;
margin-bottom:8px;
}

.footer-logo span{
background:linear-gradient(135deg,#6366f1,#8b5cf6);
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.footer p{
font-size:14px;
color:#64748b;
margin-bottom:18px;
}

.footer-links{
display:flex;
justify-content:center;
gap:18px;
flex-wrap:wrap;
}

.footer-links a{
text-decoration:none;
color:#475569;
font-size:14px;
font-weight:700;
transition:.25s;
}

.footer-links a:hover{
color:#6366f1;
}

/* ================= MOBILE ================= */

@media(max-width:768px){

.navbar{
padding:16px;
}

.page{
padding:30px 16px;
align-items:flex-start;
}

.card{
padding:24px;
border-radius:28px;
}

.title{
font-size:34px;
}

.sub{
font-size:14px;
}

.features{
grid-template-columns:1fr;
}

input{
font-size:14px;
padding:16px 16px 16px 50px;
}

button{
padding:16px;
font-size:15px;
}

.footer-links{
gap:12px;
}

}

@media(max-width:480px){

.card{
padding:20px;
}

.title{
font-size:28px;
}

.badge{
font-size:12px;
padding:8px 14px;
}

.feature{
padding:16px;
}

.feature-icon{
width:42px;
height:42px;
font-size:18px;
}

}

</style>
</head>

<body>

<!-- ================= NAVBAR ================= -->

<div class="navbar">

<div class="nav-left">

<a href="profile.php" class="back-btn">
←
</a>

<div class="logo">
Stay<span>Ease</span>
</div>

</div>

<div class="nav-links">

<a href="index.php">Home</a>

<a href="my_bookings.php">Bookings</a>

<a href="messages.php">Messages</a>

<a href="profile.php" class="active">
Profile
</a>

</div>

</div>

<!-- ================= PAGE ================= -->

<div class="page">

<div class="card">

<div class="badge">
🔒 Advanced Security Protection
</div>

<div class="title">
Security Settings
</div>

<div class="sub">
Protect your StayEase account using strong password protection, secure authentication and modern encryption standards for a safer experience.
</div>

<?php if($success){ ?>

<div class="success">
✅ <?php echo $success; ?>
</div>

<?php } ?>

<?php if($error){ ?>

<div class="error">
❌ <?php echo $error; ?>
</div>

<?php } ?>

<form method="POST">

<div class="form-group">

<label>Current Password</label>

<div class="input-wrap">

<div class="input-icon">
🔑
</div>

<input type="password"
name="current_password"
id="currentPassword"
required>

<div class="eye"
onclick="togglePassword('currentPassword',this)">
👁
</div>

</div>

</div>

<div class="form-group">

<label>New Password</label>

<div class="input-wrap">

<div class="input-icon">
🛡️
</div>

<input type="password"
name="new_password"
id="newPassword"
required
onkeyup="checkStrength()">

<div class="eye"
onclick="togglePassword('newPassword',this)">
👁
</div>

</div>

<div class="strength">
<div class="strength-fill"
id="strengthFill"></div>
</div>

<div class="strength-text"
id="strengthText">
Password strength
</div>

</div>

<div class="form-group">

<label>Confirm Password</label>

<div class="input-wrap">

<div class="input-icon">
✔
</div>

<input type="password"
name="confirm_password"
id="confirmPassword"
required>

<div class="eye"
onclick="togglePassword('confirmPassword',this)">
👁
</div>

</div>

</div>

<!-- FEATURES -->

<div class="features">

<div class="feature">

<div class="feature-icon">
🛡
</div>

<div>
<h4>Encrypted Security</h4>
<p>Your password is securely hashed and protected using modern encryption standards.</p>
</div>

</div>

<div class="feature">

<div class="feature-icon">
⚡
</div>

<div>
<h4>Instant Update</h4>
<p>Password changes are applied instantly for maximum account security.</p>
</div>

</div>

<div class="feature">

<div class="feature-icon">
🔐
</div>

<div>
<h4>Safe Authentication</h4>
<p>Advanced authentication systems keep your StayEase account protected.</p>
</div>

</div>

<div class="feature">

<div class="feature-icon">
🚀
</div>

<div>
<h4>Premium Protection</h4>
<p>Enterprise-grade security designed for a professional experience.</p>
</div>

</div>

</div>

<button type="submit"
name="change">

Update Password Securely

</button>

</form>

<a href="profile.php" class="back">
← Back to Profile
</a>

</div>

</div>

<!-- ================= FOOTER ================= -->

<div class="footer">

<div class="footer-logo">
Stay<span>Ease</span>
</div>

<p>
Secure PG booking platform with modern account protection and premium user experience.
</p>

<div class="footer-links">

<a href="index.php">Home</a>

<a href="search.php">Browse PGs</a>

<a href="my_bookings.php">My Bookings</a>

<a href="profile.php">Profile</a>

</div>

</div>

<script>

function togglePassword(id,el){

let input =
document.getElementById(id);

if(input.type === "password"){

input.type = "text";
el.innerHTML = "🙈";

}else{

input.type = "password";
el.innerHTML = "👁";

}

}

/* PASSWORD STRENGTH */

function checkStrength(){

let password =
document.getElementById("newPassword").value;

let fill =
document.getElementById("strengthFill");

let text =
document.getElementById("strengthText");

let strength = 0;

if(password.length >= 6) strength++;
if(password.match(/[A-Z]/)) strength++;
if(password.match(/[0-9]/)) strength++;
if(password.match(/[@$!%*?&]/)) strength++;

if(strength == 1){

fill.style.width = "25%";
fill.style.background = "#ef4444";
text.innerHTML = "Weak Password";

}
else if(strength == 2){

fill.style.width = "50%";
fill.style.background = "#f59e0b";
text.innerHTML = "Medium Password";

}
else if(strength == 3){

fill.style.width = "75%";
fill.style.background = "#3b82f6";
text.innerHTML = "Strong Password";

}
else if(strength == 4){

fill.style.width = "100%";
fill.style.background = "#10b981";
text.innerHTML = "Very Strong Password";

}
else{

fill.style.width = "0%";
text.innerHTML = "Password strength";

}

}

</script>

</body>
</html>