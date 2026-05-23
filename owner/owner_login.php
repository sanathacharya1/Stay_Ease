<?php
session_start();
include("../includes/db.php");

if(isset($_POST['login'])){

$email = mysqli_real_escape_string($conn,$_POST['email']);
$password = $_POST['password'];

$query = "SELECT * FROM pg_owner WHERE email='$email'";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result)==1){

    $owner = mysqli_fetch_assoc($result);

    /* CHECK BLOCKED STATUS */
    if($owner['status'] == 'blocked'){

        $error = "Your account has been removed by Admin!";

    }else{

        /* PASSWORD VERIFY */
        if(password_verify($password,$owner['password'])){

            $_SESSION['owner_id'] = $owner['owner_id'];
            $_SESSION['owner_name'] = $owner['name'];

            header("Location: dashboard.php");
            exit();

        }else{
            $error = "Incorrect password";
        }

    }

}else{
    $error = "Owner not found";
}

}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Owner Login | StayEase</title>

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
--dark:#111827;
--text:#374151;
--muted:#6b7280;
--white:#ffffff;
--line:#e5e7eb;
--danger:#ef4444;
}

body{
min-height:100vh;
display:flex;
align-items:center;
justify-content:center;
padding:30px;
overflow:hidden;
background:
radial-gradient(circle at top left,#dbeafe 0%,transparent 30%),
radial-gradient(circle at bottom right,#ede9fe 0%,transparent 30%),
linear-gradient(180deg,#ffffff,#f8fafc);
position:relative;
}

/* BACKGROUND GLOW */

body::before{
content:'';
position:absolute;
width:450px;
height:450px;
background:linear-gradient(135deg,#6366f130,#8b5cf620);
border-radius:50%;
top:-150px;
left:-120px;
filter:blur(40px);
}

body::after{
content:'';
position:absolute;
width:400px;
height:400px;
background:linear-gradient(135deg,#8b5cf620,#6366f120);
border-radius:50%;
bottom:-150px;
right:-120px;
filter:blur(40px);
}

/* MAIN CONTAINER */

.container{
width:100%;
max-width:1200px;
display:grid;
grid-template-columns:1fr 460px;
gap:50px;
align-items:center;
position:relative;
z-index:2;
}

/* LEFT SIDE */

.left{
padding-right:20px;
}

.badge{
display:inline-flex;
align-items:center;
gap:10px;
padding:10px 18px;
border-radius:999px;
background:rgba(255,255,255,0.8);
backdrop-filter:blur(12px);
border:1px solid rgba(255,255,255,0.9);
box-shadow:0 10px 30px rgba(0,0,0,0.05);
font-size:14px;
font-weight:700;
color:var(--primary);
margin-bottom:25px;
}

.logo{
font-size:72px;
font-weight:900;
line-height:1;
letter-spacing:-4px;
margin-bottom:18px;
color:var(--dark);
}

.logo span{
background:linear-gradient(135deg,var(--primary),var(--primary2));
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.subtitle{
font-size:20px;
line-height:1.9;
color:var(--muted);
max-width:650px;
margin-bottom:35px;
}

/* FEATURES */

.features{
display:grid;
grid-template-columns:repeat(2,minmax(0,1fr));
gap:18px;
}

.feature-card{
background:rgba(255,255,255,0.72);
backdrop-filter:blur(18px);
padding:22px;
border-radius:24px;
border:1px solid rgba(255,255,255,0.8);
box-shadow:0 15px 40px rgba(0,0,0,0.05);
transition:0.35s;
}

.feature-card:hover{
transform:translateY(-5px);
box-shadow:0 22px 50px rgba(0,0,0,0.08);
}

.feature-icon{
font-size:28px;
margin-bottom:14px;
}

.feature-card h3{
font-size:16px;
font-weight:800;
margin-bottom:8px;
color:var(--dark);
}

.feature-card p{
font-size:14px;
line-height:1.7;
color:var(--muted);
}

/* LOGIN CARD */

.login-card{
background:rgba(255,255,255,0.75);
backdrop-filter:blur(22px);
padding:38px;
border-radius:34px;
border:1px solid rgba(255,255,255,0.9);
box-shadow:
0 25px 60px rgba(0,0,0,0.08),
0 10px 30px rgba(99,102,241,0.08);
position:relative;
overflow:hidden;
}

.login-card::before{
content:'';
position:absolute;
top:0;
left:0;
width:100%;
height:6px;
background:linear-gradient(90deg,var(--primary),var(--primary2));
}

/* HEADER */

.card-header{
margin-bottom:28px;
}

.card-header h2{
font-size:38px;
font-weight:900;
letter-spacing:-1.5px;
margin-bottom:10px;
color:var(--dark);
}

.card-header p{
font-size:15px;
line-height:1.7;
color:var(--muted);
}

/* ERROR */

.error{
padding:14px 16px;
border-radius:16px;
background:#fef2f2;
border:1px solid #fecaca;
color:#dc2626;
font-size:14px;
font-weight:700;
margin-bottom:18px;
}

/* FORM */

.form-group{
margin-bottom:18px;
}

.label{
display:block;
font-size:14px;
font-weight:700;
margin-bottom:10px;
color:#374151;
}

.input-box{
position:relative;
}

.input-box input{
width:100%;
padding:16px 18px;
padding-right:55px;
border-radius:18px;
border:1px solid #e5e7eb;
background:rgba(255,255,255,0.9);
font-size:15px;
outline:none;
transition:0.3s;
color:var(--dark);
}

.input-box input:focus{
border-color:var(--primary);
box-shadow:0 0 0 5px rgba(99,102,241,0.08);
}

.eye-btn{
position:absolute;
right:16px;
top:50%;
transform:translateY(-50%);
cursor:pointer;
font-size:18px;
user-select:none;
}

/* BUTTON */

.login-btn{
width:100%;
border:none;
padding:17px;
margin-top:8px;
border-radius:18px;
background:linear-gradient(135deg,var(--dark),var(--primary));
color:white;
font-size:15px;
font-weight:800;
cursor:pointer;
transition:0.35s;
box-shadow:0 18px 30px rgba(99,102,241,0.20);
}

.login-btn:hover{
transform:translateY(-3px);
box-shadow:0 22px 40px rgba(99,102,241,0.30);
}

/* EXTRA */

.extra{
margin-top:22px;
text-align:center;
font-size:14px;
color:var(--muted);
}

.extra a{
color:var(--primary);
font-weight:800;
text-decoration:none;
}

.extra a:hover{
text-decoration:underline;
}

/* MOBILE */

@media(max-width:1000px){

.container{
grid-template-columns:1fr;
max-width:520px;
}

.left{
display:none;
}

}

@media(max-width:600px){

body{
padding:18px;
}

.login-card{
padding:28px 22px;
border-radius:28px;
}

.card-header h2{
font-size:32px;
}

}

</style>

</head>

<body>

<div class="container">

<!-- LEFT SIDE -->

<div class="left">

<div class="badge">
✨ Premium PG Owner Portal
</div>

<div class="logo">
Stay<span>Ease</span>
</div>

<p class="subtitle">
Manage your PG listings, connect with students, respond to enquiries and grow your rental business with a beautifully designed professional dashboard experience.
</p>

<div class="features">

<div class="feature-card">

<div class="feature-icon">🏠</div>

<h3>Smart Property Management</h3>

<p>
Control all your PG listings, pricing and room availability from one place.
</p>

</div>

<div class="feature-card">

<div class="feature-icon">📩</div>

<h3>Instant User Enquiries</h3>

<p>
Receive and reply to student messages instantly with a premium experience.
</p>

</div>

<div class="feature-card">

<div class="feature-icon">📈</div>

<h3>Professional Dashboard</h3>

<p>
Track listings and manage everything using a modern owner dashboard.
</p>

</div>

<div class="feature-card">

<div class="feature-icon">🔒</div>

<h3>Secure Owner Access</h3>

<p>
Advanced login security and protected account management for owners.
</p>

</div>

</div>

</div>

<!-- LOGIN CARD -->

<div class="login-card">

<div class="card-header">

<h2>Owner Login</h2>

<p>
Welcome back! Login to manage your PG listings and owner dashboard.
</p>

</div>

<?php if(isset($error)){ ?>
<div class="error">
<?php echo $error; ?>
</div>
<?php } ?>

<form method="POST">

<div class="form-group">

<label class="label">
Email Address
</label>

<div class="input-box">

<input
type="email"
name="email"
placeholder="Enter your email"
required
>

</div>

</div>

<div class="form-group">

<label class="label">
Password
</label>

<div class="input-box">

<input
type="password"
id="password"
name="password"
placeholder="Enter your password"
required
>

<span
class="eye-btn"
onclick="togglePassword('password',this)"
>
👁️
</span>

</div>

</div>

<button
type="submit"
name="login"
class="login-btn"
>
Login to Dashboard
</button>

</form>

<div class="extra">
Don't have an account?
<a href="register.php">
Create Account
</a>
</div>

</div>

</div>

<script>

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

</script>

</body>
</html>