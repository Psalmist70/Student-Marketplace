
<?php
include "config/database.php";
include "includes/header.php";
include "includes/navbar.php";

/*
|--------------------------------------------------------------------------
| FILTER VARIABLES
|--------------------------------------------------------------------------
*/

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$condition = $_GET['condition'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';

/*
|--------------------------------------------------------------------------
| SQL QUERY
|--------------------------------------------------------------------------
*/

$sql = "
SELECT *
FROM product_listings
WHERE status='approved'
";

/*
|--------------------------------------------------------------------------
| SEARCH
|--------------------------------------------------------------------------
*/

if (!empty($search)) {

    $search = mysqli_real_escape_string($conn, $search);

    $sql .= "
    AND (
        product_name LIKE '%$search%'
        OR product_description LIKE '%$search%'
    )
    ";
}

/*
|--------------------------------------------------------------------------
| CATEGORY FILTER
|--------------------------------------------------------------------------
*/

if (!empty($category)) {

    $sql .= " AND category_id='$category'";
}

/*
|--------------------------------------------------------------------------
| CONDITION FILTER
|--------------------------------------------------------------------------
*/

if (!empty($condition)) {

    $sql .= " AND product_condition='$condition'";
}

/*
|--------------------------------------------------------------------------
| PRICE FILTER
|--------------------------------------------------------------------------
*/

if (!empty($min_price)) {

    $sql .= " AND product_price >= '$min_price'";
}

if (!empty($max_price)) {

    $sql .= " AND product_price <= '$max_price'";
}

/*
|--------------------------------------------------------------------------
| ORDER
|--------------------------------------------------------------------------
*/

$sql .= " ORDER BY product_id DESC";

$products = mysqli_query($conn, $sql);
?>

<!-- HERO SECTION -->

<section class="browse-hero">

    <div class="container text-center">

        <img src="assets/images/logo.png"
             class="browse-logo mb-4">

        <h1 class="browse-title">
            Explore Campus Marketplace
        </h1>

        <p class="browse-subtitle">
            Buy and discover products from students across campus
        </p>

        <!-- SEARCH BAR -->

        <form method="GET" class="browse-search-box">

            <div class="row g-3 align-items-center">

                <div class="col-lg-4">

                    <input type="text"
                           name="search"
                           class="form-control browse-input"
                           placeholder="Search products..."
                           value="<?php echo $search; ?>">

                </div>

                <!-- CATEGORY -->

                <div class="col-lg-2">

                    <select name="category"
                            class="form-select browse-input">

                        <option value="">
                            All Categories
                        </option>

                        <option value="1">
                            Electronics
                        </option>

                        <option value="2">
                            Books
                        </option>

                        <option value="3">
                            Gadgets
                        </option>

                        <option value="4">
                            Furniture
                        </option>

                    </select>

                </div>

                <!-- CONDITION -->

                <div class="col-lg-2">

                    <select name="condition"
                            class="form-select browse-input">

                        <option value="">
                            Condition
                        </option>

                        <option value="Brand New">
                            Brand New
                        </option>

                        <option value="Refurbished">
                            Refurbished
                        </option>

                        <option value="Fairly Used">
                            Fairly Used
                        </option>

                        <option value="Damaged Parts">
                            Damaged Parts
                        </option>

                    </select>

                </div>

                <!-- MIN PRICE -->

                <div class="col-lg-2">

                    <input type="number"
                           name="min_price"
                           class="form-control browse-input"
                           placeholder="Min Price">

                </div>

                <!-- MAX PRICE -->

                <div class="col-lg-2">

                    <input type="number"
                           name="max_price"
                           class="form-control browse-input"
                           placeholder="Max Price">

                </div>

                <!-- BUTTON -->

                <div class="col-12 mt-3">

                    <button type="submit"
                            class="browse-btn">

                        <i class="bi bi-search"></i>
                        Search Marketplace

                    </button>

                </div>

            </div>

        </form>

    </div>

</section>

<!-- PRODUCTS -->

<section class="section">

    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold">
                    Marketplace Listings
                </h2>

                <p class="text-muted">
                    Browse approved student listings
                </p>

            </div>

        </div>

        <div class="row g-4">

            <?php if(mysqli_num_rows($products) > 0): ?>

                <?php while($product = mysqli_fetch_assoc($products)): ?>

                    <div class="col-lg-3 col-md-6">

                        <div class="browse-card">

                            <!-- IMAGE -->

                            <div class="browse-image-wrapper">

                                <img src="uploads/products/<?php echo $product['product_image']; ?>"
                                     class="browse-image">

                                <span class="condition-badge">

                                    <?php echo $product['product_condition']; ?>

                                </span>

                            </div>

                            <!-- BODY -->

                            <div class="browse-body">

                                <h5 class="browse-product-title">

                                    <?php echo $product['product_name']; ?>

                                </h5>

                                <p class="browse-description">

                                    <?php echo substr($product['product_description'], 0, 80); ?>...

                                </p>

                                <div class="d-flex justify-content-between align-items-center">

                                    <h5 class="browse-price">

                                        ₦<?php echo number_format($product['product_price']); ?>

                                    </h5>

                                    <a href="view_product.php?id=<?php echo $product['product_id']; ?>"
                                       class="browse-view-btn">

                                        View

                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <!-- EMPTY STATE -->

                <div class="col-12">

                    <div class="empty-products">

                        <i class="bi bi-box"></i>

                        <h3>
                            No Products Found
                        </h3>

                        <p>
                            No products match your current filters.
                        </p>

                    </div>

                </div>

            <?php endif; ?>

        </div>

    </div>

</section>

<?php include "includes/footer.php"; ?>
