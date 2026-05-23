<?php
session_start();
include("../includes/db.php");

$errors = [];
$success = "";
$popup = "";

/* PREMIUM SUCCESS POPUP */
if(isset($_GET['success']) && isset($_SESSION['register_success'])){
    $popup = $_SESSION['register_success'];
    unset($_SESSION['register_success']);
}

if(isset($_POST['register'])){

$name = trim($_POST['name'] ?? '');
$pg_name = trim($_POST['pg_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

/* EMAIL */
if(!preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z]+\.(com|in)$/",$email)){
    $errors['email'] = "Invalid email";
}

/* PHONE */
if(!preg_match("/^[6-9][0-9]{9}$/",$phone)){
    $errors['phone'] = "Enter valid 10 digit phone";
}

/* PASSWORD */
if(!preg_match("/^(?=.*[A-Z])(?=.*[0-9])(?=.*[\W]).{8,}$/",$password)){
    $errors['password'] = "Weak password";
}

/* CONFIRM */
if($password !== $confirm_password){
    $errors['confirm'] = "Passwords do not match";
}

/* CHECK EMAIL */
$check_email = mysqli_query($conn,"SELECT owner_id FROM pg_owner WHERE email='$email'");
if(mysqli_num_rows($check_email) > 0){
    $errors['email'] = "Email already exists";
}

/* CHECK PHONE */
$check_phone = mysqli_query($conn,"SELECT owner_id FROM pg_owner WHERE phone='$phone'");
if(mysqli_num_rows($check_phone) > 0){
    $errors['phone'] = "Phone already exists";
}

/* INSERT */
if(empty($errors)){

$hashed_password = password_hash($password,PASSWORD_DEFAULT);

$query = "INSERT INTO pg_owner(name,email,phone,password,pg_name)
VALUES('$name','$email','$phone','$hashed_password','$pg_name')";

if(mysqli_query($conn,$query)){

    $owner_id = mysqli_insert_id($conn);

    $_SESSION['owner_id'] = $owner_id;
    $_SESSION['owner_name'] = $name;

    $_SESSION['register_success'] = "Welcome $name! Account Created Successfully 🎉";

    header("Location: register.php?success=1");
    exit();
}

}

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Owner Register | StayEase</title>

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
--border:#e2e8f0;
--bg:#f8fafc;
--white:#ffffff;
--danger:#ef4444;
--success:#10b981;
}

html{
scroll-behavior:smooth;
}

body{
background:
radial-gradient(circle at top left,#dbeafe 0%,transparent 30%),
radial-gradient(circle at bottom right,#ede9fe 0%,transparent 30%),
linear-gradient(180deg,#ffffff,#f8fafc);
min-height:100vh;
padding:30px 18px;
overflow-x:hidden;
}

/* MAIN WRAPPER */

.wrapper{
max-width:1250px;
margin:auto;
display:grid;
grid-template-columns:1fr 520px;
background:rgba(255,255,255,0.72);
backdrop-filter:blur(18px);
border:1px solid rgba(255,255,255,0.7);
border-radius:34px;
overflow:hidden;
box-shadow:0 25px 70px rgba(15,23,42,0.08);
min-height:auto;
}

/* LEFT SIDE */

.left{
padding:60px;
position:relative;
display:flex;
flex-direction:column;
justify-content:center;
}

.badge{
display:inline-flex;
align-items:center;
gap:8px;
background:#eef2ff;
color:var(--primary);
padding:10px 18px;
border-radius:999px;
font-size:13px;
font-weight:700;
width:max-content;
margin-bottom:28px;
}

.logo{
font-size:72px;
font-weight:900;
line-height:1;
letter-spacing:-4px;
color:var(--dark);
margin-bottom:22px;
word-break:break-word;
}

.logo span{
background:linear-gradient(135deg,var(--primary),var(--primary2));
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.left p{
font-size:19px;
line-height:1.9;
color:var(--muted);
max-width:560px;
margin-bottom:40px;
}

.features{
display:grid;
grid-template-columns:repeat(2,minmax(0,1fr));
gap:18px;
}

.feature{
background:rgba(255,255,255,0.8);
padding:22px;
border-radius:24px;
border:1px solid #eef2ff;
box-shadow:0 12px 35px rgba(0,0,0,0.04);
transition:0.3s;
}

.feature:hover{
transform:translateY(-5px);
}

.feature-icon{
font-size:24px;
margin-bottom:14px;
}

.feature h4{
font-size:17px;
margin-bottom:8px;
color:var(--dark);
font-weight:800;
}

.feature p{
font-size:14px;
line-height:1.7;
margin:0;
}

/* RIGHT SIDE */

.right{
background:rgba(255,255,255,0.92);
padding:45px 38px;
border-left:1px solid rgba(0,0,0,0.05);
overflow-y:auto;
}

.top-line{
width:100%;
height:5px;
border-radius:999px;
background:linear-gradient(90deg,var(--primary),var(--primary2));
margin-bottom:28px;
}

.right h2{
font-size:46px;
font-weight:900;
letter-spacing:-2px;
color:var(--dark);
margin-bottom:10px;
line-height:1.1;
}

.sub{
font-size:15px;
line-height:1.8;
color:var(--muted);
margin-bottom:28px;
}

/* FORM */

.form-group{
margin-bottom:18px;
}

label{
display:block;
margin-bottom:9px;
font-size:14px;
font-weight:700;
color:var(--text);
}

input{
width:100%;
padding:15px 18px;
border-radius:18px;
border:1px solid var(--border);
background:#fff;
font-size:15px;
outline:none;
transition:0.3s;
}

input:focus{
border-color:var(--primary);
box-shadow:0 0 0 5px rgba(99,102,241,0.10);
}

.password-wrap{
position:relative;
}

.eye{
position:absolute;
right:16px;
top:50%;
transform:translateY(-50%);
cursor:pointer;
font-size:18px;
user-select:none;
}

/* ERRORS */

.error{
font-size:13px;
color:var(--danger);
margin-top:7px;
font-weight:600;
line-height:1.5;
}

#passwordHint,
#confirmHint{
font-size:13px;
color:var(--danger);
margin-top:8px;
line-height:1.6;
font-weight:600;
min-height:18px;
}

/* BUTTON */

button{
width:100%;
padding:17px;
border:none;
border-radius:20px;
background:linear-gradient(135deg,var(--dark),var(--primary));
color:white;
font-size:15px;
font-weight:800;
cursor:pointer;
margin-top:10px;
transition:0.3s;
box-shadow:0 18px 35px rgba(99,102,241,0.22);
}

button:hover{
transform:translateY(-3px);
}

/* LOGIN */

.login-link{
margin-top:22px;
text-align:center;
font-size:14px;
color:var(--muted);
}

.login-link a{
text-decoration:none;
font-weight:800;
color:var(--primary);
}

/* SUCCESS POPUP */

.success-popup{
position:fixed;
top:30px;
left:50%;
transform:translateX(-50%);
background:linear-gradient(135deg,#10b981,#059669);
color:white;
padding:16px 30px;
border-radius:18px;
font-size:15px;
font-weight:700;
box-shadow:0 18px 40px rgba(16,185,129,0.25);
z-index:999;
animation:slideDown 0.5s ease;
}

@keyframes slideDown{

from{
opacity:0;
transform:translate(-50%,-30px);
}

to{
opacity:1;
transform:translate(-50%,0);
}

}

/* TABLET */

@media(max-width:1150px){

.wrapper{
grid-template-columns:1fr;
}

.left{
padding:45px 30px;
}

.right{
padding:35px 28px;
border-left:none;
border-top:1px solid rgba(0,0,0,0.05);
}

.logo{
font-size:58px;
}

}

/* MOBILE */

@media(max-width:768px){

body{
padding:14px;
}

.wrapper{
border-radius:26px;
}

.left{
padding:30px 22px;
}

.right{
padding:28px 20px;
}

.logo{
font-size:48px;
letter-spacing:-2px;
}

.left p{
font-size:15px;
line-height:1.8;
margin-bottom:28px;
}

.features{
grid-template-columns:1fr;
}

.feature{
padding:18px;
}

.right h2{
font-size:34px;
line-height:1.2;
}

.sub{
font-size:14px;
margin-bottom:24px;
}

input{
padding:14px 15px;
font-size:14px;
}

button{
padding:15px;
font-size:14px;
}

}

/* SMALL MOBILE */

@media(max-width:420px){

.logo{
font-size:40px;
}

.right h2{
font-size:30px;
}

.left,
.right{
padding:22px 16px;
}

}

</style>

</head>

<body>

<?php if($popup){ ?>

<div class="success-popup">
<?php echo $popup; ?>
</div>

<script>
setTimeout(function(){
window.location.href='dashboard.php';
},2000);
</script>

<?php } ?>

<div class="wrapper">

<!-- LEFT SIDE -->

<div class="left">

<div class="badge">
✨ Premium Owner Portal
</div>

<div class="logo">
Stay<span>Ease</span>
</div>

<p>
Create your owner account and manage your PG listings with a premium dashboard experience designed for modern property owners.
</p>

<div class="features">

<div class="feature">

<div class="feature-icon">🏠</div>

<h4>Manage Properties</h4>

<p>
Add, edit and manage all your PG listings from one beautiful dashboard.
</p>

</div>

<div class="feature">

<div class="feature-icon">📩</div>

<h4>Receive Enquiries</h4>

<p>
Connect directly with students and respond instantly to booking queries.
</p>

</div>

<div class="feature">

<div class="feature-icon">📈</div>

<h4>Grow Faster</h4>

<p>
Increase visibility of your PG and reach more potential tenants easily.
</p>

</div>

<div class="feature">

<div class="feature-icon">🔒</div>

<h4>Secure Platform</h4>

<p>
Your account and communication stay safe with encrypted authentication.
</p>

</div>

</div>

</div>

<!-- RIGHT SIDE -->

<div class="right">

<div class="top-line"></div>

<h2>Create Account</h2>

<div class="sub">
Register as a PG owner and start managing your listings professionally.
</div>

<form method="POST">

<div class="form-group">
<label>Full Name</label>
<input type="text" name="name" placeholder="Enter your full name" required>
</div>

<div class="form-group">
<label>PG Name</label>
<input type="text" name="pg_name" placeholder="Enter your PG name" required>
</div>

<div class="form-group">
<label>Email Address</label>
<input type="email" name="email" placeholder="Enter email address" required>
<div class="error"><?php echo $errors['email'] ?? ''; ?></div>
</div>

<div class="form-group">
<label>Phone Number</label>
<input type="text" id="phone" name="phone" placeholder="Enter phone number" maxlength="10" required>
<div class="error"><?php echo $errors['phone'] ?? ''; ?></div>
</div>

<div class="form-group">

<label>Password</label>

<div class="password-wrap">

<input type="password" id="password" name="password" placeholder="Create strong password" required>

<span class="eye" onclick="togglePassword('password',this)">
👁️
</span>

</div>

<div id="passwordHint"></div>

<div class="error">
<?php echo $errors['password'] ?? ''; ?>
</div>

</div>

<div class="form-group">

<label>Confirm Password</label>

<div class="password-wrap">

<input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>

<span class="eye" onclick="togglePassword('confirm_password',this)">
👁️
</span>

</div>

<div id="confirmHint"></div>

<div class="error">
<?php echo $errors['confirm'] ?? ''; ?>
</div>

</div>

<button type="submit" name="register">
Create Owner Account
</button>

</form>

<div class="login-link">
Already have an account?
<a href="login.php">Login</a>
</div>

</div>

</div>

<script>

/* PHONE ONLY 10 DIGITS */

document.getElementById("phone").addEventListener("input",function(){

this.value=this.value.replace(/\D/g,'').slice(0,10);

});

/* TOGGLE PASSWORD */

function togglePassword(id,icon){

let input=document.getElementById(id);

if(input.type==="password"){

input.type="text";
icon.innerHTML="🙈";

}else{

input.type="password";
icon.innerHTML="👁️";

}

}

/* PASSWORD VALIDATION */

let password=document.getElementById("password");
let passwordHint=document.getElementById("passwordHint");

password.addEventListener("input",function(){

let val=this.value;
let missing=[];

if(val.length<8) missing.push("8 characters");
if(!/[A-Z]/.test(val)) missing.push("1 uppercase");
if(!/[0-9]/.test(val)) missing.push("1 number");
if(!/[\W]/.test(val)) missing.push("1 special symbol");

if(val.length===0){

passwordHint.innerHTML="";

}
else if(missing.length>0){

passwordHint.innerHTML="Required: " + missing.join(", ");

}
else{

passwordHint.innerHTML="";

}

checkMatch();

});

/* CONFIRM PASSWORD */

let confirmPassword=document.getElementById("confirm_password");
let confirmHint=document.getElementById("confirmHint");

confirmPassword.addEventListener("input",checkMatch);

function checkMatch(){

if(confirmPassword.value.length===0){

confirmHint.innerHTML="";
return;

}

if(password.value!==confirmPassword.value){

confirmHint.innerHTML="Password not matched";

}else{

confirmHint.innerHTML="";

}

}

</script>

</body>
</html>