<?php
include("includes/db.php");

$query="SELECT * FROM pg_listings where status='active'";
$result=mysqli_query($conn,$query);

while($pg=mysqli_fetch_assoc($result)){
?>

<div class="pg-card">

<img src="uploads/<?php echo $pg['image']; ?>" width="200">

<h3><?php echo $pg['pg_name']; ?></h3>

<p><?php echo $pg['location']; ?></p>

<p>₹<?php echo $pg['price']; ?>/month</p>

<a href="pg_details.php?id=<?php echo $pg['pg_id']; ?>">
View Details
</a>

</div>

<?php
}
?>