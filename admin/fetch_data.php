<?php
include("../includes/db.php");

$type = $_GET['type'];

if($type == "users"){
    $query = "SELECT * FROM users";
}
elseif($type == "active_owners"){
    $query = "SELECT * FROM pg_owner WHERE status='active'";
}
elseif($type == "blocked_owners"){
    $query = "SELECT * FROM pg_owner WHERE status='blocked'";
}
elseif($type == "pg"){
    $query = "SELECT * FROM pg_listings";
}
elseif($type == "bookings"){
    $query = "SELECT * FROM bookings";
}

$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result) == 0){
    echo "<p style='text-align:center;'>No data available</p>";
    exit();
}

echo "<table><tr>";

while($field = mysqli_fetch_field($result)){
    echo "<th>".$field->name."</th>";
}
echo "</tr>";

while($row = mysqli_fetch_assoc($result)){
    echo "<tr>";
    foreach($row as $col){
        echo "<td>".$col."</td>";
    }
    echo "</tr>";
}

echo "</table>";
?>