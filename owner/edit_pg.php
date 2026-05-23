<?php
session_start();
include("owner_auth.php");

if(!isset($_SESSION['owner_id'])){
    header("Location: login.php");
    exit();
}

$owner_id = $_SESSION['owner_id'];
$pg_id = $_GET['id'] ?? 0;

/* FETCH PG */
$result = mysqli_query($conn,"
SELECT * FROM pg_listings 
WHERE pg_id='$pg_id' 
AND owner_id='$owner_id'
");

$pg = mysqli_fetch_assoc($result);

if(!$pg){
    echo "Unauthorized!";
    exit();
}

/* UPDATE PG */
if(isset($_POST['update_pg'])){

$pg_name    = mysqli_real_escape_string($conn,$_POST['pg_name']);
$location   = mysqli_real_escape_string($conn,$_POST['location']);
$address    = mysqli_real_escape_string($conn,$_POST['address']);
$price      = $_POST['price'];
$room_type  = $_POST['room_type'];
$gender     = $_POST['gender'];
$description= mysqli_real_escape_string($conn,$_POST['description']);
$facilities = mysqli_real_escape_string($conn,$_POST['facilities']);
$rooms      = $_POST['rooms'];

mysqli_query($conn,"
UPDATE pg_listings SET
pg_name='$pg_name',
location='$location',
address='$address',
price='$price',
room_type='$room_type',
gender='$gender',
description='$description',
facilities='$facilities',
available_rooms='$rooms'
WHERE pg_id='$pg_id'
AND owner_id='$owner_id'
");

$success = "PG Updated Successfully!";
}

/* UPLOAD IMAGES */
if(isset($_POST['upload_images'])){

if(!empty($_FILES['new_images']['name'][0])){

$images = $_FILES['new_images'];

for($i=0;$i<count($images['name']);$i++){

    $name = time()."_".$images['name'][$i];
    $tmp  = $images['tmp_name'][$i];

    move_uploaded_file($tmp,"../uploads/".$name);

    mysqli_query($conn,"
    INSERT INTO pg_images(pg_id,image)
    VALUES('$pg_id','$name')
    ");
}

$success = "Images Uploaded Successfully!";
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>Edit PG | StayEase</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Inter,'Segoe UI',sans-serif;
}

:root{
--bg:#f5f7fb;
--card:rgba(255,255,255,.78);
--text:#111827;
--muted:#6b7280;
--line:#e5e7eb;
--accent:#6366f1;
--accent2:#8b5cf6;
--green:#10b981;
--red:#ef4444;
}

body{
background:
radial-gradient(circle at top left,#e0e7ff 0%,transparent 30%),
radial-gradient(circle at bottom right,#dbeafe 0%,transparent 24%),
linear-gradient(180deg,#ffffff,#f8fafc);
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
padding:18px 34px;
background:rgba(255,255,255,.72);
backdrop-filter:blur(18px);
border-bottom:1px solid rgba(255,255,255,.9);
box-shadow:0 10px 35px rgba(0,0,0,.05);
flex-wrap:wrap;
gap:14px;
}

.nav-left{
display:flex;
align-items:center;
gap:14px;
}

.back-btn{
width:44px;
height:44px;
display:flex;
align-items:center;
justify-content:center;
background:white;
border-radius:14px;
text-decoration:none;
font-size:22px;
font-weight:900;
color:#111827;
box-shadow:0 10px 25px rgba(0,0,0,.08);
transition:.25s;
}

.back-btn:hover{
transform:translateY(-2px);
background:#eef2ff;
color:var(--accent);
}

.logo{
font-size:30px;
font-weight:900;
letter-spacing:-1px;
}

.logo span{
background:linear-gradient(135deg,var(--accent),var(--accent2));
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.nav-links{
display:flex;
gap:10px;
flex-wrap:wrap;
}

.nav-links a{
text-decoration:none;
padding:12px 16px;
border-radius:14px;
font-size:14px;
font-weight:800;
color:#374151;
transition:.25s;
}

.nav-links a:hover{
background:#eef2ff;
color:var(--accent);
transform:translateY(-2px);
}

/* ================= WRAPPER ================= */

.wrapper{
max-width:1450px;
margin:auto;
padding:35px 22px 70px;
}

/* ================= HERO ================= */

.hero{
margin-bottom:30px;
}

.hero h1{
font-size:54px;
font-weight:900;
line-height:1.05;
letter-spacing:-2px;
margin-bottom:14px;
}

.hero h1 span{
background:linear-gradient(135deg,var(--accent),var(--accent2));
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.hero p{
font-size:16px;
color:var(--muted);
line-height:1.8;
max-width:720px;
}

/* ================= ALERT ================= */

.alert{
padding:16px 18px;
border-radius:18px;
margin-bottom:24px;
font-weight:700;
font-size:14px;
}

.success{
background:#ecfdf5;
color:#047857;
border:1px solid #d1fae5;
}

/* ================= GRID ================= */

.main-grid{
display:grid;
grid-template-columns:1.2fr .9fr;
gap:24px;
align-items:start;
}

@media(max-width:1000px){

.main-grid{
grid-template-columns:1fr;
}

.hero h1{
font-size:38px;
}

}

/* ================= CARD ================= */

.card{
background:rgba(255,255,255,.8);
backdrop-filter:blur(18px);
border-radius:30px;
padding:28px;
border:1px solid rgba(255,255,255,.9);
box-shadow:0 18px 45px rgba(0,0,0,.05);
}

/* ================= SECTION TITLE ================= */

.section-title{
margin-bottom:24px;
}

.section-title h2{
font-size:28px;
font-weight:900;
margin-bottom:6px;
}

.section-title p{
font-size:14px;
color:var(--muted);
}

/* ================= FORM ================= */

.form-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}

.full{
grid-column:1/-1;
}

@media(max-width:768px){

.form-grid{
grid-template-columns:1fr;
}

}

label{
display:block;
font-size:14px;
font-weight:800;
margin-bottom:10px;
color:#111827;
}

input,
select,
textarea{
width:100%;
padding:15px 16px;
border-radius:18px;
border:1px solid var(--line);
outline:none;
font-size:14px;
background:white;
transition:.25s;
}

input:focus,
select:focus,
textarea:focus{
border-color:var(--accent);
box-shadow:0 0 0 5px rgba(99,102,241,.08);
}

textarea{
resize:none;
height:120px;
}

/* ================= BUTTON ================= */

.save-btn{
width:100%;
padding:16px;
border:none;
border-radius:18px;
margin-top:10px;
background:linear-gradient(135deg,var(--accent),var(--accent2));
color:white;
font-size:15px;
font-weight:800;
cursor:pointer;
transition:.3s;
box-shadow:0 18px 40px rgba(99,102,241,.25);
}

.save-btn:hover{
transform:translateY(-3px);
}

/* ================= IMAGE GRID ================= */

.image-grid{
display:grid;
grid-template-columns:repeat(auto-fill,minmax(180px,1fr));
gap:18px;
}

.image-card{
background:white;
border-radius:24px;
overflow:hidden;
border:1px solid #eef2f7;
box-shadow:0 10px 30px rgba(0,0,0,.04);
transition:.25s;
}

.image-card:hover{
transform:translateY(-4px);
}

.image-card img{
width:100%;
height:180px;
object-fit:cover;
display:block;
}

.image-content{
padding:14px;
}

.delete-btn{
display:block;
width:100%;
text-align:center;
padding:12px;
border-radius:14px;
text-decoration:none;
background:#fef2f2;
color:#dc2626;
font-size:13px;
font-weight:800;
transition:.25s;
}

.delete-btn:hover{
background:#ef4444;
color:white;
}

/* ================= UPLOAD BOX ================= */

.upload-box{
border:2px dashed #c7d2fe;
padding:30px;
border-radius:24px;
text-align:center;
background:#fafcff;
transition:.25s;
}

.upload-box:hover{
background:#f5f7ff;
}

.upload-box h3{
font-size:22px;
font-weight:900;
margin-bottom:10px;
}

.upload-box p{
font-size:14px;
color:var(--muted);
margin-bottom:20px;
}

.file-input{
padding:14px;
background:white;
border-radius:16px;
border:1px solid var(--line);
margin-bottom:18px;
}

.upload-btn{
width:100%;
padding:15px;
border:none;
border-radius:16px;
background:#111827;
color:white;
font-size:14px;
font-weight:800;
cursor:pointer;
transition:.25s;
}

.upload-btn:hover{
background:var(--accent);
transform:translateY(-2px);
}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

<div class="nav-left">

<a href="manage_pg.php" class="back-btn">
←
</a>

<div class="logo">
Stay<span>Ease</span>
</div>

</div>

<div class="nav-links">
<a href="dashboard.php">Dashboard</a>
<a href="add_pg.php">Add PG</a>
<a href="manage_pg.php">Manage PG</a>
<a href="../logout.php">Logout</a>
</div>

</div>

<div class="wrapper">

<!-- HERO -->
<div class="hero">

<h1>Edit Your <span>PG Listing</span></h1>

<p>
Update your PG information, manage facilities, upload property images and keep your listing attractive for students and tenants.
</p>

</div>

<?php if(isset($success)){ ?>

<div class="alert success">
✅ <?php echo $success; ?>
</div>

<?php } ?>

<div class="main-grid">

<!-- LEFT SIDE -->
<div class="card">

<div class="section-title">
<h2>Property Information</h2>
<p>Edit and manage your PG details professionally.</p>
</div>

<form method="POST">

<div class="form-grid">

<div>
<label>PG Name</label>
<input 
type="text" 
name="pg_name"
value="<?php echo htmlspecialchars($pg['pg_name']); ?>"
required
>
</div>

<div>
<label>Location</label>
<input 
type="text"
name="location"
value="<?php echo htmlspecialchars($pg['location']); ?>"
required
>
</div>

<div class="full">
<label>Full Address</label>
<input 
type="text"
name="address"
value="<?php echo htmlspecialchars($pg['address']); ?>"
required
>
</div>

<div>
<label>Monthly Price</label>
<input 
type="number"
name="price"
value="<?php echo $pg['price']; ?>"
required
>
</div>

<div>
<label>Available Rooms</label>
<input 
type="number"
name="rooms"
value="<?php echo $pg['available_rooms']; ?>"
required
>
</div>

<div>
<label>Room Type</label>

<select name="room_type">

<option <?php if($pg['room_type']=="Single") echo "selected"; ?>>
Single
</option>

<option <?php if($pg['room_type']=="Double") echo "selected"; ?>>
Double
</option>

<option <?php if($pg['room_type']=="Triple") echo "selected"; ?>>
Triple
</option>

</select>

</div>

<div>
<label>Gender Preference</label>

<select name="gender">

<option <?php if($pg['gender']=="Male") echo "selected"; ?>>
Male
</option>

<option <?php if($pg['gender']=="Female") echo "selected"; ?>>
Female
</option>

<option <?php if($pg['gender']=="Unisex") echo "selected"; ?>>
Unisex
</option>

</select>

</div>

<div class="full">
<label>Description</label>

<textarea name="description"><?php echo htmlspecialchars($pg['description']); ?></textarea>
</div>

<div class="full">
<label>Facilities</label>

<textarea name="facilities"><?php echo htmlspecialchars($pg['facilities']); ?></textarea>
</div>

<div class="full">
<button class="save-btn" name="update_pg">
💾 Save Changes
</button>
</div>

</div>

</form>

</div>

<!-- RIGHT SIDE -->
<div style="display:flex;flex-direction:column;gap:24px;">

<!-- IMAGES -->
<div class="card">

<div class="section-title">
<h2>Current Images</h2>
<p>Manage and delete uploaded PG images.</p>
</div>

<div class="image-grid">

<?php
$imgs = mysqli_query($conn,"
SELECT * FROM pg_images 
WHERE pg_id='$pg_id'
");

while($img = mysqli_fetch_assoc($imgs)){
?>

<div class="image-card">

<img src="../uploads/<?php echo $img['image']; ?>">

<div class="image-content">

<a 
class="delete-btn"
href="delete_image.php?id=<?php echo $img['id']; ?>"
onclick="return confirm('Delete this image?')"
>
Delete Image
</a>

</div>

</div>

<?php } ?>

</div>

</div>

<!-- UPLOAD -->
<div class="card">

<div class="upload-box">

<h3>📸 Upload New Images</h3>

<p>
Add more attractive images to improve your PG listing.
</p>

<form method="POST" enctype="multipart/form-data">

<input 
type="file"
name="new_images[]"
multiple
required
class="file-input"
>

<button class="upload-btn" name="upload_images">
Upload Images
</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>