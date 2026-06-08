<?php
include "../auth/authorize.php";
include "../config/database.php";
include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/security_banner.php";

$user_id = $_SESSION['user_id'];

$sql = "
SELECT p.*
FROM wishlist w
JOIN product_listings p
ON w.product_id = p.product_id
WHERE w.user_id='$user_id'
ORDER BY w.wishlist_id DESC
";

$result = mysqli_query($conn, $sql);
?>

<section class="section">

    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold">
                    Saved Items
                </h2>

                <p class="text-muted">
                    Products you saved for later
                </p>

            </div>

        </div>

        <div class="row g-4">

            <?php if(mysqli_num_rows($result) > 0): ?>

                <?php while($row = mysqli_fetch_assoc($result)): ?>

                    <div class="col-lg-3 col-md-6">

                        <div class="browse-card">

                            <img src="../uploads/products/<?php echo $row['product_image']; ?>"
                                 class="browse-image">

                            <div class="browse-body">

                                <h5>
                                    <?php echo $row['product_name']; ?>
                                </h5>

                                <p class="text-muted">
                                    <?php echo substr($row['product_description'],0,70); ?>...
                                </p>

                                <div class="d-flex justify-content-between align-items-center">

                                    <h5 class="browse-price">
                                        ₦<?php echo number_format($row['product_price']); ?>
                                    </h5>

                                    <a href="product.php?id=<?php echo $row['product_id']; ?>"
                                       class="browse-view-btn">

                                        View

                                    </a>

                                </div>

                                <!-- REMOVE -->

                                <form method="POST"
                                      action="remove_wishlist.php"
                                      class="mt-2">

                                    <input type="hidden"
                                           name="product_id"
                                           value="<?php echo $row['product_id']; ?>">

                                    <button class="btn btn-outline-danger w-100">

                                        Remove

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="text-center py-5">

                    <h4>No saved items yet</h4>

                </div>

            <?php endif; ?>

        </div>

    </div>

</section>

<?php include "../includes/footer.php"; ?>