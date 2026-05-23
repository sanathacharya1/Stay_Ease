<?php
session_start();
include("../includes/db.php");

/* ADMIN CHECK */
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* MARK AS RESOLVED */
if(isset($_GET['solve'])){

    $id = intval($_GET['solve']);

    mysqli_query($conn,"
    UPDATE admin_messages
    SET status='resolved',
    resolved_at=NOW()
    WHERE id='$id'
    ");

    header("Location: messages.php");
    exit();
}

/* FETCH MESSAGES */
$query = "
SELECT *
FROM admin_messages
ORDER BY created_at DESC
";

$result = mysqli_query($conn,$query);

/* COUNTS */
$pending = mysqli_num_rows(mysqli_query($conn,"
SELECT id FROM admin_messages
WHERE status='pending'
"));

$resolved = mysqli_num_rows(mysqli_query($conn,"
SELECT id FROM admin_messages
WHERE status='resolved'
"));

$total = $pending + $resolved;
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Support Inbox | StayEase Admin</title>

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
--text:#111827;
--muted:#6b7280;
--line:#e5e7eb;
--green:#10b981;
--greenbg:#ecfdf5;
--yellow:#f59e0b;
--yellowbg:#fffbeb;
}

body{
background:
radial-gradient(circle at top left,#dbeafe 0%,transparent 30%),
radial-gradient(circle at bottom right,#ede9fe 0%,transparent 30%),
linear-gradient(180deg,#f8fafc,#ffffff);
min-height:100vh;
color:var(--text);
overflow-x:hidden;
}

/* NAVBAR */

.navbar{
position:sticky;
top:0;
z-index:999;
display:flex;
justify-content:space-between;
align-items:center;
padding:18px 34px;
background:rgba(15,23,42,0.82);
backdrop-filter:blur(18px);
border-bottom:1px solid rgba(255,255,255,0.08);
}

.brand{
display:flex;
align-items:center;
gap:14px;
}

.logo-box{
width:50px;
height:50px;
border-radius:16px;
background:linear-gradient(135deg,var(--primary),var(--primary2));
display:flex;
align-items:center;
justify-content:center;
font-size:20px;
font-weight:800;
color:white;
box-shadow:0 12px 28px rgba(99,102,241,0.35);
}

.logo{
font-size:28px;
font-weight:900;
color:white;
}

.logo span{
color:#a5b4fc;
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
color:white;
background:rgba(255,255,255,0.08);
transition:.25s;
}

.nav-links a:hover{
transform:translateY(-2px);
background:rgba(255,255,255,0.15);
}

.active{
background:linear-gradient(135deg,var(--primary),var(--primary2)) !important;
}

/* WRAPPER */

.wrapper{
max-width:1450px;
margin:auto;
padding:40px 24px 80px;
}

/* HERO */

.hero{
display:flex;
justify-content:space-between;
align-items:center;
gap:20px;
flex-wrap:wrap;
margin-bottom:35px;
}

.hero h1{
font-size:56px;
font-weight:900;
letter-spacing:-2px;
line-height:1.05;
margin-bottom:12px;
}

.hero h1 span{
background:linear-gradient(135deg,var(--primary),var(--primary2));
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.hero p{
font-size:16px;
color:var(--muted);
max-width:700px;
line-height:1.8;
}

/* STATS */

.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
margin-bottom:30px;
}

.stat{
background:rgba(255,255,255,0.8);
backdrop-filter:blur(18px);
border-radius:28px;
padding:24px;
border:1px solid rgba(255,255,255,0.9);
box-shadow:0 20px 45px rgba(0,0,0,0.06);
}

.stat-label{
font-size:14px;
font-weight:700;
color:var(--muted);
margin-bottom:10px;
}

.stat-value{
font-size:42px;
font-weight:900;
}

.pending{
color:#d97706;
}

.resolved{
color:#059669;
}

.total{
color:var(--primary);
}

/* SEARCH */

.search-box{
margin-bottom:28px;
}

.search-box input{
width:100%;
padding:18px 22px;
border-radius:22px;
border:1px solid #e5e7eb;
background:white;
font-size:15px;
outline:none;
transition:.25s;
box-shadow:0 10px 30px rgba(0,0,0,0.04);
}

.search-box input:focus{
border-color:var(--primary);
box-shadow:0 0 0 5px rgba(99,102,241,0.08);
}

/* GRID */

.grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(380px,1fr));
gap:26px;
}

/* CARD */

.card{
background:rgba(255,255,255,0.82);
backdrop-filter:blur(18px);
border-radius:30px;
padding:28px;
position:relative;
overflow:hidden;
border:1px solid rgba(255,255,255,0.9);
box-shadow:0 20px 50px rgba(15,23,42,0.06);
transition:.35s;
}

.card:hover{
transform:translateY(-6px);
box-shadow:0 28px 60px rgba(15,23,42,0.1);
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

/* TOP */

.top{
display:flex;
justify-content:space-between;
gap:12px;
margin-bottom:20px;
}

.user{
display:flex;
gap:14px;
}

.avatar{
width:56px;
height:56px;
border-radius:18px;
background:linear-gradient(135deg,var(--primary),var(--primary2));
display:flex;
align-items:center;
justify-content:center;
font-size:22px;
font-weight:800;
color:white;
}

.user-info h3{
font-size:18px;
font-weight:800;
margin-bottom:6px;
}

.email{
font-size:14px;
color:var(--muted);
}

/* BADGES */

.badge{
padding:8px 14px;
border-radius:999px;
font-size:12px;
font-weight:800;
height:fit-content;
}

.pending-badge{
background:var(--yellowbg);
color:#b45309;
border:1px solid #fde68a;
}

.resolved-badge{
background:var(--greenbg);
color:#047857;
border:1px solid #bbf7d0;
}

/* MESSAGE */

.message-box{
background:#f8fafc;
border:1px solid #e5e7eb;
padding:18px;
border-radius:20px;
line-height:1.8;
font-size:15px;
color:#374151;
margin-bottom:20px;
}

/* FOOTER */

.footer{
display:flex;
justify-content:space-between;
align-items:center;
gap:15px;
flex-wrap:wrap;
}

.time{
font-size:13px;
color:#6b7280;
font-weight:600;
}

/* BUTTON */

.solve-btn{
text-decoration:none;
padding:13px 18px;
border-radius:16px;
background:linear-gradient(135deg,var(--green),#059669);
color:white;
font-size:14px;
font-weight:800;
transition:.25s;
box-shadow:0 12px 24px rgba(16,185,129,0.2);
}

.solve-btn:hover{
transform:translateY(-2px);
}

/* EMPTY */

.empty{
text-align:center;
padding:100px 20px;
}

.empty-icon{
font-size:70px;
margin-bottom:18px;
}

.empty h2{
font-size:34px;
margin-bottom:10px;
}

.empty p{
color:var(--muted);
}

/* MOBILE */

@media(max-width:768px){

.navbar{
padding:16px;
flex-direction:column;
gap:14px;
}

.hero h1{
font-size:40px;
}

.wrapper{
padding:28px 16px 60px;
}

.grid{
grid-template-columns:1fr;
}

.card{
padding:22px;
}

}

</style>

</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

<div class="brand">

<div class="logo-box">
🛡
</div>

<div class="logo">
Stay<span>Ease</span>
</div>

</div>

<div class="nav-links">

<a href="dashboard.php">Dashboard</a>

<a href="manage_pg.php">PGs</a>

<a href="manage_owners.php">Owners</a>

<a href="messages.php" class="active">Messages</a>

<a href="logout.php">Logout</a>

</div>

</div>

<!-- WRAPPER -->

<div class="wrapper">

<!-- HERO -->

<div class="hero">

<div>

<h1>Support <span>Inbox</span></h1>

<p>
Manage all user-reported issues from one modern admin dashboard. Track pending problems and mark issues as resolved instantly.
</p>

</div>

</div>

<!-- STATS -->

<div class="stats">

<div class="stat">
<div class="stat-label">Total Messages</div>
<div class="stat-value total"><?php echo $total; ?></div>
</div>

<div class="stat">
<div class="stat-label">Pending Issues</div>
<div class="stat-value pending"><?php echo $pending; ?></div>
</div>

<div class="stat">
<div class="stat-label">Resolved Issues</div>
<div class="stat-value resolved"><?php echo $resolved; ?></div>
</div>

</div>

<!-- SEARCH -->

<div class="search-box">

<input
type="text"
id="searchInput"
placeholder="Search by user name, email or message..."
>

</div>

<?php if(mysqli_num_rows($result) > 0){ ?>

<div class="grid" id="messageGrid">

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<div class="card searchItem">

<div class="top">

<div class="user">

<div class="avatar">
<?php echo strtoupper(substr($row['name'],0,1)); ?>
</div>

<div class="user-info">

<h3>
<?php echo htmlspecialchars($row['name']); ?>
</h3>

<div class="email">
<?php echo htmlspecialchars($row['email']); ?>
</div>

</div>

</div>

<div class="badge <?php echo $row['status']=='resolved' ? 'resolved-badge' : 'pending-badge'; ?>">

<?php echo $row['status']=='resolved' ? '✔ Resolved' : '⏳ Pending'; ?>

</div>

</div>

<div class="message-box">

<?php echo nl2br(htmlspecialchars($row['message'])); ?>

</div>

<div class="footer">

<div class="time">

🕒 <?php echo date("d M Y • h:i A", strtotime($row['created_at'])); ?>

</div>

<?php if($row['status'] == 'pending'){ ?>

<a
href="?solve=<?php echo $row['id']; ?>"
class="solve-btn"
onclick="return confirm('Mark this issue as solved?')"
>
Problem Solved
</a>

<?php } ?>

</div>

</div>

<?php } ?>

</div>

<?php } else { ?>

<div class="empty">

<div class="empty-icon">📭</div>

<h2>No Messages Yet</h2>

<p>User support requests will appear here.</p>

</div>

<?php } ?>

</div>

<script>

/* SEARCH FILTER */

const searchInput = document.getElementById("searchInput");

searchInput.addEventListener("keyup", function(){

let value = this.value.toLowerCase();

document.querySelectorAll(".searchItem").forEach(card => {

card.style.display =
card.innerText.toLowerCase().includes(value)
? "block"
: "none";

});

});

</script>

</body>
</html>