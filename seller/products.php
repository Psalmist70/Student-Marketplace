<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$seller_id = $_SESSION['user_id'];

$sql = "SELECT * FROM product_listings WHERE seller_id='$seller_id' ORDER BY product_id DESC";
$result = mysqli_query($conn, $sql);

include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/security_banner.php";
?>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-0">Your Products</h3>

            <p class="text-muted mb-0">
                Manage your listings and track approval status
            </p>

        </div>

        <a href="upload_product.php" class="btn btn-primary">
            + Add New Product
        </a>

    </div>

    <?php if (mysqli_num_rows($result) == 0): ?>

        <div class="glass-card text-center p-5">

            <i class="bi bi-box-seam fs-1 text-muted"></i>

            <h5 class="mt-3">No products yet</h5>

            <p class="text-muted">
                Start selling by uploading your first product.
            </p>

            <a href="upload_product.php" class="btn btn-primary">
                Upload Product
            </a>

        </div>

    <?php else: ?>

        <div class="row g-4">

            <?php while($row = mysqli_fetch_assoc($result)) { ?>

                <div class="col-md-4">

                    <div class="glass-card p-3 h-100">

                        <!-- IMAGE -->
                        <img src="../uploads/products/<?php echo $row['product_image']; ?>"
                             class="product-image mb-3"
                             style="width:100%; height:180px; object-fit:cover; border-radius:12px;">

                        <!-- TITLE -->
                        <h5 class="fw-bold mb-1">
                            <?php echo $row['product_name']; ?>
                        </h5>

                        <!-- PRICE -->
                        <p class="text-primary fw-bold mb-2">
                            ₦<?php echo number_format($row['product_price']); ?>
                        </p>

                        <!-- STATUS -->
                        <?php if($row['status'] == 'pending'): ?>
                            <span class="badge bg-warning text-dark">Pending Review</span>

                        <?php elseif($row['status'] == 'approved'): ?>
                            <span class="badge bg-success">Approved</span>

                        <?php else: ?>
                            <span class="badge bg-danger">Rejected</span>
                        <?php endif; ?>

                        <!-- ACTIONS -->
                        <div class="d-flex gap-2 mt-3">

                            <a href="edit_product.php?id=<?php echo $row['product_id']; ?>"
                               class="btn btn-sm btn-outline-primary w-50">

                                Edit
                            </a>

                            <a href="delete_product.php?id=<?php echo $row['product_id']; ?>"
                               class="btn btn-sm btn-outline-danger w-50">

                                Delete
                            </a>

                        </div>

                    </div>

                </div>

            <?php } ?>

        </div>

    <?php endif; ?>

</div>

<?php include "../includes/footer.php"; ?>