<?php
session_start();
include("owner_auth.php");

if(!isset($_SESSION['owner_id'])){
    header("Location: login.php");
    exit();
}

$owner_id = $_SESSION['owner_id'];

/* DELETE PG */
if(isset($_GET['delete'])){

    $pg_id = $_GET['delete'];

    mysqli_query($conn,"
    DELETE FROM pg_listings
    WHERE pg_id='$pg_id'
    AND owner_id='$owner_id'
    ");

    mysqli_query($conn,"
    DELETE FROM pg_images
    WHERE pg_id='$pg_id'
    ");

    header("Location: manage_pg.php");
    exit();
}

/* TOTAL PG */
$total_query = mysqli_query($conn,"
SELECT COUNT(*) as total
FROM pg_listings
WHERE owner_id='$owner_id'
");

$total_data = mysqli_fetch_assoc($total_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>Manage PG | StayEase</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Inter',sans-serif;
}

:root{
--bg:#f4f7ff;
--white:#ffffff;
--text:#111827;
--muted:#6b7280;
--line:#e5e7eb;
--primary:#6366f1;
--primary2:#8b5cf6;
--green:#10b981;
--red:#ef4444;
}

body{
background:
radial-gradient(circle at top left,#dbeafe 0%,transparent 30%),
radial-gradient(circle at bottom right,#ede9fe 0%,transparent 25%),
linear-gradient(to bottom,#ffffff,#f8fafc);
min-height:100vh;
overflow-x:hidden;
color:var(--text);
}

/* ================= NAVBAR ================= */

.navbar{
position:sticky;
top:0;
z-index:1000;
display:flex;
justify-content:space-between;
align-items:center;
padding:18px 35px;
background:rgba(255,255,255,0.75);
backdrop-filter:blur(18px);
border-bottom:1px solid rgba(255,255,255,0.7);
box-shadow:0 10px 30px rgba(0,0,0,0.04);
flex-wrap:wrap;
gap:15px;
}

.nav-left{
display:flex;
align-items:center;
gap:15px;
}

.back-btn{
width:45px;
height:45px;
display:flex;
align-items:center;
justify-content:center;
background:white;
border-radius:14px;
text-decoration:none;
font-size:22px;
font-weight:900;
color:#111827;
box-shadow:0 8px 18px rgba(0,0,0,0.06);
transition:0.3s;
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
gap:12px;
flex-wrap:wrap;
}

.nav-links a{
text-decoration:none;
padding:12px 18px;
border-radius:14px;
font-size:14px;
font-weight:700;
color:#374151;
transition:0.3s;
}

.nav-links a:hover{
background:#eef2ff;
color:var(--primary);
transform:translateY(-2px);
}

.logout{
background:#111827;
color:white !important;
}

.logout:hover{
background:var(--primary) !important;
}

/* ================= WRAPPER ================= */

.wrapper{
max-width:1450px;
margin:auto;
padding:40px 22px 70px;
}

/* ================= HERO ================= */

.hero{
margin-bottom:30px;
}

.hero h1{
font-size:55px;
font-weight:900;
line-height:1.05;
letter-spacing:-2px;
margin-bottom:15px;
}

.hero h1 span{
background:linear-gradient(135deg,var(--primary),var(--primary2));
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.hero p{
font-size:16px;
line-height:1.8;
color:var(--muted);
max-width:760px;
}

/* ================= STATS ================= */

.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
gap:22px;
margin-bottom:35px;
}

.stat-card{
background:rgba(255,255,255,0.75);
backdrop-filter:blur(18px);
border-radius:30px;
padding:28px;
position:relative;
overflow:hidden;
border:1px solid rgba(255,255,255,0.9);
box-shadow:0 18px 40px rgba(0,0,0,0.05);
transition:0.3s;
}

.stat-card:hover{
transform:translateY(-5px);
box-shadow:0 25px 60px rgba(0,0,0,0.08);
}

.stat-card::before{
content:'';
position:absolute;
width:180px;
height:180px;
background:linear-gradient(135deg,#6366f115,#8b5cf615);
border-radius:50%;
top:-70px;
right:-70px;
}

.stat-icon{
font-size:35px;
margin-bottom:12px;
}

.stat-card h3{
font-size:14px;
color:var(--muted);
margin-bottom:10px;
}

.stat-card h2{
font-size:40px;
font-weight:900;
}

/* ================= TABLE CARD ================= */

.table-card{
background:rgba(255,255,255,0.8);
backdrop-filter:blur(18px);
border-radius:35px;
padding:30px;
border:1px solid rgba(255,255,255,0.9);
box-shadow:0 18px 45px rgba(0,0,0,0.05);
overflow:hidden;
}

.table-head{
display:flex;
justify-content:space-between;
align-items:center;
flex-wrap:wrap;
gap:18px;
margin-bottom:25px;
}

.table-head h2{
font-size:34px;
font-weight:900;
}

.table-head p{
font-size:14px;
color:var(--muted);
margin-top:5px;
}

/* SEARCH */

.search-box{
padding:14px 18px;
border-radius:16px;
border:1px solid var(--line);
outline:none;
min-width:270px;
font-size:14px;
transition:0.3s;
background:white;
}

.search-box:focus{
border-color:var(--primary);
box-shadow:0 0 0 5px rgba(99,102,241,0.08);
}

/* ================= TABLE ================= */

.table-wrap{
overflow-x:auto;
}

table{
width:100%;
border-collapse:collapse;
min-width:1100px;
}

th{
padding:18px;
text-align:left;
font-size:13px;
text-transform:uppercase;
letter-spacing:0.5px;
color:#6b7280;
background:#fafafa;
border-bottom:1px solid #eef2f7;
}

td{
padding:20px 18px;
border-bottom:1px solid #f1f5f9;
vertical-align:middle;
font-size:14px;
}

tbody tr{
transition:0.3s;
}

tbody tr:hover{
background:#fafcff;
}

/* ================= IMAGE ================= */

.pg-img{
width:95px;
height:75px;
object-fit:cover;
border-radius:18px;
box-shadow:0 10px 20px rgba(0,0,0,0.08);
border:3px solid white;
}

/* ================= DETAILS ================= */

.pg-name{
font-size:16px;
font-weight:800;
margin-bottom:5px;
}

.pg-sub{
font-size:13px;
color:var(--muted);
}

.price{
font-size:16px;
font-weight:900;
color:var(--primary);
}

.room-badge{
display:inline-flex;
align-items:center;
padding:10px 15px;
border-radius:999px;
background:#eef2ff;
color:var(--primary);
font-size:13px;
font-weight:800;
}

/* ================= ACTIONS ================= */

.actions{
display:flex;
gap:10px;
flex-wrap:wrap;
}

.btn{
text-decoration:none;
padding:11px 16px;
border-radius:14px;
font-size:13px;
font-weight:800;
transition:0.3s;
display:inline-block;
}

.edit-btn{
background:#ecfdf5;
color:#047857;
}

.edit-btn:hover{
background:var(--green);
color:white;
transform:translateY(-2px);
}

.delete-btn{
background:#fef2f2;
color:#dc2626;
}

.delete-btn:hover{
background:var(--red);
color:white;
transform:translateY(-2px);
}

/* ================= EMPTY ================= */

.empty{
padding:80px 20px;
text-align:center;
}

.empty h3{
font-size:25px;
margin-bottom:10px;
}

.empty p{
font-size:15px;
color:var(--muted);
}

/* ================= MOBILE ================= */

@media(max-width:900px){

.navbar{
padding:16px;
}

.hero h1{
font-size:40px;
}

.table-head{
flex-direction:column;
align-items:flex-start;
}

.search-box{
width:100%;
min-width:100%;
}

.stats{
grid-template-columns:1fr;
}

}

</style>
</head>

<body>

<!-- NAVBAR -->

<div class="navbar">

<div class="nav-left">

<a href="dashboard.php" class="back-btn">
←
</a>

<div class="logo">
Stay<span>Ease</span>
</div>

</div>

<div class="nav-links">
<a href="dashboard.php">Dashboard</a>
<a href="add_pg.php">+ Add PG</a>
<a href="messages.php">Messages</a>
<a href="../logout.php" class="logout">Logout</a>
</div>

</div>

<!-- WRAPPER -->

<div class="wrapper">

<!-- HERO -->

<div class="hero">

<h1>Manage Your <span>PG Listings</span></h1>

<p>
Manage all your PG properties professionally. Edit listings, update pricing, control room availability and keep your StayEase profile premium.
</p>

</div>

<!-- STATS -->

<div class="stats">

<div class="stat-card">
<div class="stat-icon">🏠</div>
<h3>Total PG Listings</h3>
<h2><?php echo $total_data['total']; ?></h2>
</div>

<div class="stat-card">
<div class="stat-icon">✨</div>
<h3>Management Status</h3>
<h2>Active</h2>
</div>

<div class="stat-card">
<div class="stat-icon">📈</div>
<h3>Platform Status</h3>
<h2>Live</h2>
</div>

</div>

<!-- TABLE -->

<div class="table-card">

<div class="table-head">

<div>
<h2>PG Directory</h2>
<p>All your PG listings in one place</p>
</div>

<input
type="text"
id="searchInput"
class="search-box"
placeholder="Search PG by name or location..."
>

</div>

<div class="table-wrap">

<table id="pgTable">

<thead>

<tr>
<th>Image</th>
<th>PG Details</th>
<th>Location</th>
<th>Price</th>
<th>Rooms</th>
<th>Actions</th>
</tr>

</thead>

<tbody>

<?php

$query = mysqli_query($conn,"
SELECT p.*,
(
SELECT image
FROM pg_images
WHERE pg_images.pg_id = p.pg_id
LIMIT 1
) as pg_image

FROM pg_listings p

WHERE p.owner_id='$owner_id'

ORDER BY p.pg_id DESC
");

if(mysqli_num_rows($query) > 0){

while($row = mysqli_fetch_assoc($query)){

$image = !empty($row['pg_image'])
? "../uploads/".$row['pg_image']
: "https://via.placeholder.com/95x75?text=No+Image";
?>

<tr>

<td>

<img
src="<?php echo $image; ?>"
class="pg-img"
onerror="this.src='https://via.placeholder.com/95x75?text=No+Image'"
>

</td>

<td>

<div class="pg-name">
<?php echo htmlspecialchars($row['pg_name']); ?>
</div>

<div class="pg-sub">
Premium PG Listing
</div>

</td>

<td>

<div class="pg-sub">
<?php echo htmlspecialchars($row['location']); ?>
</div>

</td>

<td class="price">
₹<?php echo number_format($row['price']); ?>
</td>

<td>

<span class="room-badge">
<?php echo $row['available_rooms']; ?> Rooms
</span>

</td>

<td>

<div class="actions">

<a
class="btn edit-btn"
href="edit_pg.php?id=<?php echo $row['pg_id']; ?>"
>
Edit
</a>

<a
class="btn delete-btn"
href="manage_pg.php?delete=<?php echo $row['pg_id']; ?>"
onclick="return confirm('Are you sure you want to delete this PG?')"
>
Delete
</a>

</div>

</td>

</tr>

<?php
}

}else{
?>

<tr>

<td colspan="6">

<div class="empty">

<h3>No PG Listings Found</h3>

<p>
You haven't added any PG listings yet.
</p>

</div>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<script>

/* SEARCH */

document.getElementById("searchInput").addEventListener("keyup", function(){

let value = this.value.toLowerCase();

let rows = document.querySelectorAll("#pgTable tbody tr");

rows.forEach(function(row){

let text = row.innerText.toLowerCase();

row.style.display = text.includes(value) ? "" : "none";

});

});

</script>

</body>
</html>