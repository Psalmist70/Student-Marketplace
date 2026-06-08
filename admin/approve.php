<?php
session_start();

include "../auth/authorize.php";
include "../config/database.php";

/*
|--------------------------------------------------------------------------
| ADMIN ONLY ACCESS
|--------------------------------------------------------------------------
*/

if ($_SESSION['role'] != 'admin') {

    header("Location: ../login.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| VALIDATE PRODUCT ID
|--------------------------------------------------------------------------
*/

if (!isset($_GET['id'])) {

    header("Location: pending_products.php");
    exit();
}

$id = intval($_GET['id']);

/*
|--------------------------------------------------------------------------
| APPROVE PRODUCT
|--------------------------------------------------------------------------
*/

$sql = "
UPDATE product_listings
SET status='approved'
WHERE product_id='$id'
";

if (mysqli_query($conn, $sql)) {

    /*
    |--------------------------------------------------------------------------
    | OPTIONAL NOTIFICATION
    |--------------------------------------------------------------------------
    */

    // fetch seller
    $product_query = mysqli_query($conn, "
        SELECT seller_id, product_name
        FROM product_listings
        WHERE product_id='$id'
    ");

    $product = mysqli_fetch_assoc($product_query);

    $seller_id = $product['seller_id'];
    $product_name = $product['product_name'];

    // insert notification
    mysqli_query($conn, "
        INSERT INTO notifications
        (user_id, message, type)
        VALUES
        (
            '$seller_id',
            'Your product \"$product_name\" has been approved and is now live.',
            'product_approved'
        )
    ");

    header("Location: pending_products.php?success=approved");

} else {

    header("Location: pending_products.php?error=failed");
}

exit();
?>