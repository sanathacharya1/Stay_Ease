<?php
session_start();

/* =========================
   SUCCESS MESSAGE
========================= */

if(!isset($_SESSION['payment_success'])){
    header("Location: index.php");
    exit();
}

$message = $_SESSION['payment_success'];

/* CLEAR SESSION MESSAGE */
unset($_SESSION['payment_success']);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Payment Successful | StayEase</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Inter,Segoe UI,sans-serif;
}

body{
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:
radial-gradient(circle at top left,#dbeafe,#ffffff 40%),
radial-gradient(circle at bottom right,#ede9fe,#ffffff 40%);
padding:20px;
overflow:hidden;
}

.card{
width:100%;
max-width:500px;
background:rgba(255,255,255,.88);
backdrop-filter:blur(20px);
border:1px solid rgba(255,255,255,.9);
padding:45px 35px;
border-radius:36px;
text-align:center;
box-shadow:0 25px 70px rgba(15,23,42,.10);
animation:fadeUp .5s ease;
}

@keyframes fadeUp{
from{
opacity:0;
transform:translateY(20px);
}
to{
opacity:1;
transform:translateY(0);
}
}

.logo{
font-size:34px;
font-weight:900;
margin-bottom:20px;
}

.logo span{
background:linear-gradient(135deg,#6366f1,#8b5cf6);
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.icon{
width:120px;
height:120px;
margin:auto;
border-radius:50%;
background:linear-gradient(135deg,#10b981,#059669);
display:flex;
justify-content:center;
align-items:center;
font-size:60px;
color:white;
box-shadow:0 20px 50px rgba(16,185,129,.25);
margin-bottom:25px;
animation:pop .5s ease;
}

@keyframes pop{
0%{
transform:scale(.5);
opacity:0;
}
100%{
transform:scale(1);
opacity:1;
}
}

h1{
font-size:36px;
font-weight:900;
color:#111827;
margin-bottom:12px;
}

p{
font-size:15px;
line-height:1.8;
color:#6b7280;
margin-bottom:28px;
}

.loader{
width:100%;
height:8px;
background:#eef2ff;
border-radius:999px;
overflow:hidden;
}

.loader span{
display:block;
height:100%;
width:0%;
background:linear-gradient(135deg,#4f46e5,#7c3aed);
animation:load 3s linear forwards;
border-radius:999px;
}

@keyframes load{
from{
width:0%;
}
to{
width:100%;
}
}

.redirect{
margin-top:16px;
font-size:14px;
font-weight:700;
color:#6366f1;
}

</style>

</head>

<body>

<div class="card">

<div class="logo">
Stay<span>Ease</span>
</div>

<div class="icon">
✓
</div>

<h1>Payment Successful</h1>

<p>
<?php echo htmlspecialchars($message); ?>
</p>

<div class="loader">
<span></span>
</div>

<div class="redirect">
Redirecting to homepage...
</div>

</div>

<script>

/* =========================
   SUCCESS POPUP
========================= */

window.onload = function(){

    alert("✅ Payment completed successfully!");

    setTimeout(function(){

        window.location.href = "index.php";

    },3000);

};

</script>

</body>
</html>