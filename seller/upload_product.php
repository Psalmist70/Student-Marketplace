<?php
include "../auth/authorize.php";
include "../config/database.php";

if ($_SESSION['role'] != 'seller') {
    header("Location: ../login.php");
    exit();
}

$message = "";

if (isset($_POST['submit'])) {

    $seller_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $condition = $_POST['condition'];
    $is_damaged = isset($_POST['is_damaged']) ? 1 : 0;

    /*
    |--------------------------------------------------------------------------
    | MULTI IMAGE UPLOAD (2–8 IMAGES)
    |--------------------------------------------------------------------------
    */

    $images = $_FILES['images']['name'];
    $tmp_names = $_FILES['images']['tmp_name'];

    if (count($images) < 2) {
        $message = "Please upload at least 2 images.";
    } elseif (count($images) > 8) {
        $message = "You can upload a maximum of 8 images.";
    } else {

        $first_image = $images[0];

        /*
        |--------------------------------------------------------------------------
        | MOVE FIRST IMAGE (MAIN PRODUCT IMAGE)
        |--------------------------------------------------------------------------
        */

        move_uploaded_file($tmp_names[0], "../uploads/products/" . $first_image);

        /*
        |--------------------------------------------------------------------------
        | INSERT PRODUCT
        |--------------------------------------------------------------------------
        */

        $sql = "INSERT INTO product_listings
        (seller_id, category_id, product_name, product_description, product_price, product_image, product_condition, is_damaged, status)
        VALUES
        ('$seller_id', '$category_id', '$title', '$description', '$price', '$first_image', '$condition', '$is_damaged', 'pending')";

        mysqli_query($conn, $sql);

        $product_id = mysqli_insert_id($conn);

        /*
        |--------------------------------------------------------------------------
        | STORE ADDITIONAL IMAGES
        |--------------------------------------------------------------------------
        */

        for ($i = 1; $i < count($images); $i++) {

            $img_name = $images[$i];

            move_uploaded_file($tmp_names[$i], "../uploads/products/" . $img_name);

            mysqli_query($conn, "
                INSERT INTO product_images (product_id, image_name)
                VALUES ('$product_id', '$img_name')
            ");
        }

        $message = "Product uploaded successfully and pending approval!";
    }
}
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>

<!-- UPLOAD PAGE -->

<section class="section">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-lg-8">

                <div class="upload-card glass-card">

                    <h2 class="fw-bold mb-2">
                        Upload Product
                    </h2>

                    <p class="text-muted mb-4">
                        Add a product to the marketplace. All listings are reviewed before approval.
                    </p>

                    <?php if ($message != ""): ?>

                        <div class="alert alert-info">
                            <?php echo $message; ?>
                        </div>

                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">

                        <!-- PRODUCT NAME -->
                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Product Name
                            </label>

                            <input type="text"
                                   name="title"
                                   class="form-control modern-input"
                                   placeholder="e.g HP Laptop"
                                   required>

                        </div>

                        <!-- DESCRIPTION -->
                        <div class="mb-2">

                            <label class="form-label fw-bold">
                                Description
                            </label>

                            <textarea name="description"
                                      class="form-control modern-input"
                                      rows="4"
                                      required></textarea>

                            <small class="text-muted">
                                Include: brand, type, condition, defects (if any)
                            </small>

                        </div>

                        <!-- PRICE -->
                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Price (₦)
                            </label>

                            <input type="number"
                                   name="price"
                                   class="form-control modern-input"
                                   required>

                        </div>

                        <!-- CATEGORY -->
                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Category
                            </label>

                            <select name="category_id" class="form-control modern-input" required>

                                <option value="">Select Category</option>
                                <option value="1">Electronics</option>
                                <option value="2">Books</option>
                                <option value="3">Gadgets</option>
                                <option value="4">Furniture</option>

                            </select>

                        </div>

                        <!-- CONDITION -->
                        <div class="mb-3">

                            <label class="form-label fw-bold">
                                Condition
                            </label>

                            <select name="condition" class="form-control modern-input" required>

                                <option value="">Select Condition</option>
                                <option value="Brand New">Brand New</option>
                                <option value="Refurbished">Refurbished</option>
                                <option value="Fairly Used">Fairly Used</option>
                                <option value="Damaged Parts">Damaged Parts</option>

                            </select>

                        </div>

                        <!-- DAMAGED -->
                        <div class="mb-3 form-check">

                            <input type="checkbox"
                                   name="is_damaged"
                                   class="form-check-input">

                            <label class="form-check-label">
                                Mark as damaged / broken parts
                            </label>

                        </div>

                        <!-- IMAGES -->
                        <div class="mb-4">

                            <label class="form-label fw-bold">
                                Upload Images (2–8)
                            </label>

                            <input type="file"
                                   name="images[]"
                                   multiple
                                   class="form-control modern-input"
                                   required>

                            <small class="text-muted">
                                First image will be the main product display image
                            </small>

                        </div>

                        <!-- SUBMIT -->
                        <button type="submit"
                                name="submit"
                                class="btn btn-primary w-100 py-2 fw-bold">

                            Upload Product

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

<?php include "../includes/footer.php"; ?>