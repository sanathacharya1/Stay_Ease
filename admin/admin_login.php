<?php
session_start();
include("../includes/db.php");

if(isset($_POST['login'])){

$username=$_POST['username'];
$password=$_POST['password'];

$query="SELECT * FROM admin LIMIT 1";
$result=mysqli_query($conn,$query);
$row=mysqli_fetch_assoc($result);

if($row && $username==$row['username'] && $password==$row['password']){

$_SESSION['admin']=$username;

header("Location: dashboard.php");
exit();

}else{

$error="Invalid Admin Credentials";

}

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Login | StayEase</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Inter',sans-serif;
}

:root{
--primary:#4f46e5;
--primary2:#7c3aed;
--text:#111827;
--muted:#6b7280;
--line:#e5e7eb;
--white:#ffffff;
}

body{
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
padding:25px;
overflow:hidden;
background:
radial-gradient(circle at top left,#dbeafe 0%,transparent 30%),
radial-gradient(circle at bottom right,#ede9fe 0%,transparent 30%),
linear-gradient(180deg,#f8fafc,#ffffff);
position:relative;
}

/* BACKGROUND BLUR */

.bg-blur1,
.bg-blur2{
position:absolute;
border-radius:50%;
filter:blur(90px);
z-index:0;
}

.bg-blur1{
width:260px;
height:260px;
background:#6366f1;
top:-60px;
left:-60px;
opacity:0.18;
}

.bg-blur2{
width:260px;
height:260px;
background:#8b5cf6;
bottom:-60px;
right:-60px;
opacity:0.18;
}

/* LOGIN CARD */

.login-card{
position:relative;
z-index:2;
width:100%;
max-width:430px;
background:rgba(255,255,255,0.88);
backdrop-filter:blur(20px);
border:1px solid rgba(255,255,255,0.8);
border-radius:34px;
padding:42px;
box-shadow:
0 20px 50px rgba(0,0,0,0.08),
0 2px 8px rgba(0,0,0,0.03);
animation:fadeUp 0.6s ease;
overflow:hidden;
}

.login-card::before{
content:'';
position:absolute;
top:0;
left:0;
width:100%;
height:5px;
background:linear-gradient(90deg,var(--primary),var(--primary2));
}

@keyframes fadeUp{
from{
opacity:0;
transform:translateY(30px);
}
to{
opacity:1;
transform:translateY(0);
}
}

/* LOGO */

.logo-wrap{
display:flex;
justify-content:center;
margin-bottom:22px;
}

.logo{
width:72px;
height:72px;
border-radius:24px;
background:linear-gradient(135deg,var(--primary),var(--primary2));
display:flex;
align-items:center;
justify-content:center;
font-size:30px;
font-weight:900;
color:white;
box-shadow:0 16px 35px rgba(99,102,241,0.28);
}

/* HEADING */

h1{
font-size:34px;
font-weight:900;
letter-spacing:-1px;
text-align:center;
color:var(--text);
margin-bottom:8px;
}

.subtitle{
text-align:center;
font-size:15px;
line-height:1.7;
color:var(--muted);
margin-bottom:28px;
}

/* ERROR */

.error{
background:#fef2f2;
border:1px solid #fecaca;
color:#dc2626;
padding:14px;
border-radius:16px;
font-size:14px;
font-weight:600;
margin-bottom:18px;
text-align:center;
}

/* INPUT GROUP */

.input-group{
margin-bottom:18px;
}

.label{
display:block;
font-size:13px;
font-weight:700;
color:#374151;
margin-bottom:8px;
}

.input-wrap{
position:relative;
}

input{
width:100%;
padding:15px 18px;
border-radius:18px;
border:1px solid #e5e7eb;
background:white;
font-size:15px;
outline:none;
transition:0.3s;
color:#111827;
}

input:focus{
border-color:var(--primary);
box-shadow:0 0 0 5px rgba(99,102,241,0.10);
}

.password-toggle{
position:absolute;
right:16px;
top:50%;
transform:translateY(-50%);
cursor:pointer;
font-size:18px;
user-select:none;
}

/* BUTTON */

button{
width:100%;
border:none;
padding:16px;
border-radius:18px;
background:linear-gradient(135deg,var(--primary),var(--primary2));
color:white;
font-size:15px;
font-weight:800;
cursor:pointer;
transition:0.3s;
margin-top:8px;
box-shadow:0 16px 30px rgba(99,102,241,0.24);
}

button:hover{
transform:translateY(-3px);
box-shadow:0 20px 35px rgba(99,102,241,0.30);
}

/* FOOTER */

.footer{
margin-top:22px;
text-align:center;
font-size:13px;
color:#9ca3af;
}

/* MOBILE */

@media(max-width:600px){

body{
padding:16px;
align-items:center;
}

.login-card{
padding:28px 22px;
border-radius:28px;
}

.logo{
width:62px;
height:62px;
font-size:26px;
border-radius:20px;
}

h1{
font-size:28px;
}

.subtitle{
font-size:14px;
}

input{
padding:14px 16px;
border-radius:16px;
}

button{
padding:15px;
border-radius:16px;
}

}

</style>

</head>

<body>

<div class="bg-blur1"></div>
<div class="bg-blur2"></div>

<div class="login-card">

<div class="logo-wrap">
<div class="logo">A</div>
</div>

<h1>Admin Login</h1>

<p class="subtitle">
Secure access to StayEase administration panel
</p>

<?php
if(isset($error)){
echo "<div class='error'>$error</div>";
}
?>

<form method="POST">

<div class="input-group">

<label class="label">Username</label>

<div class="input-wrap">
<input
type="text"
name="username"
placeholder="Enter admin username"
required
>
</div>

</div>

<div class="input-group">

<label class="label">Password</label>

<div class="input-wrap">

<input
type="password"
id="password"
name="password"
placeholder="Enter password"
required
>

<span
class="password-toggle"
onclick="togglePassword('password',this)"
>
👁️
</span>

</div>

</div>

<button type="submit" name="login">
Login to Dashboard
</button>

</form>

<div class="footer">
StayEase Admin Panel
</div>

</div>

<script>

function togglePassword(id, icon){

let input = document.getElementById(id);

if(input.type === "password"){
input.type = "text";
icon.innerHTML = "🙈";
}else{
input.type = "password";
icon.innerHTML = "👁️";
}

}

</script>

</body>
</html>