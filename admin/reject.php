<?php
include "../auth/authorize.php";
include "../config/database.php";

$id = $_GET['id'];

$sql = "UPDATE product_listings SET status='rejected' WHERE product_id='$id'";
mysqli_query($conn, $sql);

header("Location: pending_products.php");
?>