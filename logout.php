<?php
session_start();

// Clear all session variables
$_SESSION = [];

// Destroy session
session_destroy();

// Redirect to login page
header("Location: login.php");
exit();
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Logged Out</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body>

<div class="auth-section">

    <div class="auth-card">

        <div class="row g-0">

            <!-- LEFT -->
            <div class="col-md-6 auth-left text-center">

                <img src="assets/images/logo.png"
                     class="auth-logo mb-4">

                <h1>Student Marketplace</h1>

                <p>
                    You have successfully logged out.
                </p>

            </div>

            <!-- RIGHT -->
            <div class="col-md-6 auth-right d-flex align-items-center justify-content-center">

                <div class="text-center">

                    <h3 class="mb-4">See you again 👋</h3>

                    <a href="login.php" class="btn auth-btn">
                        Login Again
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>