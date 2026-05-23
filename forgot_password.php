<?php
session_start();
include("includes/db.php");

$errors = [];
$success = "";

if(isset($_POST['reset'])){

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

/* =========================
VALIDATIONS
========================= */

if(!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z]+\.(com|in)$/",$email)){
    $errors['email'] = "Invalid email address";
}

if(!preg_match("/^(?=.*[A-Z])(?=.*[0-9])(?=.*[\W]).{8,}$/",$password)){
    $errors['password'] = "Password does not meet requirements";
}

if($password !== $confirm_password){
    $errors['confirm'] = "Passwords do not match";
}

/* CHECK EMAIL */

$check = mysqli_query($conn,"
SELECT user_id
FROM users
WHERE email='$email'
");

if(mysqli_num_rows($check) == 0){
    $errors['email'] = "Email not found";
}

/* UPDATE PASSWORD */

if(empty($errors)){

$hashed_password =
password_hash($password,PASSWORD_DEFAULT);

$update = mysqli_query($conn,"
UPDATE users
SET password='$hashed_password'
WHERE email='$email'
");

if($update){

$success =
"Password updated successfully 🎉 Redirecting to login...";

echo "
<script>
setTimeout(function(){
window.location.href='login.php';
},2000);
</script>
";

}else{

$errors['general'] =
"Something went wrong";

}

}

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Forgot Password | StayEase</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Inter',sans-serif;
}

html{
scroll-behavior:smooth;
}

body{

min-height:100vh;
overflow-y:auto;
position:relative;

display:flex;
justify-content:center;
align-items:center;

padding:40px 20px;

}

/* =========================
BACKGROUND
========================= */

.bg{

position:fixed;
top:0;
left:0;

width:100%;
height:100%;

background:url('assets/homepage-blur.jpg')
center center/cover no-repeat;

filter:blur(14px);
transform:scale(1.08);

z-index:-3;

}

/* OVERLAY */

.overlay{

position:fixed;
top:0;
left:0;

width:100%;
height:100%;

background:rgba(15,23,42,0.38);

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

width:300px;
height:300px;

background:#4f46e5;

top:-100px;
left:-80px;

opacity:.28;

}

.glow2{

width:280px;
height:280px;

background:#06b6d4;

bottom:-80px;
right:-80px;

opacity:.25;

}

/* =========================
CARD
========================= */

.card{

width:100%;
max-width:520px;

background:rgba(255,255,255,0.82);

backdrop-filter:blur(24px);

border:1px solid rgba(255,255,255,0.45);

border-radius:34px;

padding:34px;

box-shadow:
0 25px 70px rgba(0,0,0,0.22);

animation:fadeUp .55s ease;

position:relative;
overflow:hidden;

}

/* TOP BORDER */

.card::before{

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
#06b6d4
);

border-radius:34px 34px 0 0;

}

/* ANIMATION */

@keyframes fadeUp{

from{
opacity:0;
transform:translateY(25px);
}

to{
opacity:1;
transform:translateY(0);
}

}

/* BADGE */

.badge{

display:inline-flex;
align-items:center;
gap:8px;

padding:10px 16px;

background:rgba(255,255,255,0.65);

border-radius:999px;

font-size:13px;
font-weight:700;

color:#4f46e5;

margin-bottom:22px;

}

/* LOGO */

.logo{

font-size:58px;
font-weight:900;

letter-spacing:-3px;

line-height:1;

margin-bottom:14px;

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

/* SUBTITLE */

.subtitle{

font-size:15px;
line-height:1.8;

color:#6b7280;

margin-bottom:30px;

}

/* FORM */

.field{
margin-bottom:18px;
}

label{

display:block;

font-size:14px;
font-weight:700;

color:#374151;

margin-bottom:10px;

}

.input-wrap{
position:relative;
}

input{

width:100%;

padding:15px 16px;

border-radius:16px;

border:1px solid #dbe1ea;

background:rgba(255,255,255,0.90);

font-size:15px;

outline:none;

transition:.25s;

}

input:focus{

border-color:#4f46e5;

box-shadow:
0 0 0 4px rgba(79,70,229,0.10);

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

}

/* BUTTON */

button{

width:100%;

padding:16px;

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

margin-top:10px;

box-shadow:
0 18px 35px rgba(79,70,229,0.28);

}

button:hover{

transform:translateY(-3px);

}

/* ERRORS */

.error{

font-size:13px;
font-weight:600;

color:#dc2626;

margin-top:7px;

min-height:18px;

}

.general{

background:#fef2f2;

border:1px solid #fecaca;

padding:14px 16px;

border-radius:14px;

font-size:14px;
font-weight:600;

color:#dc2626;

margin-bottom:18px;

}

/* SUCCESS */

.success{

background:#ecfdf5;

border:1px solid #a7f3d0;

padding:14px 16px;

border-radius:14px;

font-size:14px;
font-weight:700;

color:#047857;

margin-bottom:18px;

}

/* PASSWORD HINTS */

#passwordHint,
#confirmHint{

font-size:13px;
font-weight:600;

color:#dc2626;

margin-top:7px;

min-height:18px;

}

