<?php
session_start();
include("auth.php");
include("../includes/db.php");

if(!isset($_SESSION['admin'])){
header("Location: admin_login.php");
exit();
}

if(isset($_POST['add_pg'])){

$pg_name=$_POST['pg_name'];
$location=$_POST['location'];
$address=$_POST['address'];
$price=$_POST['price'];
$room_type=$_POST['room_type'];
$gender=$_POST['gender'];
$description=$_POST['description'];
$facilities=$_POST['facilities'];
$available_rooms=$_POST['available_rooms'];

if($available_rooms<0){
    echo "<script>alert('Available rooms cannot be negative');</script>";
    exit();
}

$image=$_FILES['image']['name'];
$tmp=$_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"../uploads/".$image);

$query="INSERT INTO pg_listings
(pg_name,location,address,price,room_type,gender,description,facilities,image,available_rooms)
VALUES
('$pg_name','$location','$address','$price','$room_type','$gender','$description','$facilities','$image','$available_rooms')";

mysqli_query($conn,$query);

$success="PG Added Successfully";

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Add PG</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
}

.container{
width:500px;
margin:40px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

input, textarea, select{
width:100%;
padding:10px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;
}

button{
background:#27ae60;
color:white;
padding:12px;
border:none;
width:100%;
border-radius:5px;
cursor:pointer;
}

.success{
color:green;
font-weight:bold;
}

</style>

</head>

<body>

<div class="container">

<h2>Add New PG</h2>

<?php
if(isset($success)){
echo "<p class='success'>$success</p>";
}
?>

<form method="POST" enctype="multipart/form-data">

<label>PG Name</label>
<input type="text" name="pg_name" required>

<label>Location</label>
<input type="text" name="location" required>

<label>Address</label>
<input type="text" name="address" required>

<label>Price per Month</label>
<input type="number" name="price" min="0" required>

<label>Room Type</label>
<select name="room_type" required>
<option value="Single">Single</option>
<option value="Double">Double</option>
<option value="Triple">Triple</option>
</select>

<label>Gender</label>
<select name="gender" required>
<option value="Male">Male</option>
<option value="Female">Female</option>
<option value="Unisex">Unisex</option>
</select>

<label>Description</label>
<textarea name="description" required></textarea>

<label>Facilities</label>
<textarea name="facilities" required></textarea>

<label>Available Rooms</label>
<input type="number" name="available_rooms" min="0" required>

<label>PG Image</label>
<input type="file" name="image" required>

<button name="add_pg">Add PG</button>

</form>

</div>

</body>
</html>