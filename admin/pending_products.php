<?php
include "../auth/authorize.php";
include "../config/database.php";

if ($_SESSION['role'] != 'admin') {

    header("Location: ../login.php");
    exit();
}

$sql = "
SELECT *
FROM product_listings
WHERE status='pending'
ORDER BY product_id DESC
";

$result = mysqli_query($conn, $sql);
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>
<?php include "../includes/security_banner.php"; ?>

<section class="section">

    <div class="container">

        <!-- PAGE HEADER -->

        <div class="admin-header glass-card mb-4">

            <div>

                <h2 class="fw-bold mb-1">
                    Pending Product Approvals
                </h2>

                <p class="text-muted mb-0">
                    Review and moderate seller listings before they go live.
                </p>

            </div>

        </div>

        <!-- SUCCESS ALERT -->

        <?php if(isset($_GET['success'])): ?>

            <div class="alert alert-success glass-alert text-center mb-4">

                Product approved successfully.

            </div>

        <?php endif; ?>

        <!-- ERROR ALERT -->

        <?php if(isset($_GET['error'])): ?>

            <div class="alert alert-danger glass-alert text-center mb-4">

                Something went wrong.

            </div>

        <?php endif; ?>

        <!-- PRODUCT GRID -->

        <div class="row g-4">

            <?php if(mysqli_num_rows($result) > 0): ?>

                <?php while ($row = mysqli_fetch_assoc($result)): ?>

                    <div class="col-lg-4 col-md-6">

                        <div class="glass-card pending-card h-100">

                            <!-- PRODUCT IMAGE -->

                            <img src="../uploads/products/<?php echo $row['product_image']; ?>"
                                 class="pending-product-image">

                            <!-- CONTENT -->

                            <div class="p-3">

                                <h5 class="fw-bold">
                                    <?php echo $row['product_name']; ?>
                                </h5>

                                <p class="text-muted small">
                                    <?php echo substr($row['product_description'], 0, 100); ?>...
                                </p>

                                <h5 class="text-primary fw-bold">
                                    ₦<?php echo number_format($row['product_price']); ?>
                                </h5>

                                <!-- ACTION BUTTONS -->

                                <div class="d-flex gap-2 mt-3">

                                    <!-- APPROVE -->

                                    <a href="approve.php?id=<?php echo $row['product_id']; ?>"
                                       class="btn btn-success flex-fill">

                                        <i class="bi bi-check-circle"></i>
                                        Approve

                                    </a>

                                    <!-- REJECT -->

                                    <a href="reject.php?id=<?php echo $row['product_id']; ?>"
                                       class="btn btn-danger flex-fill">

                                        <i class="bi bi-x-circle"></i>
                                        Reject

                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="col-12">

                    <div class="glass-card text-center py-5">

                        <h4 class="fw-bold">
                            No Pending Products
                        </h4>

                        <p class="text-muted">
                            All submitted products have been reviewed.
                        </p>

                    </div>

                </div>

            <?php endif; ?>

        </div>

    </div>

</section>

<?php include "../includes/footer.php"; ?>