<?php if (!isset($result) || !$result): ?>

    <div class="text-center py-5">
        <h5>No products to display</h5>
    </div>

<?php else: ?>

    <?php while ($row = mysqli_fetch_assoc($result)): ?>

        <div class="col-lg-3 col-md-6">

            <div class="browse-card glass-card">

                <div class="browse-image-wrapper">

                    <img src="../uploads/products/<?php echo $row['product_image'] ?? 'default.png'; ?>"
                         class="browse-image">

                    <span class="condition-badge">
                        <?php echo $row['product_condition'] ?? 'N/A'; ?>
                    </span>

                </div>

                <div class="browse-body">

                    <h5 class="browse-product-title">
                        <?php echo $row['product_name'] ?? 'Untitled'; ?>
                    </h5>

                    <p class="browse-description">
                        <?php echo substr($row['product_description'] ?? '', 0, 80); ?>...
                    </p>

                    <div class="d-flex justify-content-between align-items-center">

                        <h5 class="browse-price">
                            ₦<?php echo number_format($row['product_price'] ?? 0); ?>
                        </h5>

                        <a href="../view_product.php?id=<?php echo $row['product_id']; ?>"
                           class="browse-view-btn">

                            View

                        </a>

                    </div>

                </div>

            </div>

        </div>

    <?php endwhile; ?>

<?php endif; ?>