<?php
include "../auth/authorize.php";
include "../config/database.php";

if ($_SESSION['role'] != 'seller') {
    header("Location: ../login.php");
    exit();
}

$id = intval($_GET['id']);

// FETCH PRODUCT (for preview)
$product = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM product_listings WHERE product_id='$id'"
));

if (!$product) {
    echo "Product not found.";
    exit();
}

// DELETE ON CONFIRMATION
if (isset($_POST['confirm'])) {

    mysqli_query($conn,
        "DELETE FROM product_listings WHERE product_id='$id'"
    );

    header("Location: products.php");
    exit();
}
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>
<?php include "../includes/security_banner.php"; ?>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <!-- WARNING CARD -->
            <div class="glass-card p-4 text-center border-danger">

                <i class="bi bi-exclamation-triangle-fill fs-1 text-danger"></i>

                <h4 class="fw-bold mt-2">
                    Delete Product
                </h4>

                <p class="text-muted">
                    This action is permanent and cannot be undone.
                </p>

                <!-- PRODUCT PREVIEW -->
                <div class="mt-3 mb-4">

                    <div class="card p-3">

                        <img src="../uploads/products/<?php echo $product['product_image']; ?>"
                             class="img-fluid rounded mb-2"
                             style="max-height:200px; object-fit:cover;">

                        <h5 class="mb-1">
                            <?php echo $product['product_name']; ?>
                        </h5>

                        <p class="text-muted mb-0">
                            ₦<?php echo number_format($product['product_price']); ?>
                        </p>

                    </div>

                </div>

                <!-- ACTION BUTTONS -->
                <form method="POST" class="d-flex justify-content-center gap-3">

                    <button type="submit"
                            name="confirm"
                            class="btn btn-danger btn-lg">

                        <i class="bi bi-trash me-1"></i>
                        Yes, Delete

                    </button>

                    <a href="products.php"
                       class="btn btn-outline-secondary btn-lg">

                        Cancel

                    </a>

                </form>

            </div>

        </div>

    </div>

</div>

<?php include "../includes/footer.php"; ?>