<?php
session_start();
include("owner_auth.php");

if(!isset($_SESSION['owner_id'])){
    header("Location: login.php");
    exit();
}

$owner_id = $_SESSION['owner_id'];

/* OWNER PG NAME */
$owner_query = mysqli_query($conn,"
SELECT pg_name 
FROM pg_owner 
WHERE owner_id='$owner_id'
");

$owner_data = mysqli_fetch_assoc($owner_query);

if(!$owner_data){
    die("Invalid owner account.");
}

$pg_name = $owner_data['pg_name'];

/* CREATE UPLOAD FOLDER */
$uploadDir = "../uploads/";

if(!is_dir($uploadDir)){
    mkdir($uploadDir,0777,true);
}

/* ADD PG */
if(isset($_POST['add_pg'])){

    $location   = mysqli_real_escape_string($conn,$_POST['location']);
    $address    = mysqli_real_escape_string($conn,$_POST['address']);
    $price      = $_POST['price'];
    $room_type  = $_POST['room_type'];
    $gender     = $_POST['gender'];
    $description= mysqli_real_escape_string($conn,$_POST['description']);
    $facilities = mysqli_real_escape_string($conn,$_POST['facilities']);
    $rooms      = $_POST['rooms'];

    if(
        empty($location) ||
        empty($address) ||
        empty($price)
    ){
        $error = "Please fill all required fields.";
    }
    else{

        $insert = mysqli_query($conn,"
        INSERT INTO pg_listings
        (
            pg_name,
            location,
            address,
            price,
            room_type,
            gender,
            description,
            facilities,
            available_rooms,
            owner_id,
            status
        )
        VALUES
        (
            '$pg_name',
            '$location',
            '$address',
            '$price',
            '$room_type',
            '$gender',
            '$description',
            '$facilities',
            '$rooms',
            '$owner_id',
            'active'
        )
        ");

        if($insert){

            $pg_id = mysqli_insert_id($conn);

            $allowed = ['jpg','jpeg','png','webp'];

            $uploadedCount = 0;

            if(isset($_FILES['images'])){

                for($i=0; $i<count($_FILES['images']['name']); $i++){

                    if(!empty($_FILES['images']['name'][$i])){

                        $file = $_FILES['images']['name'][$i];
                        $tmp  = $_FILES['images']['tmp_name'][$i];
                        $size = $_FILES['images']['size'][$i];

                        $ext = strtolower(pathinfo($file,PATHINFO_EXTENSION));

                        if(
                            in_array($ext,$allowed)
                            &&
                            $size <= 5*1024*1024
                        ){

                            $newName = uniqid().time().".".$ext;

                            $target = $uploadDir.$newName;

                            if(move_uploaded_file($tmp,$target)){

                                mysqli_query($conn,"
                                INSERT INTO pg_images(pg_id,image)
                                VALUES('$pg_id','$newName')
                                ");

                                $uploadedCount++;
                            }
                        }
                    }
                }
            }

            $success = "PG Added Successfully! $uploadedCount image(s) uploaded.";

        }else{
            $error = "Database insert failed.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">

<title>Add PG | StayEase</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Inter,'Segoe UI',sans-serif;
}

:root{
--bg:#f5f7fb;
--card:rgba(255,255,255,.82);
--text:#111827;
--muted:#6b7280;
--line:#e5e7eb;
--accent:#6366f1;
--accent2:#8b5cf6;
--dark:#111827;
--success:#10b981;
--danger:#ef4444;
}

body{
background:
radial-gradient(circle at top left,#e0e7ff 0%,transparent 30%),
radial-gradient(circle at bottom right,#dbeafe 0%,transparent 28%),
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
border-bottom:1px solid rgba(255,255,255,.85);
box-shadow:0 10px 35px rgba(0,0,0,.05);
flex-wrap:wrap;
gap:14px;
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

.back-btn{
background:var(--dark);
color:white !important;
}

.back-btn:hover{
background:var(--accent) !important;
}

/* ================= WRAPPER ================= */

.wrapper{
max-width:1250px;
margin:auto;
padding:40px 22px 80px;
}

/* ================= HERO ================= */

.hero{
display:flex;
justify-content:space-between;
align-items:center;
gap:25px;
flex-wrap:wrap;
margin-bottom:32px;
}

.hero-text h1{
font-size:52px;
font-weight:900;
line-height:1.05;
letter-spacing:-2px;
margin-bottom:14px;
}

.hero-text h1 span{
background:linear-gradient(135deg,var(--accent),var(--accent2));
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.hero-text p{
max-width:700px;
font-size:16px;
line-height:1.8;
color:var(--muted);
}

/* ================= FORM CARD ================= */

.form-card{
background:rgba(255,255,255,.80);
backdrop-filter:blur(18px);
border:1px solid rgba(255,255,255,.9);
border-radius:34px;
padding:34px;
box-shadow:0 25px 60px rgba(0,0,0,.06);
position:relative;
overflow:hidden;
}

.form-card::before{
content:'';
position:absolute;
width:260px;
height:260px;
background:linear-gradient(135deg,#6366f115,#8b5cf615);
border-radius:50%;
top:-90px;
right:-90px;
}

/* ================= ALERT ================= */

.alert{
padding:16px 18px;
border-radius:18px;
margin-bottom:22px;
font-size:14px;
font-weight:700;
}

.success{
background:#ecfdf5;
color:#047857;
border:1px solid #bbf7d0;
}

.error{
background:#fef2f2;
color:#dc2626;
border:1px solid #fecaca;
}

/* ================= GRID ================= */

.grid{
display:grid;
grid-template-columns:repeat(2,1fr);
gap:22px;
margin-bottom:20px;
}

.full{
grid-column:1/-1;
}

/* ================= INPUT ================= */

.input-group{
display:flex;
flex-direction:column;
gap:10px;
}

label{
font-size:14px;
font-weight:800;
color:#374151;
}

input,
select,
textarea{
width:100%;
padding:16px 18px;
border-radius:18px;
border:1px solid var(--line);
outline:none;
background:white;
font-size:15px;
transition:.25s;
}

input:focus,
select:focus,
textarea:focus{
border-color:var(--accent);
box-shadow:0 0 0 5px rgba(99,102,241,.08);
transform:translateY(-1px);
}

textarea{
height:130px;
resize:none;
line-height:1.7;
}

.readonly{
background:#f3f4f6;
color:#6b7280;
font-weight:700;
}

/* ================= FILE ================= */

.upload-box{
border:2px dashed #c7d2fe;
padding:28px;
border-radius:24px;
background:#fafcff;
text-align:center;
transition:.25s;
}

.upload-box:hover{
border-color:var(--accent);
background:#f5f7ff;
}

.upload-icon{
font-size:42px;
margin-bottom:10px;
}

.upload-title{
font-size:16px;
font-weight:800;
margin-bottom:8px;
}

.upload-sub{
font-size:13px;
color:var(--muted);
margin-bottom:16px;
}

input[type="file"]{
border:none;
padding:0;
background:none;
}

#preview{
display:grid;
grid-template-columns:repeat(auto-fill,minmax(130px,1fr));
gap:16px;
margin-top:24px;
}

.preview-card{
position:relative;
overflow:hidden;
border-radius:18px;
height:120px;
box-shadow:0 10px 24px rgba(0,0,0,.08);
}

.preview-card img{
width:100%;
height:100%;
object-fit:cover;
transition:.3s;
}

.preview-card:hover img{
transform:scale(1.08);
}

/* ================= BUTTON ================= */

.submit-btn{
width:100%;
padding:18px;
border:none;
border-radius:22px;
background:linear-gradient(135deg,var(--accent),var(--accent2));
color:white;
font-size:16px;
font-weight:900;
cursor:pointer;
margin-top:12px;
transition:.3s;
box-shadow:0 16px 35px rgba(99,102,241,.25);
}

.submit-btn:hover{
transform:translateY(-3px);
box-shadow:0 22px 45px rgba(99,102,241,.35);
}

/* ================= MOBILE ================= */

@media(max-width:900px){

.navbar{
padding:16px;
}

.hero-text h1{
font-size:38px;
}

.grid{
grid-template-columns:1fr;
}

.form-card{
padding:24px;
}

}

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

<div class="logo">
Stay<span>Ease</span>
</div>

<div class="nav-links">
<a href="dashboard.php">Dashboard</a>
<a href="manage_pg.php">Manage PG</a>
<a href="messages.php">Messages</a>
<a href="profile.php">Profile</a>
<a href="javascript:history.back()" class="back-btn">Back</a>
</div>

</div>

<div class="wrapper">

<!-- HERO -->
<div class="hero">

<div class="hero-text">

<h1>Add Your <span>Premium PG</span></h1>

<p>
Create beautiful property listings with complete details, facilities,
pricing and gallery images to attract more bookings on StayEase.
</p>

</div>

</div>

<!-- FORM -->
<div class="form-card">

<?php if(isset($success)){ ?>
<div class="alert success">
✅ <?php echo $success; ?>
</div>
<?php } ?>

<?php if(isset($error)){ ?>
<div class="alert error">
⚠️ <?php echo $error; ?>
</div>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

<div class="grid">

<div class="input-group">
<label>PG Name</label>
<input 
type="text"
value="<?php echo htmlspecialchars($pg_name); ?>"
class="readonly"
readonly
>
</div>

<div class="input-group">
<label>Location</label>
<input 
type="text"
name="location"
placeholder="Enter PG location"
required
>
</div>

<div class="input-group full">
<label>Full Address</label>
<input 
type="text"
name="address"
placeholder="Enter complete address"
required
>
</div>

<div class="input-group">
<label>Monthly Price</label>
<input 
type="number"
name="price"
min="0"
placeholder="Enter monthly rent"
required
>
</div>

<div class="input-group">
<label>Available Rooms</label>
<input 
type="number"
name="rooms"
min="0"
placeholder="Available rooms"
required
>
</div>

<div class="input-group">
<label>Room Type</label>

<select name="room_type">

<option value="Single">Single</option>
<option value="Double">Double</option>
<option value="Triple">Triple</option>

</select>
</div>

<div class="input-group">
<label>Gender Preference</label>

<select name="gender">

<option value="Male">Male</option>
<option value="Female">Female</option>
<option value="Unisex">Unisex</option>

</select>
</div>

<div class="input-group full">
<label>Description</label>

<textarea
name="description"
placeholder="Describe your PG, rooms, atmosphere and amenities..."
></textarea>
</div>

<div class="input-group full">
<label>Facilities</label>

<textarea
name="facilities"
placeholder="WiFi, AC, Laundry, Food, Parking, CCTV, Security..."
></textarea>
</div>

<div class="input-group full">

<label>Upload PG Images</label>

<div class="upload-box">

<div class="upload-icon">📸</div>

<div class="upload-title">
Upload High Quality Images
</div>

<div class="upload-sub">
Allowed formats: JPG, PNG, WEBP • Maximum 5MB each
</div>

<input 
type="file"
name="images[]"
id="images"
multiple
accept="image/*"
>

</div>

<div id="preview"></div>

</div>

</div>

<button type="submit" name="add_pg" class="submit-btn">
✨ Publish PG Listing
</button>

</form>

</div>

</div>

<script>

document.getElementById("images").addEventListener("change",function(){

let preview = document.getElementById("preview");

preview.innerHTML = "";

for(let i=0; i<this.files.length; i++){

let file = this.files[i];

let reader = new FileReader();

reader.onload = function(e){

let div = document.createElement("div");

div.classList.add("preview-card");

div.innerHTML = `<img src="${e.target.result}">`;

preview.appendChild(div);

}

reader.readAsDataURL(file);

}

});

</script>

</body>
</html>