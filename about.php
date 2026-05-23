<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>About Us | StayEase</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
background:#f5f7fb;
color:#111827;
overflow-x:hidden;
}

/* NAVBAR */

.navbar{
position:fixed;
top:0;
left:0;
width:100%;
padding:18px 70px;
display:flex;
justify-content:space-between;
align-items:center;
background:rgba(255,255,255,0.85);
backdrop-filter:blur(14px);
box-shadow:0 8px 30px rgba(0,0,0,0.05);
z-index:999;
}

.logo{
display:flex;
align-items:center;
gap:12px;
}

.logo img{
width:50px;
height:50px;
border-radius:50%;
object-fit:cover;
}

.brand{
font-size:28px;
font-weight:800;
background:linear-gradient(135deg,#2563eb,#06b6d4);
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.nav-links{
display:flex;
gap:28px;
}

.nav-links a{
text-decoration:none;
font-weight:600;
color:#374151;
transition:.3s;
}

.nav-links a:hover{
color:#2563eb;
}

/* HERO */

.hero{
padding:170px 70px 100px;
display:grid;
grid-template-columns:1fr 1fr;
gap:60px;
align-items:center;
background:
linear-gradient(to right,#eef4ff,#ffffff);
}

.hero h1{
font-size:72px;
line-height:1.1;
font-weight:800;
margin-bottom:25px;
}

.hero h1 span{
background:linear-gradient(135deg,#2563eb,#06b6d4);
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.hero p{
font-size:18px;
line-height:1.9;
color:#64748b;
margin-bottom:30px;
}

.hero-btn{
display:inline-block;
padding:16px 28px;
border-radius:18px;
background:linear-gradient(135deg,#2563eb,#06b6d4);
color:white;
font-weight:700;
text-decoration:none;
box-shadow:0 12px 30px rgba(37,99,235,0.25);
}

.hero img{
width:100%;
height:650px;
object-fit:cover;
border-radius:35px;
box-shadow:0 20px 50px rgba(0,0,0,0.1);
}

/* SECTION */

.section{
padding:90px 70px;
}

.section-title{
text-align:center;
font-size:48px;
font-weight:800;
margin-bottom:18px;
}

.section-sub{
text-align:center;
max-width:800px;
margin:auto;
line-height:1.9;
color:#64748b;
margin-bottom:60px;
}

/* CARDS */

.grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
gap:30px;
}

.card{
background:white;
padding:35px;
border-radius:30px;
box-shadow:0 15px 40px rgba(0,0,0,0.06);
transition:.3s;
}

.card:hover{
transform:translateY(-8px);
}

.card h3{
font-size:28px;
margin-bottom:15px;
}

.card p{
line-height:1.9;
color:#64748b;
}

/* TIMELINE */

.timeline{
display:grid;
gap:25px;
max-width:900px;
margin:auto;
}

.timeline-box{
background:white;
padding:30px;
border-radius:28px;
box-shadow:0 12px 30px rgba(0,0,0,0.05);
display:flex;
gap:25px;
align-items:center;
}

.year{
min-width:120px;
font-size:32px;
font-weight:800;
color:#2563eb;
}

.timeline-box p{
line-height:1.8;
color:#64748b;
}

/* TEAM */

.team-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:30px;
}

.member{
background:white;
padding:30px;
border-radius:28px;
text-align:center;
box-shadow:0 15px 35px rgba(0,0,0,0.06);
}

.member img{
width:120px;
height:120px;
border-radius:50%;
object-fit:cover;
margin-bottom:18px;
}

.member h3{
margin-bottom:10px;
}

.member span{
color:#64748b;
}

/* FOOTER */

.footer{
background:#0f172a;
padding:80px 70px 30px;
color:white;
}

.footer-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:35px;
margin-bottom:40px;
}

.footer p,
.footer a{
color:#cbd5e1;
line-height:2;
text-decoration:none;
}

.footer-bottom{
text-align:center;
padding-top:20px;
border-top:1px solid rgba(255,255,255,0.08);
color:#94a3b8;
}

/* MOBILE */

@media(max-width:1000px){

.hero{
grid-template-columns:1fr;
}

.hero h1{
font-size:52px;
}

}

@media(max-width:768px){

.navbar{
padding:18px 20px;
flex-direction:column;
gap:15px;
}

.hero,
.section,
.footer{
padding-left:20px;
padding-right:20px;
}

.hero{
padding-top:170px;
}

.hero h1{
font-size:40px;
}

.section-title{
font-size:34px;
}

.timeline-box{
flex-direction:column;
align-items:flex-start;
}

}

</style>
</head>

<body>

<div class="navbar">

<div class="logo">
<img src="images/logo.jpeg">
<div class="brand">StayEase</div>
</div>

<div class="nav-links">
<a href="index.php">Home</a>
<a href="search.php">Browse PGs</a>
<a href="about.php">About</a>
<a href="contact.php">Contact</a>
</div>

</div>

<section class="hero">

<div>

<h1>
Redefining <span>PG Living</span>
Across India
</h1>

<p>
StayEase is a premium PG booking platform helping students and professionals discover trusted accommodations with modern amenities, transparent pricing and smooth booking experiences.
</p>

<a href="search.php" class="hero-btn">
Explore Properties
</a>

</div>

<div>
<img src="images/about.jpg">
</div>

</section>

<section class="section">

<div class="section-title">
Our Mission
</div>

<div class="section-sub">
We aim to simplify PG booking by combining trust, technology and premium user experience into one modern platform.
</div>

<div class="grid">

<div class="card">
<h3>Verified Properties</h3>
<p>
Every property goes through quality and safety checks before appearing on StayEase.
</p>
</div>

<div class="card">
<h3>Smart Experience</h3>
<p>
Advanced search filters, smooth booking and real-time communication make finding PGs effortless.
</p>
</div>

<div class="card">
<h3>Affordable Living</h3>
<p>
From budget-friendly rooms to luxury stays, users can find spaces matching every lifestyle.
</p>
</div>

</div>

</section>

<section class="section">

<div class="section-title">
Our Journey
</div>

<div class="section-sub">
The story behind how StayEase became a modern PG booking platform.
</div>

<div class="timeline">

<div class="timeline-box">
<div class="year">2024</div>
<p>Started as a college project focused on solving PG search problems.</p>
</div>

<div class="timeline-box">
<div class="year">2025</div>
<p>Expanded with verified listings, booking system and messaging features.</p>
</div>

<div class="timeline-box">
<div class="year">2026</div>
<p>Transformed into a premium responsive platform with modern UI and smart features.</p>
</div>

</div>

</section>

<section class="section">

<div class="section-title">
Meet The Team
</div>

<div class="section-sub">
Passionate developers and designers building the future of PG booking.
</div>

<div class="team-grid">

<div class="member">
<img src="images/team1.jpg">
<h3>Sanath Garde</h3>
<span>Founder & Developer</span>
</div>

<div class="member">
<img src="images/team2.jpg">
<h3>Rahul Verma</h3>
<span>UI/UX Designer</span>
</div>

<div class="member">
<img src="images/team3.jpg">
<h3>Ananya Rao</h3>
<span>Customer Experience</span>
</div>

</div>

</section>

<footer class="footer">

<div class="footer-grid">

<div>
<h2>StayEase</h2>
<p>
Premium PG booking platform for modern living.
</p>
</div>

<div>
<h3>Quick Links</h3>
<a href="index.php">Home</a>
<a href="search.php">Browse PGs</a>
<a href="contact.php">Contact</a>
</div>

<div>
<h3>Support</h3>
<p>Email : support@stayease.com</p>
<p>Phone : +91 9876543210</p>
</div>

</div>

<div class="footer-bottom">
© 2026 StayEase. All Rights Reserved.
</div>

</footer>

</body>
</html>