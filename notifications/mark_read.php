<?php
include "../auth/authorize.php";
include "../config/database.php";

$id = $_GET['id'];

mysqli_query($conn,
    "UPDATE notifications SET is_read=1 WHERE id='$id'"
);

header("Location: index.php");
exit();
?>