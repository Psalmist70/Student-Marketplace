<?php
include "../auth/authorize.php";
include "../config/database.php";

if ($_SESSION['role'] != 'buyer') {
    header("Location: ../login.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| FILTERS
|--------------------------------------------------------------------------
*/

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$condition = $_GET['condition'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';

$sql = "SELECT * FROM product_listings WHERE status='approved'";

if (!empty($search)) {

    $search = mysqli_real_escape_string($conn, $search);

    $sql .= " AND (
        product_name LIKE '%$search%'
        OR product_description LIKE '%$search%'
    )";
}

if (!empty($category)) {
    $sql .= " AND category_id='$category'";
}

if (!empty($condition)) {
    $sql .= " AND product_condition='$condition'";
}

if (!empty($min_price)) {
    $sql .= " AND product_price >= '$min_price'";
}

if (!empty($max_price)) {
    $sql .= " AND product_price <= '$max_price'";
}

$sql .= " ORDER BY product_id DESC";

$result = mysqli_query($conn, $sql);
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>
<?php include "../includes/security_banner.php"; ?>

<!-- HERO HEADER -->
<div class="container text-center mt-4 mb-5">

    <img src="/student_marketplace/assets/images/logo.png"
         width="100"
         class="mb-3 dashboard-logo">

    <h2 class="fw-bold">
        Welcome back, <?php echo $_SESSION['fullname']; ?>
    </h2>

    <p class="text-muted">
        Discover verified student listings in your campus marketplace
    </p>

</div>

<!-- FILTER SECTION (GLASS WRAPPED) -->
<div class="container mb-4">

    <div class="glass-card p-3">

        <form method="GET">

            <div class="row g-3 align-items-end">

                <div class="col-md-4">
                    <input type="text"
                           name="search"
                           class="form-control browse-input"
                           placeholder="Search products..."
                           value="<?php echo $search; ?>">
                </div>

                <div class="col-md-2">
                    <select name="category" class="form-select browse-input">
                        <option value="">Category</option>
                        <option value="1">Electronics</option>
                        <option value="2">Books</option>
                        <option value="3">Gadgets</option>
                        <option value="4">Furniture</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <select name="condition" class="form-select browse-input">
                        <option value="">Condition</option>
                        <option value="Brand New">Brand New</option>
                        <option value="Refurbished">Refurbished</option>
                        <option value="Fairly Used">Fairly Used</option>
                        <option value="Damaged Parts">Damaged Parts</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <input type="number"
                           name="min_price"
                           class="form-control browse-input"
                           placeholder="Min">
                </div>

                <div class="col-md-2">
                    <input type="number"
                           name="max_price"
                           class="form-control browse-input"
                           placeholder="Max">
                </div>

                <div class="col-12 text-center mt-3">

                    <button class="browse-btn">
                        <i class="bi bi-funnel"></i> Apply Filters
                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<!-- PRODUCT GRID -->
<div class="container mb-5">

    <div class="row g-4">

        <?php if(mysqli_num_rows($result) > 0): ?>

            <?php while($row = mysqli_fetch_assoc($result)): ?>

                <div class="col-lg-3 col-md-6">

                    <div class="browse-card glass-card">

                        <div class="browse-image-wrapper">

                            <img src="../uploads/products/<?php echo $row['product_image']; ?>"
                                 class="browse-image">

                            <span class="condition-badge">
                                <?php echo $row['product_condition']; ?>
                            </span>

                        </div>

                        <div class="browse-body">

                            <h5 class="browse-product-title">
                                <?php echo $row['product_name']; ?>
                            </h5>

                            <p class="browse-description">
                                <?php echo substr($row['product_description'], 0, 80); ?>...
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

                        </div>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="col-12 text-center py-5">

                <div class="glass-card p-5">

                    <h4>No products found</h4>
                    <p class="text-muted">Try adjusting your filters</p>

                </div>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php include "../includes/footer.php"; ?>