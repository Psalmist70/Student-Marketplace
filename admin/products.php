<?php
include "../auth/authorize.php";
include "../config/database.php";

if ($_SESSION['role'] != 'admin') {

    header("Location: ../login.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| APPROVE PRODUCT
|--------------------------------------------------------------------------
*/

if (isset($_GET['approve'])) {

    $id = intval($_GET['approve']);

    mysqli_query($conn,
        "UPDATE product_listings
         SET status='approved'
         WHERE product_id='$id'"
    );

    mysqli_query($conn,
        "INSERT INTO notifications (user_id, message, type)
         SELECT seller_id,
         'Your product has been approved and is now live.',
         'product_approved'
         FROM product_listings
         WHERE product_id='$id'"
    );

    header("Location: manage_products.php?success=approved");
    exit();
}

/*
|--------------------------------------------------------------------------
| REJECT PRODUCT
|--------------------------------------------------------------------------
*/

if (isset($_GET['reject'])) {

    $id = intval($_GET['reject']);

    mysqli_query($conn,
        "UPDATE product_listings
         SET status='rejected'
         WHERE product_id='$id'"
    );

    mysqli_query($conn,
        "INSERT INTO notifications (user_id, message, type)
         SELECT seller_id,
         'Your product was rejected by admin review.',
         'product_rejected'
         FROM product_listings
         WHERE product_id='$id'"
    );

    header("Location: manage_products.php?success=rejected");
    exit();
}

/*
|--------------------------------------------------------------------------
| FETCH PRODUCTS
|--------------------------------------------------------------------------
*/

$sql = "
SELECT *
FROM product_listings
ORDER BY product_id DESC
";

$result = mysqli_query($conn, $sql);
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>
<?php include "../includes/security_banner.php"; ?>

<section class="section">

    <div class="container">

        <!-- HEADER -->

        <div class="glass-card admin-header mb-4">

            <h2 class="fw-bold mb-2">
                Product Management
            </h2>

            <p class="text-muted mb-0">
                Review, approve, reject, and manage marketplace listings.
            </p>

        </div>

        <!-- ALERTS -->

        <?php if(isset($_GET['success'])): ?>

            <div class="alert alert-success glass-alert text-center mb-4">

                <?php
                if($_GET['success'] == "approved"){
                    echo "Product approved successfully.";
                }

                if($_GET['success'] == "rejected"){
                    echo "Product rejected successfully.";
                }
                ?>

            </div>

        <?php endif; ?>

        <!-- PRODUCT GRID -->

        <div class="row g-4">

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <div class="col-lg-4 col-md-6">

                    <div class="glass-card product-admin-card h-100">

                        <!-- IMAGE -->

                        <div class="position-relative">

                            <img src="../uploads/products/<?php echo $row['product_image']; ?>"
                                 class="admin-product-image">

                            <!-- STATUS BADGE -->

                            <?php
                            $status = $row['status'];

                            if($status == "approved"){
                                $badge = "success";
                            } elseif($status == "pending"){
                                $badge = "warning";
                            } else {
                                $badge = "danger";
                            }
                            ?>

                            <span class="badge bg-<?php echo $badge; ?> admin-status-badge">

                                <?php echo ucfirst($status); ?>

                            </span>

                        </div>

                        <!-- BODY -->

                        <div class="p-3">

                            <h5 class="fw-bold">
                                <?php echo $row['product_name']; ?>
                            </h5>

                            <p class="text-muted small">
                                <?php echo substr($row['product_description'], 0, 90); ?>...
                            </p>

                            <h5 class="text-primary fw-bold mb-3">

                                ₦<?php echo number_format($row['product_price']); ?>

                            </h5>

                            <!-- ACTIONS -->

                            <div class="d-flex gap-2">

                                <!-- APPROVE -->

                                <a href="?approve=<?php echo $row['product_id']; ?>"
                                   class="btn btn-success flex-fill"
                                   onclick="return confirm('Approve this product?')">

                                    <i class="bi bi-check-circle"></i>
                                    Approve

                                </a>

                                <!-- REJECT -->

                                <a href="?reject=<?php echo $row['product_id']; ?>"
                                   class="btn btn-danger flex-fill"
                                   onclick="return confirm('Reject this product?')">

                                    <i class="bi bi-x-circle"></i>
                                    Reject

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            <?php } ?>

        </div>

    </div>

</section>

<?php include "../includes/footer.php"; ?>