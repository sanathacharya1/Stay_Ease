<?php
session_start();
include("includes/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn,"
SELECT * FROM users
WHERE user_id='$user_id'
");

$user = mysqli_fetch_assoc($query);

$success = "";
$error = "";

/* =========================
   UPDATE PROFILE
========================= */

if(isset($_POST['update'])){

    $name  = mysqli_real_escape_string($conn,trim($_POST['name']));
    $email = mysqli_real_escape_string($conn,trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn,trim($_POST['phone']));

    $upi_id_1 = mysqli_real_escape_string($conn,trim($_POST['upi_id_1']));
    $upi_id_2 = mysqli_real_escape_string($conn,trim($_POST['upi_id_2']));

    if(empty($name) || empty($email) || empty($phone)){

        $error = "All fields are required.";

    }else{

        /* =========================
           UPI VALIDATION
        ========================= */

        $upi_pattern = "/^[a-zA-Z0-9.\-_]{2,}@[a-zA-Z]{2,}$/";

        if(!empty($upi_id_1) && !preg_match($upi_pattern,$upi_id_1)){
            $error = "UPI ID 1 is invalid.";
        }

        elseif(!empty($upi_id_2) && !preg_match($upi_pattern,$upi_id_2)){
            $error = "UPI ID 2 is invalid.";
        }

        else{

            mysqli_query($conn,"
            UPDATE users SET
            name='$name',
            email='$email',
            phone='$phone',
            upi_id_1='$upi_id_1',
            upi_id_2='$upi_id_2'
            WHERE user_id='$user_id'
            ");

            $_SESSION['user_name'] = $name;

            $success = "Profile updated successfully.";

            header("Refresh:1");
        }
    }
}

/* =========================
   UPLOAD PROFILE IMAGE
========================= */

if(isset($_POST['upload_photo'])){

    if(isset($_FILES['profile_image']) &&
    $_FILES['profile_image']['name'] != ""){

        $allowed = ['jpg','jpeg','png','webp'];

        $file_name = $_FILES['profile_image']['name'];
        $file_tmp  = $_FILES['profile_image']['tmp_name'];

        $ext = strtolower(pathinfo($file_name,PATHINFO_EXTENSION));

        if(in_array($ext,$allowed)){

            $image_name =
            time().'_'.rand(1000,9999).'.'.$ext;

            move_uploaded_file(
            $file_tmp,
            "uploads/profile/".$image_name
            );

            mysqli_query($conn,"
            UPDATE users
            SET profile_image='$image_name'
            WHERE user_id='$user_id'
            ");

            header("Location: edit_profile.php");
            exit();

        }else{

            $error = "Only JPG, PNG and WEBP files allowed.";

        }

    }

}

/* =========================
   REMOVE PROFILE IMAGE
========================= */

if(isset($_POST['remove_photo'])){

    if(!empty($user['profile_image'])){

        $old_image = "uploads/profile/".$user['profile_image'];

        if(file_exists($old_image)){
            unlink($old_image);
        }

        mysqli_query($conn,"
        UPDATE users
        SET profile_image=''
        WHERE user_id='$user_id'
        ");
    }

    header("Location: edit_profile.php");
    exit();
}

/* =========================
   PROFILE COMPLETION
========================= */

$completion = 0;

if(!empty($user['name'])) $completion += 20;
if(!empty($user['email'])) $completion += 20;
if(!empty($user['phone'])) $completion += 20;
if(!empty($user['profile_image'])) $completion += 20;

if(
!empty($user['upi_id_1']) ||
!empty($user['upi_id_2'])
){
    $completion += 20;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit Profile | StayEase</title>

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
--text:#334155;
--muted:#64748b;
--border:#e2e8f0;
--white:#ffffff;
}

body{
background:
radial-gradient(circle at top left,#dbeafe 0%,transparent 30%),
radial-gradient(circle at bottom right,#ede9fe 0%,transparent 30%),
linear-gradient(180deg,#ffffff,#f8fafc);

min-height:100vh;
color:var(--dark);
}

/* NAVBAR */

.navbar{
position:sticky;
top:0;
z-index:999;
display:flex;
justify-content:space-between;
align-items:center;
padding:18px 40px;
background:rgba(255,255,255,.72);
backdrop-filter:blur(20px);
border-bottom:1px solid rgba(255,255,255,.7);
box-shadow:0 10px 35px rgba(0,0,0,.05);
}

.logo{
font-size:30px;
font-weight:900;
}

.logo span{
background:linear-gradient(135deg,#6366f1,#8b5cf6);
-webkit-background-clip:text;
-webkit-text-fill-color:transparent;
}

.nav-links{
display:flex;
gap:12px;
}

.nav-links a{
text-decoration:none;
padding:12px 18px;
border-radius:14px;
font-size:14px;
font-weight:700;
color:#475569;
transition:.25s;
}

.nav-links a:hover{
background:#eef2ff;
color:#6366f1;
}

/* PAGE */

.wrapper{
max-width:1300px;
margin:auto;
padding:50px 22px 70px;
display:grid;
grid-template-columns:380px 1fr;
gap:35px;
}

/* SIDEBAR */

.profile-card{
background:rgba(255,255,255,.85);
backdrop-filter:blur(20px);
padding:35px;
border-radius:34px;
box-shadow:0 25px 60px rgba(15,23,42,.08);
text-align:center;
}

.avatar{
width:140px;
height:140px;
margin:auto;
border-radius:36px;
overflow:hidden;
background:linear-gradient(135deg,#4f46e5,#7c3aed);
display:flex;
align-items:center;
justify-content:center;
font-size:54px;
font-weight:900;
color:white;
border:5px solid white;
box-shadow:0 20px 45px rgba(79,70,229,.25);
}

.avatar img{
width:100%;
height:100%;
object-fit:cover;
}

.profile-name{
font-size:30px;
font-weight:900;
margin-top:22px;
}

.profile-email{
font-size:15px;
color:#64748b;
margin-top:8px;
}

.complete-box{
margin-top:28px;
padding:20px;
border-radius:24px;
background:linear-gradient(135deg,#111827,#374151);
color:white;
}

.complete-box h2{
font-size:42px;
font-weight:900;
margin-bottom:5px;
}

/* MAIN */

.main-card{
background:rgba(255,255,255,.86);
backdrop-filter:blur(24px);
padding:40px;
border-radius:36px;
box-shadow:0 25px 60px rgba(15,23,42,.08);
}

.heading{
font-size:44px;
font-weight:900;
margin-bottom:10px;
}

.sub{
font-size:15px;
line-height:1.8;
color:#64748b;
margin-bottom:30px;
}

.alert{
padding:16px;
border-radius:18px;
font-size:14px;
font-weight:700;
margin-bottom:22px;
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

.section-title{
font-size:24px;
font-weight:900;
margin-bottom:20px;
}

.form-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:22px;
}

.full{
grid-column:1/-1;
}

.input-box label{
display:block;
font-size:14px;
font-weight:800;
margin-bottom:10px;
}

.input-box input{
width:100%;
padding:17px;
border-radius:18px;
border:1px solid #e2e8f0;
font-size:15px;
outline:none;
transition:.25s;
}

.input-box input:focus{
border-color:#6366f1;
box-shadow:0 0 0 5px rgba(99,102,241,.08);
}

/* BUTTONS */

.btn{
border:none;
padding:16px 22px;
border-radius:20px;
font-size:15px;
font-weight:800;
cursor:pointer;
transition:.25s;
}

.primary-btn{
background:linear-gradient(135deg,#4f46e5,#7c3aed);
color:white;
}

.primary-btn:hover{
transform:translateY(-2px);
}

.remove-btn{
background:#fee2e2;
color:#991b1b;
margin-top:15px;
}

/* UPLOAD */

.upload-box{
padding:24px;
border-radius:26px;
background:#f8fafc;
border:2px dashed #dbe2ea;
margin-bottom:35px;
}

.file-input{
width:100%;
padding:15px;
border-radius:18px;
border:1px solid #e2e8f0;
background:white;
margin-bottom:18px;
}

/* MOBILE */

@media(max-width:1000px){

.wrapper{
grid-template-columns:1fr;
}

}

@media(max-width:768px){

.navbar{
padding:16px;
flex-direction:column;
gap:14px;
}

.wrapper{
padding:25px 14px 50px;
}

.main-card,
.profile-card{
padding:24px;
border-radius:28px;
}

.form-grid{
grid-template-columns:1fr;
}

.heading{
font-size:34px;
}

}

</style>

</head>

<body>

<div class="navbar">

<div class="logo">
Stay<span>Ease</span>
</div>

<div class="nav-links">
<a href="index.php">Home</a>
<a href="profile.php">Profile</a>
<a href="my_bookings.php">Bookings</a>
<a href="logout.php">Logout</a>
</div>

</div>

<div class="wrapper">

<!-- SIDEBAR -->

<div class="profile-card">

<div class="avatar" id="preview">

<?php if(!empty($user['profile_image'])){ ?>

<img src="uploads/profile/<?php echo $user['profile_image']; ?>">

<?php } else { ?>

<?php echo strtoupper(substr($user['name'],0,1)); ?>

<?php } ?>

</div>

<div class="profile-name">
<?php echo htmlspecialchars($user['name']); ?>
</div>

<div class="profile-email">
<?php echo htmlspecialchars($user['email']); ?>
</div>

<div class="complete-box">

<h2><?php echo $completion; ?>%</h2>

<p>Profile Completed</p>

</div>

</div>

<!-- MAIN -->

<div class="main-card">

<div class="heading">
Edit Profile
</div>

<div class="sub">
Manage your personal information, payment preferences and profile settings professionally.
</div>

<?php if($success){ ?>
<div class="alert success">
✅ <?php echo $success; ?>
</div>
<?php } ?>

<?php if($error){ ?>
<div class="alert error">
❌ <?php echo $error; ?>
</div>
<?php } ?>

<!-- PROFILE PHOTO -->

<div class="section-title">
Profile Picture
</div>

<div class="upload-box">

<form method="POST" enctype="multipart/form-data">

<input
type="file"
name="profile_image"
class="file-input"
id="profileInput"
accept=".jpg,.jpeg,.png,.webp"
>

<button
type="submit"
name="upload_photo"
class="btn primary-btn"
>
Upload Photo
</button>

</form>

<?php if(!empty($user['profile_image'])){ ?>

<form method="POST">

<button
type="submit"
name="remove_photo"
class="btn remove-btn"
onclick="return confirm('Remove profile image?')"
>
Remove Photo
</button>

</form>

<?php } ?>

</div>

<!-- PROFILE FORM -->

<form method="POST">

<div class="section-title">
Personal Information
</div>

<div class="form-grid">

<div class="input-box">

<label>Full Name</label>

<input
type="text"
name="name"
value="<?php echo htmlspecialchars($user['name']); ?>"
required
>

</div>

<div class="input-box">

<label>Phone Number</label>

<input
type="text"
name="phone"
value="<?php echo htmlspecialchars($user['phone']); ?>"
required
>

</div>

<div class="input-box full">

<label>Email Address</label>

<input
type="email"
name="email"
value="<?php echo htmlspecialchars($user['email']); ?>"
required
>

</div>

</div>

<br><br>

<div class="section-title">
UPI Payment Settings
</div>

<div class="sub">
Add up to 2 UPI IDs. Users can pay using any saved UPI ID during booking.
</div>

<div class="form-grid">

<div class="input-box">

<label>Primary UPI ID</label>

<input
type="text"
name="upi_id_1"
placeholder="example@paytm"
value="<?php echo htmlspecialchars($user['upi_id_1'] ?? ''); ?>"
>

</div>

<div class="input-box">

<label>Secondary UPI ID</label>

<input
type="text"
name="upi_id_2"
placeholder="example@ybl"
value="<?php echo htmlspecialchars($user['upi_id_2'] ?? ''); ?>"
>

</div>

</div>

<button
type="submit"
name="update"
class="btn primary-btn"
style="width:100%;margin-top:35px;padding:18px;"
>
Save Profile Changes
</button>

</form>

</div>

</div>

<script>

document
.getElementById("profileInput")
.addEventListener("change",function(e){

const file = e.target.files[0];

if(file){

const reader = new FileReader();

reader.onload = function(event){

document.getElementById("preview").innerHTML =
`<img src="${event.target.result}"
style="width:100%;height:100%;object-fit:cover;">`;

}

reader.readAsDataURL(file);

}

});

</script>

</body>
</html>