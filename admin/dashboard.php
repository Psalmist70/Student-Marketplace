<?php

include "../auth/authorize.php";
include "../config/database.php";

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| STATS
|--------------------------------------------------------------------------
*/

$buyers = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM users WHERE role='buyer'"
))['total'];

$sellers = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM users WHERE role='seller'"
))['total'];

$products = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM product_listings"
))['total'];

$pending = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM product_listings WHERE status='pending'"
))['total'];

$approved = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM product_listings WHERE status='approved'"
))['total'];
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>
<?php include "../includes/security_banner.php"; ?>

<section class="section">

    <div class="container">

        <!-- HEADER -->

        <div class="glass-card admin-header text-center mb-4">

            <img src="/student_marketplace/assets/images/logo.png"
                 width="80"
                 class="mb-3 dashboard-logo">

            <h2 class="fw-bold mb-1">
                Admin Control Center
            </h2>

            <p class="text-muted mb-0">
                Monitor, manage, and control the marketplace ecosystem.
            </p>

        </div>

        <!-- KPI CARDS -->

        <div class="row g-4">

            <div class="col-md-3">

                <div class="glass-card stats-card">

                    <h2><?php echo $buyers; ?></h2>

                    <p>Buyers</p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="glass-card stats-card">

                    <h2><?php echo $sellers; ?></h2>

                    <p>Sellers</p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="glass-card stats-card">

                    <h2><?php echo $products; ?></h2>

                    <p>Total Products</p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="glass-card stats-card warning-card">

                    <h2><?php echo $pending; ?></h2>

                    <p>Pending Approval</p>

                </div>

            </div>

        </div>

        <!-- SECOND ROW KPI -->

        <div class="row g-4 mt-2">

            <div class="col-md-6">

                <div class="glass-card stats-card">

                    <h2><?php echo $approved; ?></h2>

                    <p>Approved Listings</p>

                </div>

            </div>

            <div class="col-md-6">

                <div class="glass-card stats-card">

                    <h2><?php echo ($products - $pending); ?></h2>

                    <p>Live Marketplace Items</p>

                </div>

            </div>

        </div>

        <!-- QUICK ACTIONS -->

        <div class="glass-card p-4 mt-4">

            <h5 class="fw-bold mb-3">
                Quick Actions
            </h5>

            <div class="d-flex flex-wrap gap-3">

                <a href="products.php"
                   class="btn btn-primary">

                    <i class="bi bi-box-seam"></i>
                    Manage Products

                </a>

                <a href="users.php"
                   class="btn btn-secondary">

                    <i class="bi bi-people"></i>
                    Manage Users

                </a>

                <a href="pending_products.php"
                   class="btn btn-warning">

                    <i class="bi bi-clock-history"></i>
                    Pending Approvals

                </a>

            </div>

        </div>

    </div>

</section>

<?php include "../includes/footer.php"; ?>