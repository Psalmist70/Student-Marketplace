<?php
include "../auth/authorize.php";
include "../config/database.php";

if ($_SESSION['role'] != 'seller') {
    header("Location: ../login.php");
    exit();
}

$seller_id = $_SESSION['user_id'];

// STATS
$total = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM product_listings WHERE seller_id='$seller_id'"
))['total'];

$pending = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM product_listings WHERE seller_id='$seller_id' AND status='pending'"
))['total'];

$approved = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM product_listings WHERE seller_id='$seller_id' AND status='approved'"
))['total'];

$rejected = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) as total FROM product_listings WHERE seller_id='$seller_id' AND status='rejected'"
))['total'];
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>
<?php include "../includes/security_banner.php"; ?>

<!-- HERO HEADER -->
<div class="container mt-4 text-center">

    <img src="/student_marketplace/assets/images/logo.png"
         width="120"
         class="mb-3 dashboard-logo">

    <h2 class="fw-bold">Seller Dashboard</h2>

    <p class="text-muted">
        Manage your products, track performance, and grow your campus sales
    </p>

</div>

<!-- STATS SECTION -->
<div class="container mt-4">

    <div class="row g-3">

        <div class="col-md-3">
            <div class="glass-card p-3 text-center">
                <i class="bi bi-box-seam fs-3 text-primary"></i>
                <h3 class="mt-2"><?php echo $total; ?></h3>
                <p class="text-muted mb-0">Total Products</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="glass-card p-3 text-center">
                <i class="bi bi-hourglass-split fs-3 text-warning"></i>
                <h3 class="mt-2"><?php echo $pending; ?></h3>
                <p class="text-muted mb-0">Pending</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="glass-card p-3 text-center">
                <i class="bi bi-check-circle fs-3 text-success"></i>
                <h3 class="mt-2"><?php echo $approved; ?></h3>
                <p class="text-muted mb-0">Approved</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="glass-card p-3 text-center">
                <i class="bi bi-x-circle fs-3 text-danger"></i>
                <h3 class="mt-2"><?php echo $rejected; ?></h3>
                <p class="text-muted mb-0">Rejected</p>
            </div>
        </div>

    </div>

</div>

<!-- QUICK ACTION SECTION -->
<div class="container mt-5">

    <div class="glass-card p-4 text-center">

        <h4 class="fw-bold mb-2">Quick Actions</h4>

        <p class="text-muted mb-3">
            Start selling by uploading a new product to the marketplace
        </p>

        <a href="upload_product.php" class="btn btn-primary btn-lg">
            <i class="bi bi-plus-circle me-1"></i>
            Upload New Product
        </a>

    </div>

</div>

<?php include "../includes/footer.php"; ?>