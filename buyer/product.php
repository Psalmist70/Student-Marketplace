<?php
include "../config/database.php";
include "../includes/header.php";
include "../includes/navbar.php";
include "../includes/security_banner.php";

if (isset($_POST['submit_review'])) {

    $buyer_id = $_SESSION['user_id'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    $seller_id = $product['seller_id'];
    $product_id = $product['product_id'];

    // prevent duplicate spam review
    $check = mysqli_query($conn, "
        SELECT * FROM product_reviews
        WHERE buyer_id='$buyer_id' AND product_id='$product_id'
    ");

    if (mysqli_num_rows($check) == 0) {

        mysqli_query($conn, "
            INSERT INTO product_reviews
            (product_id, buyer_id, seller_id, rating, comment)
            VALUES
            ('$product_id', '$buyer_id', '$seller_id', '$rating', '$comment')
        ");
    }
}

if (isset($_POST['save_item'])) {

    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['wishlist_product_id'];

    // prevent duplicates
    $check = mysqli_query($conn, "
        SELECT * FROM wishlist
        WHERE user_id='$user_id'
        AND product_id='$product_id'
    ");

    if (mysqli_num_rows($check) == 0) {

        mysqli_query($conn, "
            INSERT INTO wishlist (user_id, product_id)
            VALUES ('$user_id', '$product_id')
        ");
    }
}

/*
|--------------------------------------------------------------------------
| VALIDATE PRODUCT ID
|--------------------------------------------------------------------------
*/

if (!isset($_GET['id'])) {

    echo "<div class='container mt-5'><h3>Product not found</h3></div>";
    include "../includes/footer.php";
    exit();
}

$id = $_GET['id'];

/*
|--------------------------------------------------------------------------
| FETCH PRODUCT + SELLER INFO
|--------------------------------------------------------------------------
*/

$sql = "
SELECT p.*, u.fullname, u.phone, u.whatsapp_number, u.department, u.faculty, u.matric_number
FROM product_listings p
JOIN users u ON p.seller_id = u.user_id
WHERE p.product_id='$id' AND p.status='approved'
LIMIT 1
";

$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

if (!$product) {

    echo "<div class='container mt-5'><h3>Product not available</h3></div>";
    include "../includes/footer.php";
    exit();
}

/*
|--------------------------------------------------------------------------
| PRODUCT IMAGES (GALLERY)
|--------------------------------------------------------------------------
*/

$images = mysqli_query($conn, "
SELECT * FROM product_images WHERE product_id='$id'
");
?>

<!-- PRODUCT PAGE -->

<section class="section product-page">

    <div class="container">

        <div class="row g-5">

            <!-- LEFT SIDE - IMAGE GALLERY -->
            <div class="col-md-6">

                <div class="glass-card p-3">

                    <img id="mainImage"
                         src="../uploads/products/<?php echo $product['product_image']; ?>"
                         class="img-fluid rounded main-product-image mb-3">

                    <div class="d-flex gap-2 flex-wrap">

                        <!-- MAIN IMAGE THUMB -->
                        <img onclick="changeImage(this)"
                             src="../uploads/products/<?php echo $product['product_image']; ?>"
                             class="thumb active">

                        <?php while($img = mysqli_fetch_assoc($images)): ?>

                            <img onclick="changeImage(this)"
                                 src="../uploads/products/<?php echo $img['image_name']; ?>"
                                 class="thumb">

                        <?php endwhile; ?>

                    </div>

                </div>

            </div>

            <!-- RIGHT SIDE - DETAILS -->
            <div class="col-md-6">

                <h2 class="fw-bold">
                    <?php echo $product['product_name']; ?>
                </h2>

                <h3 class="text-primary fw-bold">
                    ₦<?php echo number_format($product['product_price']); ?>
                </h3>

                <p class="text-muted mt-3">
                    <?php echo $product['product_description']; ?>
                </p>

                <div class="mb-3">

                    <span class="badge bg-primary">
                        <?php echo $product['product_condition']; ?>
                    </span>

                    <?php if ($product['is_damaged'] == 1): ?>
                        <span class="badge bg-danger">
                            Damaged Parts
                        </span>
                    <?php endif; ?>

                </div>

                <hr>

                <!-- SELLER INFO -->
                <div class="seller-box">

                    <h5 class="fw-bold mb-3">
                        Seller Information
                    </h5>

                    <p><b>Name:</b> <?php echo $product['fullname']; ?></p>
                    <p><b>Department:</b> <?php echo $product['department']; ?></p>
                    <p><b>Faculty:</b> <?php echo $product['faculty']; ?></p>
                    <p><b>Matric:</b> <?php echo $product['matric_number']; ?></p>
                    <p><b>Phone:</b> <?php echo $product['phone']; ?></p>
                    <p><b>WhatsApp:</b> <?php echo $product['whatsapp_number']; ?></p>

                </div>

                <hr>

                <!-- ACTIONS -->
                <div class="mt-3">

                    <?php if (!isset($_SESSION['user_id'])): ?>

                        <div class="alert alert-warning glass-alert">
                            You must be logged in to contact the seller or make enquiries.
                        </div>

                        <a href="../register.php" class="btn btn-primary w-100">
                            Register to Continue
                        </a>

                    <?php else: ?>

                        <a href="https://wa.me/<?php echo $product['whatsapp_number']; ?>"
                           class="btn btn-success w-100 mb-2">

                            Contact Seller on WhatsApp

                        </a>
                        
                        <form method="POST" class="mt-2">

                            <input type="hidden"
                                name="wishlist_product_id"
                                value="<?php echo $product['product_id']; ?>">

                            <button type="submit"
                                    name="save_item"
                                    class="btn btn-outline-danger w-100">

                                <i class="bi bi-heart"></i>
                                Save Item

                            </button>

                        </form>

                        <button class="btn btn-outline-primary w-100">
                            Leave a Review
                        </button>

                    <?php endif; ?>

                    <a href="dashboard.php"
                       class="btn btn-secondary w-100 mt-3">

                        Back to Marketplace

                    </a>

                </div>

                <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'buyer'): ?>

                <hr>

                <div class="review-box glass-card p-3 mt-4">

                    <h5 class="fw-bold mb-3">Leave a Review</h5>

                    <form method="POST">

                        <div class="mb-2">

                            <label>Rating</label>

                            <select name="rating" class="form-control" required>
                                <option value="">Select Rating</option>
                                <option value="5">⭐⭐⭐⭐⭐ - Excellent</option>
                                <option value="4">⭐⭐⭐⭐ - Good</option>
                                <option value="3">⭐⭐⭐ - Fair</option>
                                <option value="2">⭐⭐ - Poor</option>
                                <option value="1">⭐ - Very Bad</option>
                            </select>

                        </div>

                        <div class="mb-2">

                            <label>Comment</label>

                            <textarea name="comment"
                                    class="form-control"
                                    rows="3"
                                    required></textarea>

                        </div>

                        <button type="submit"
                                name="submit_review"
                                class="btn btn-primary w-100">

                            Submit Review

                        </button>

                    </form>

                </div>

                <?php endif; ?>

                <hr>

                <h4 class="fw-bold mt-4">Customer Reviews</h4>

                <?php
                $reviews = mysqli_query($conn, "
                SELECT r.*, u.fullname
                FROM product_reviews r
                JOIN users u ON r.buyer_id = u.user_id
                WHERE r.product_id='$id'
                ORDER BY r.review_id DESC
                ");

                $avg = mysqli_fetch_assoc(mysqli_query($conn, "
                SELECT AVG(rating) as avg_rating
                FROM product_reviews
                WHERE product_id='$id'
                "))['avg_rating'];
                ?>

                <p class="text-muted">
                    Average Rating: ⭐ <?php echo round($avg, 1); ?>/5
                </p>

                <?php if (mysqli_num_rows($reviews) > 0): ?>

                    <?php while($rev = mysqli_fetch_assoc($reviews)): ?>

                        <div class="review-item glass-card p-3 mb-2">

                            <b><?php echo $rev['fullname']; ?></b>

                            <div>
                                ⭐ <?php echo $rev['rating']; ?>/5
                            </div>

                            <p class="text-muted mb-0">
                                <?php echo $rev['comment']; ?>
                            </p>

                        </div>

                    <?php endwhile; ?>

                <?php else: ?>

                    <p class="text-muted">No reviews yet.</p>

                <?php endif; ?>

            </div>

        </div>

    </div>

</section>

<?php include "../includes/footer.php"; ?>

<script>
function changeImage(el){
    document.getElementById("mainImage").src = el.src;

    document.querySelectorAll(".thumb").forEach(img=>{
        img.classList.remove("active");
    });

    el.classList.add("active");
}
</script>