<?php

session_start();
include("includes/db.php");

if(isset($_POST['rent_id'])){

$rent_id = intval($_POST['rent_id']);

mysqli_query($conn,"
UPDATE monthly_rent_payments
SET
payment_status='Paid',
payment_date=NOW()
WHERE rent_id='$rent_id'
");

header("Location: monthly_payment.php");
exit();

}
?>