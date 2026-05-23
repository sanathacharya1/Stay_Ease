<?php
session_start();
include("includes/db.php");

/* =========================
   LOGIN PROCESS
========================= */
if(isset($_POST['login'])){

$email    = trim($_POST['email']);
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE email='$email' LIMIT 1";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result) == 1){

$user = mysqli_fetch_assoc($result);

/* STATUS CHECK */
if(isset($user['status']) && $user['status'] == 'Deleted'){

$error = "Your account has been deleted.";

}else{

if(password_verify($password,$user['password'])){

$_SESSION['user_id']   = $user['user_id'];
$_SESSION['user_name'] = $user['name'];

header("Location: index.php");
exit();

}else{
$error = "Incorrect password.";
}

}

}else{
$error = "User not found.";
}

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>StayEase Login</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Inter',sans-serif;
}

body{
min-height:100vh;
overflow:hidden;
position:relative;
}

/* =========================
BACKGROUND HOMEPAGE
========================= */

.bg-home{

position:fixed;
top:0;
left:0;
width:100%;
height:100%;

/* 👇 CHANGE THIS IMAGE TO YOUR HOMEPAGE SCREENSHOT */
background:url('assets/homepage-blur.jpg') center center/cover no-repeat;

transform:scale(1.05);
filter:blur(10px);
z-index:-3;

}

/* DARK OVERLAY */

.overlay{

position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(15,23,42,0.32);
z-index:-2;

}

/* GLOW */

.glow1,
.glow2{

position:fixed;
border-radius:50%;
filter:blur(90px);
z-index:-1;

}

.glow1{
width:320px;
height:320px;
background:#4f46e5;
top:-80px;
left:-80px;
opacity:0.28;
}

.glow2{
width:320px;
height:320px;
background:#7c3aed;
bottom:-80px;
right:-80px;
opacity:0.25;
}

/* =========================
CENTER WRAPPER
========================= */

.wrapper{

width:100%;
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
padding:28px;

}

/* =========================
LOGIN CARD
========================= */

.login-card{

width:100%;
max-width:460px;

background:rgba(255,255,255,0.82);

backdrop-filter:blur(22px);

border:1px solid rgba(255,255,255,0.55);

border-radius:34px;

padding:42px 34px;

box-shadow:
0 30px 80px rgba(0,0,0,0.20),
0 8px 30px rgba(255,255,255,0.12) inset;

animation:fadeUp .5s ease;

position:relative;
overflow:hidden;

}

.login-card::before{

content:'';
position:absolute;
top:0;
left:0;
width:100%;
height:5px;

background:linear-gradient(
90deg,
#4f46e5,
#7c3aed,
#2563eb
);

}

/* =========================
ANIMATION
========================= */

@keyframes fadeUp{

from{
opacity:0;
transform:translateY(30px) scale(.96);
}

to{
opacity:1;
transform:translateY(0) scale(1);
}

}

/* =========================
LOGO
========================= */

.badge{

display:inline-flex;
align-items:center;
gap:8px;

padding:10px 16px;

background:rgba(255,255,255,0.75);

border:1px solid rgba(255,255,255,0.7);

border-radius:999px;

font-size:13px;
font-weight:700;
color:#4f46e5;

margin-bottom:24px;

}

.logo{

font-size:58px;
font-weight:900;
line-height:1;
letter-spacing:-3px;

margin-bottom:18px;

color:#111827;

}

.logo span{

background:linear-gradient(
135deg,
#4f46e5,
#7c3aed
);

-webkit-background-clip:text;
-webkit-text-fill-color:transparent;

}

.subtitle{

font-size:15px;
line-height:1.8;
color:#6b7280;

margin-bottom:30px;

}

/* =========================
ERROR
========================= */

.error{

background:#fef2f2;
border:1px solid #fecaca;

padding:14px 16px;

border-radius:16px;

font-size:14px;
font-weight:600;
color:#dc2626;

margin-bottom:18px;

}

/* =========================
FORM
========================= */

.field{
margin-bottom:18px;
}

label{

display:block;

font-size:14px;
font-weight:700;

margin-bottom:10px;

color:#374151;

}

.input-wrap{
position:relative;
}

input{

width:100%;

padding:16px 18px;

border-radius:18px;

border:1px solid rgba(209,213,219,0.9);

background:rgba(255,255,255,0.88);

outline:none;

font-size:15px;
font-weight:500;

transition:.25s;

}

input:focus{

border-color:#4f46e5;

box-shadow:
0 0 0 5px rgba(79,70,229,0.10);

background:white;

}

/* EYE */

.eye{

position:absolute;

right:16px;
top:50%;

transform:translateY(-50%);

cursor:pointer;

font-size:18px;

user-select:none;

}

/* =========================
BUTTON
========================= */

button{

width:100%;

padding:17px;

border:none;

border-radius:18px;

background:linear-gradient(
135deg,
#2563eb,
#4f46e5,
#7c3aed
);

color:white;

font-size:15px;
font-weight:800;

cursor:pointer;

transition:.28s;

margin-top:6px;

box-shadow:
0 16px 30px rgba(79,70,229,0.30);

}

button:hover{

transform:translateY(-3px);

box-shadow:
0 22px 38px rgba(79,70,229,0.35);

}

/* =========================
FOOTER
========================= */

.footer{

margin-top:24px;

text-align:center;

font-size:14px;

color:#6b7280;

}

.footer a{

text-decoration:none;

font-weight:800;

color:#4f46e5;

}

.footer a:hover{
text-decoration:underline;
}

/* =========================
RESPONSIVE
========================= */

@media(max-width:600px){

.wrapper{
padding:18px;
}

.login-card{

padding:30px 24px;
border-radius:28px;

}

.logo{

font-size:46px;

}

.subtitle{

font-size:14px;

}

input{

padding:15px 16px;

}

button{

padding:15px;

}

}

</style>

</head>

<body>

<!-- BLURRED HOMEPAGE -->
<div class="bg-home"></div>

<!-- DARK OVERLAY -->
<div class="overlay"></div>

<!-- GLOW EFFECTS -->
<div class="glow1"></div>
<div class="glow2"></div>

<!-- LOGIN -->
<div class="wrapper">

<div class="login-card">

<div class="badge">
✨ Secure User Portal
</div>

<div class="logo">
Stay<span>Ease</span>
</div>

<div class="subtitle">
Login to continue exploring premium PG stays,
save favourites and contact owners instantly.
</div>

<?php if(isset($error)){ ?>
<div class="error">
<?php echo $error; ?>
</div>
<?php } ?>

<form method="POST">

<div class="field">

<label>Email Address</label>

<div class="input-wrap">
<input
type="email"
name="email"
placeholder="Enter your email"
required
>
</div>

</div>

<div class="field">

<label>Password</label>

<div class="input-wrap">

<input
type="password"
id="password"
name="password"
placeholder="Enter your password"
required
>

<span
class="eye"
onclick="togglePassword()"
>
👁️
</span>

</div>

</div>

<button
type="submit"
name="login"
>
Login to Account
</button>

</form>

<div class="footer">
Don't have an account?
<a href="register.php">Create Account</a>
</div>
<div class="footer" style="margin-top:10px;">
<a href="forgot_password.php">
Forgot Password?
</a>
</div>

</div>

</div>

<script>

function togglePassword(){

let input = document.getElementById("password");
let eye = document.querySelector(".eye");

if(input.type === "password"){

input.type = "text";
eye.innerHTML = "🙈";

}else{

input.type = "password";
eye.innerHTML = "👁️";

}

}

</script>

</body>
</html>