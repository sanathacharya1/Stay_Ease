<?php
session_start();

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

include("../includes/db.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

/* FETCH OWNERS */
$query  = "SELECT * FROM pg_owner ORDER BY owner_id DESC";
$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Manage Owners | StayEase Admin</title>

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
radial-gradient(circle at top left,#eef2ff 0%,transparent 28%),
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
border-bottom:1px solid rgba(255,255,255,.85);
box-shadow:0 8px 30px rgba(15,23,42,.05);
}

.left-nav{
display:flex;
align-items:center;
gap:14px;
}

.back-btn{
width:42px;
height:42px;
border-radius:14px;
display:flex;
align-items:center;
justify-content:center;
text-decoration:none;
background:#fff;
color:#111827;
font-size:22px;
font-weight:800;
box-shadow:0 10px 22px rgba(0,0,0,.08);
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

.nav-actions{
display:flex;
gap:10px;
flex-wrap:wrap;
}

.nav-actions a{
text-decoration:none;
padding:11px 16px;
border-radius:14px;
font-size:14px;
font-weight:800;
color:#374151;
transition:.25s;
}

.nav-actions a:hover{
background:#eef2ff;
color:var(--accent);
}

.nav-actions .logout{
background:#111827;
color:white;
}

.nav-actions .logout:hover{
background:var(--accent);
}

/* ================= PAGE ================= */

.wrapper{
max-width:1400px;
margin:auto;
padding:34px 22px 60px;
}

/* ================= TOP HEADER ================= */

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

.stat-card{
min-width:150px;
background:rgba(255,255,255,.88);
border:1px solid #eef2f7;
padding:18px;
border-radius:20px;
box-shadow:0 12px 30px rgba(0,0,0,.05);
}

.stat-card h3{
font-size:13px;
color:var(--muted);
margin-bottom:8px;
}

.stat-card h2{
font-size:28px;
font-weight:900;
}

/* ================= SEARCH ================= */

.search-wrap{
background:rgba(255,255,255,.90);
border:1px solid #eef2f7;
border-radius:24px;
padding:18px;
margin-bottom:22px;
box-shadow:0 14px 35px rgba(0,0,0,.04);
}

.search-box{
width:100%;
padding:15px 18px;
border:1px solid var(--line);
border-radius:16px;
outline:none;
font-size:15px;
transition:.25s;
}

.search-box:focus{
border-color:var(--accent);
box-shadow:0 0 0 4px rgba(79,70,229,.08);
}

/* ================= TABLE CARD ================= */

.table-card{
background:rgba(255,255,255,.92);
border:1px solid #eef2f7;
border-radius:28px;
overflow:hidden;
box-shadow:0 20px 45px rgba(0,0,0,.05);
}

.table-head{
display:flex;
justify-content:space-between;
align-items:center;
padding:22px 24px;
border-bottom:1px solid #f1f5f9;
flex-wrap:wrap;
gap:10px;
}

.table-head h2{
font-size:22px;
font-weight:900;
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
min-width:900px;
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

/* ================= USER INFO ================= */

.owner-id{
font-weight:800;
color:var(--accent);
}

.owner-name{
font-weight:800;
font-size:15px;
margin-bottom:3px;
}

.owner-mail{
font-size:13px;
color:var(--muted);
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

.status.blocked{
background:#fef2f2;
color:#dc2626;
}

/* ================= BUTTONS ================= */

.action{
text-decoration:none;
display:inline-block;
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

.block-btn{
background:#111827;
color:white;
}

.block-btn:hover{
background:#ef4444;
transform:translateY(-2px);
}

.restore-btn{
background:#ecfdf5;
color:#047857;
}

.restore-btn:hover{
background:#10b981;
color:white;
transform:translateY(-2px);
}

/* ================= EMPTY ================= */

.empty{
padding:50px 20px;
text-align:center;
color:var(--muted);
font-size:16px;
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

.stat-card{
flex:1;
}

}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

<div class="left-nav">
<a href="dashboard.php" class="back-btn">←</a>

<div class="logo">
Stay<span>Ease</span>
</div>
</div>

<div class="nav-actions">
<a href="manage_pg.php">PG Listings</a>
<a href="messages.php">Messages</a>
<a href="../index.php">Website</a>
<a href="../logout.php" class="logout">Logout</a>
</div>

</div>

<div class="wrapper">

<!-- TOP -->
<div class="top-head">

<div class="title">
<h1>Manage Owners</h1>
<p>Review, block or restore property owners professionally.</p>
</div>

<div class="stats">

<?php
$total = mysqli_num_rows($result);

mysqli_data_seek($result,0);

$active = 0;
$blocked = 0;

while($r = mysqli_fetch_assoc($result)){
    if($r['status']=="active"){
        $active++;
    }else{
        $blocked++;
    }
}
mysqli_data_seek($result,0);
?>

<div class="stat-card">
<h3>Total Owners</h3>
<h2><?php echo $total; ?></h2>
</div>

<div class="stat-card">
<h3>Active</h3>
<h2><?php echo $active; ?></h2>
</div>

<div class="stat-card">
<h3>Blocked</h3>
<h2><?php echo $blocked; ?></h2>
</div>

</div>

</div>

<!-- SEARCH -->
<div class="search-wrap">
<input type="text" id="searchInput" class="search-box" placeholder="Search owner by name or email...">
</div>

<!-- TABLE -->
<div class="table-card">

<div class="table-head">
<div>
<h2>Owner Directory</h2>
<p>All registered PG owners</p>
</div>
</div>

<div class="table-wrap">

<table id="ownersTable">

<thead>
<tr>
<th>ID</th>
<th>Owner</th>
<th>Email</th>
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

<td class="owner-id">#<?php echo $row['owner_id']; ?></td>

<td>
<div class="owner-name"><?php echo htmlspecialchars($row['name']); ?></div>
</td>

<td>
<div class="owner-mail"><?php echo htmlspecialchars($row['email']); ?></div>
</td>

<td>

<?php if($row['status']=="active"){ ?>

<span class="status active">● Active</span>

<?php } else { ?>

<span class="status blocked">● Blocked</span>

<?php } ?>

</td>

<td>

<?php if($row['status']=="active"){ ?>

<a class="action"
href="block_owner.php?id=<?php echo $row['owner_id']; ?>"
onclick="return confirm('Block this owner?')">

<button class="btn block-btn">Block Owner</button>

</a>

<?php } else { ?>

<a class="action"
href="restore_owner.php?id=<?php echo $row['owner_id']; ?>"
onclick="return confirm('Restore this owner?')">

<button class="btn restore-btn">Restore Owner</button>

</a>

<?php } ?>

</td>

</tr>

<?php
}

}else{
?>

<tr>
<td colspan="5">
<div class="empty">No owners found.</div>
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
let rows  = document.querySelectorAll("#ownersTable tbody tr");

rows.forEach(function(row){

let text = row.innerText.toLowerCase();

row.style.display = text.includes(value) ? "" : "none";

});

});

</script>

</body>
</html>