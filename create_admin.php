<?php
include "config/database.php";

/*
|--------------------------------------------------------------------------
| ADMIN DETAILS (NEW SYSTEM)
|--------------------------------------------------------------------------
*/

$fullname = "My System Admin";
$matric_number = "ADM/0000/000";
$phone = "0000000000";
$password_plain = "admin123";
$role = "admin";

/*
|--------------------------------------------------------------------------
| CHECK IF ADMIN EXISTS
|--------------------------------------------------------------------------
*/

$check = "SELECT * FROM users WHERE role='admin'";
$result = mysqli_query($conn, $check);

if (mysqli_num_rows($result) > 0) {
    die("⚠️ Admin already exists!");
}

/*
|--------------------------------------------------------------------------
| FORMAT MATRIC (SAFETY)
|--------------------------------------------------------------------------
*/

$matric_number = strtoupper(trim($matric_number));

/*
|--------------------------------------------------------------------------
| HASH PASSWORD
|--------------------------------------------------------------------------
*/

$password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);

/*
|--------------------------------------------------------------------------
| INSERT ADMIN
|--------------------------------------------------------------------------
*/

$sql = "INSERT INTO users 
        (fullname, matric_number, phone, password, role)
        VALUES 
        ('$fullname', '$matric_number', '$phone', '$password_hashed', '$role')";

if (mysqli_query($conn, $sql)) {

    echo "✅ Admin created successfully!";
    echo "<br>Matric Number: $matric_number";
    echo "<br>Password: $password_plain";

} else {

    echo "❌ Error: " . mysqli_error($conn);
}
?>