<?php
session_start();
include("../includes/db.php");

/* CHECK ADMIN LOGIN */
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* FETCH ALL PGs */
$query  = "SELECT * FROM pg_listings ORDER BY pg_id DESC";
$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Manage PGs | StayEase Admin</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Inter,Segoe UI,sans-serif;
}

:root{
--bg:#f8fafc;
--card:#ffffff;
--text:#111827;
--muted:#6b7280;
--line:#e5e7eb;
--primary:#111827;
--accent:#4f46e5;
--green:#10b981;
--red:#ef4444;
}

body{
background:
radial-gradient(circle at top left,#eef2ff 0%,transparent 30%),
radial-gradient(circle at bottom right,#ecfeff 0%,transparent 24%),
linear-gradient(180deg,#ffffff,#f8fafc);
color:var(--text);
min-height:100vh;
}

/* ================= NAVBAR ================= */

.navbar{
position:sticky;
top:0;
z-index:1000;
display:flex;
justify-content:space-between;
align-items:center;
padding:18px 34px;
background:rgba(255,255,255,.82);
backdrop-filter:blur(18px);
border-bottom:1px solid rgba(255,255,255,.9);
box-shadow:0 8px 28px rgba(0,0,0,.05);
}

.nav-left{
display:flex;
align-items:center;
gap:14px;
}

.back-btn{
width:42px;
height:42px;
display:flex;
align-items:center;
justify-content:center;
text-decoration:none;
border-radius:14px;
background:#fff;
color:#111827;
font-size:22px;
font-weight:900;
box-shadow:0 10px 20px rgba(0,0,0,.08);
transition:.25s;
}

.back-btn:hover{
transform:translateY(-2px);
background:#eef2ff;
color:var(--accent);
}

.logo{
font-size:28px;
font-weight:900;
letter-spacing:-1px;
}

.logo span{
color:var(--accent);
}

.nav-links{
display:flex;
gap:10px;
flex-wrap:wrap;
}

.nav-links a{
text-decoration:none;
padding:11px 16px;
border-radius:14px;
font-size:14px;
font-weight:800;
color:#374151;
transition:.25s;
}

.nav-links a:hover{
background:#eef2ff;
color:var(--accent);
}

.nav-links .logout{
background:#111827;
color:white;
}

.nav-links .logout:hover{
background:var(--accent);
}

/* ================= PAGE ================= */

.wrapper{
max-width:1450px;
margin:auto;
padding:34px 22px 60px;
}

/* ================= TOP ================= */

.top-head{
display:flex;
justify-content:space-between;
align-items:center;
gap:20px;
flex-wrap:wrap;
margin-bottom:24px;
}

.title h1{
font-size:42px;
font-weight:900;
letter-spacing:-2px;
margin-bottom:8px;
}

.title p{
font-size:15px;
color:var(--muted);
}

.stats{
display:flex;
gap:14px;
flex-wrap:wrap;
}

.stat{
min-width:160px;
background:rgba(255,255,255,.9);
border:1px solid #eef2f7;
padding:18px;
border-radius:22px;
box-shadow:0 12px 28px rgba(0,0,0,.04);
}

.stat h4{
font-size:13px;
color:var(--muted);
margin-bottom:8px;
}

.stat h2{
font-size:28px;
font-weight:900;
}

/* ================= SEARCH ================= */

.search-card{
background:rgba(255,255,255,.9);
border:1px solid #eef2f7;
padding:18px;
border-radius:24px;
margin-bottom:22px;
box-shadow:0 12px 28px rgba(0,0,0,.04);
}

.search-box{
width:100%;
padding:15px 18px;
border-radius:16px;
border:1px solid var(--line);
outline:none;
font-size:15px;
transition:.25s;
}

.search-box:focus{
border-color:var(--accent);
box-shadow:0 0 0 4px rgba(79,70,229,.08);
}

/* ================= TABLE ================= */

.table-card{
background:rgba(255,255,255,.94);
border:1px solid #eef2f7;
border-radius:28px;
overflow:hidden;
box-shadow:0 18px 45px rgba(0,0,0,.05);
}

.table-head{
padding:22px 24px;
border-bottom:1px solid #f1f5f9;
}

.table-head h2{
font-size:22px;
font-weight:900;
margin-bottom:4px;
}

.table-head p{
font-size:14px;
color:var(--muted);
}

.table-wrap{
overflow-x:auto;
}

table{
width:100%;
border-collapse:collapse;
min-width:950px;
}

th{
text-align:left;
padding:18px 22px;
font-size:13px;
letter-spacing:.5px;
text-transform:uppercase;
color:#6b7280;
background:#fafafa;
border-bottom:1px solid #eef2f7;
}

td{
padding:18px 22px;
border-bottom:1px solid #f8fafc;
font-size:15px;
vertical-align:middle;
}

tbody tr{
transition:.22s;
}

tbody tr:hover{
background:#fafcff;
}

/* ================= CELLS ================= */

.pg-id{
font-weight:900;
color:var(--accent);
}

.pg-name{
font-weight:800;
font-size:15px;
margin-bottom:4px;
}

.pg-sub{
font-size:13px;
color:var(--muted);
}

.price{
font-weight:900;
font-size:16px;
}

/* ================= STATUS ================= */

.status{
display:inline-flex;
align-items:center;
gap:8px;
padding:9px 14px;
border-radius:999px;
font-size:13px;
font-weight:800;
}

.status.active{
background:#ecfdf5;
color:#047857;
}

.status.hidden{
background:#fef2f2;
color:#dc2626;
}

/* ================= BUTTONS ================= */

.action-link{
text-decoration:none;
}

.btn{
border:none;
padding:11px 16px;
border-radius:14px;
font-size:13px;
font-weight:800;
cursor:pointer;
transition:.25s;
}

.hide-btn{
background:#111827;
color:white;
}

.hide-btn:hover{
background:#ef4444;
transform:translateY(-2px);
}

.show-btn{
background:#ecfdf5;
color:#047857;
}

.show-btn:hover{
background:#10b981;
color:white;
transform:translateY(-2px);
}

/* ================= EMPTY ================= */

.empty{
padding:55px 20px;
text-align:center;
font-size:16px;
color:var(--muted);
}

/* ================= MOBILE ================= */

@media(max-width:900px){

.navbar{
padding:16px;
flex-direction:column;
align-items:flex-start;
gap:14px;
}

.top-head{
flex-direction:column;
align-items:flex-start;
}

.title h1{
font-size:34px;
}

.stats{
width:100%;
}

.stat{
flex:1;
}

}

</style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">

<div class="nav-left">
<a href="dashboard.php" class="back-btn">←</a>

<div class="logo">
Stay<span>Ease</span>
</div>
</div>

<div class="nav-links">
<a href="manage_owners.php">Owners</a>
<a href="messages.php">Messages</a>
<a href="../index.php">Website</a>
<a href="../logout.php" class="logout">Logout</a>
</div>

</div>

<div class="wrapper">

<?php
$total = mysqli_num_rows($result);

mysqli_data_seek($result,0);

$active = 0;
$hidden = 0;

while($x = mysqli_fetch_assoc($result)){
    if($x['status']=="active"){
        $active++;
    }else{
        $hidden++;
    }
}
mysqli_data_seek($result,0);
?>

<!-- TOP -->
<div class="top-head">

<div class="title">
<h1>Manage PG Listings</h1>
<p>Control visibility, review listings and manage platform inventory.</p>
</div>

<div class="stats">

<div class="stat">
<h4>Total PGs</h4>
<h2><?php echo $total; ?></h2>
</div>

<div class="stat">
<h4>Active</h4>
<h2><?php echo $active; ?></h2>
</div>

<div class="stat">
<h4>Hidden</h4>
<h2><?php echo $hidden; ?></h2>
</div>

</div>

</div>

<!-- SEARCH -->
<div class="search-card">
<input type="text" id="searchInput" class="search-box" placeholder="Search PG by name or location...">
</div>

<!-- TABLE -->
<div class="table-card">

<div class="table-head">
<h2>PG Directory</h2>
<p>All submitted PG listings</p>
</div>

<div class="table-wrap">

<table id="pgTable">

<thead>
<tr>
<th>ID</th>
<th>PG Name</th>
<th>Location</th>
<th>Price</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){
?>

<tr>

<td class="pg-id">#<?php echo $row['pg_id']; ?></td>

<td>
<div class="pg-name"><?php echo htmlspecialchars($row['pg_name']); ?></div>
<div class="pg-sub">Property Listing</div>
</td>

<td>
<div class="pg-sub"><?php echo htmlspecialchars($row['location']); ?></div>
</td>

<td class="price">
₹<?php echo number_format($row['price']); ?>
</td>

<td>

<?php if($row['status']=="active"){ ?>

<span class="status active">● Active</span>

<?php } else { ?>

<span class="status hidden">● Hidden</span>

<?php } ?>

</td>

<td>

<?php if($row['status']=="active"){ ?>

<a class="action-link"
href="hide_pg.php?id=<?php echo $row['pg_id']; ?>"
onclick="return confirm('Hide this PG?')">

<button class="btn hide-btn">Hide PG</button>

</a>

<?php } else { ?>

<a class="action-link"
href="show_pg.php?id=<?php echo $row['pg_id']; ?>"
onclick="return confirm('Make this PG visible?')">

<button class="btn show-btn">Show PG</button>

</a>

<?php } ?>

</td>

</tr>

<?php
}

}else{
?>

<tr>
<td colspan="6">
<div class="empty">No PG listings found.</div>
</td>
</tr>

<?php } ?>

</tbody>

</table>

</div>
</div>

</div>

<script>

/* SEARCH FILTER */
document.getElementById("searchInput").addEventListener("keyup", function(){

let value = this.value.toLowerCase();
let rows  = document.querySelectorAll("#pgTable tbody tr");

rows.forEach(function(row){

let text = row.innerText.toLowerCase();

row.style.display = text.includes(value) ? "" : "none";

});

});

</script>

</body>
</html>