/* FOOTER */

.footer{

margin-top:22px;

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

/* MOBILE */

@media(max-width:768px){

body{
padding:20px 14px;
}

.card{

padding:28px 22px;
border-radius:28px;

}

.logo{
font-size:46px;
}

.subtitle{
font-size:14px;
}

}

</style>

</head>

<body>

<!-- BACKGROUND -->
<div class="bg"></div>

<!-- OVERLAY -->
<div class="overlay"></div>

<!-- GLOWS -->
<div class="glow1"></div>
<div class="glow2"></div>

<!-- CARD -->

<div class="card">

<div class="badge">
🔒 Secure Password Recovery
</div>

<div class="logo">
Stay<span>Ease</span>
</div>

<div class="subtitle">
Reset your password securely and regain access
to your StayEase account instantly.
</div>

<?php if(isset($errors['general'])){ ?>

<div class="general">
<?php echo $errors['general']; ?>
</div>

<?php } ?>

<?php if($success){ ?>

<div class="success">
<?php echo $success; ?>
</div>

<?php } ?>

<form method="POST">

<div class="field">

<label>Email Address</label>

<input
type="email"
name="email"
placeholder="Enter your registered email"
required
>

<div class="error">
<?php echo $errors['email'] ?? ''; ?>
</div>

</div>

<div class="field">

<label>New Password</label>

<div class="input-wrap">

<input
type="password"
id="password"
name="password"
placeholder="Enter new password"
required
>

<span
class="eye"
onclick="togglePassword('password',this)"
>
👁️
</span>

</div>

<div id="passwordHint"></div>

<div class="error">
<?php echo $errors['password'] ?? ''; ?>
</div>

</div>

<div class="field">

<label>Confirm Password</label>

<div class="input-wrap">

<input
type="password"
id="confirm_password"
name="confirm_password"
placeholder="Re-enter new password"
required
>

<span
class="eye"
onclick="togglePassword('confirm_password',this)"
>
👁️
</span>

</div>

<div id="confirmHint"></div>

<div class="error">
<?php echo $errors['confirm'] ?? ''; ?>
</div>

</div>

<button
type="submit"
name="reset"
>
Reset Password
</button>

</form>

<div class="footer">
Remembered your password?
<a href="login.php">Back to Login</a>
</div>

</div>

<script>

/* TOGGLE PASSWORD */

function togglePassword(id,icon){

let input = document.getElementById(id);

if(input.type === "password"){

input.type = "text";
icon.innerHTML = "🙈";

}else{

input.type = "password";
icon.innerHTML = "👁️";

}

}

/* PASSWORD VALIDATION */

let password = document.getElementById("password");
let passwordHint = document.getElementById("passwordHint");

password.addEventListener("input",function(){

let val = this.value;
let missing = [];

if(val.length < 8) missing.push("8 chars");
if(!/[A-Z]/.test(val)) missing.push("1 capital");
if(!/[0-9]/.test(val)) missing.push("1 number");
if(!/[\W]/.test(val)) missing.push("1 special");

if(val.length === 0){

passwordHint.innerHTML = "";

}
else if(missing.length > 0){

passwordHint.innerHTML =
"Required: " + missing.join(", ");

}
else{

passwordHint.innerHTML = "";

}

checkConfirmPassword();

});

/* CONFIRM PASSWORD */

let confirmPassword =
document.getElementById("confirm_password");

let confirmHint =
document.getElementById("confirmHint");

confirmPassword.addEventListener(
"input",
checkConfirmPassword
);

function checkConfirmPassword(){

if(confirmPassword.value.length === 0){

confirmHint.innerHTML = "";
return;

}

if(password.value !== confirmPassword.value){

confirmHint.innerHTML = "Password not matched";

}else{

confirmHint.innerHTML = "";

}

}

</script>

</body>
</html>