<?php
include "../auth/authorize.php";
include "../config/database.php";

if ($_SESSION['role'] != 'seller') {
    header("Location: ../login.php");
    exit();
}

$id = intval($_GET['id']);

// FETCH PRODUCT
$product = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT * FROM product_listings WHERE product_id='$id'"
));

if (!$product) {
    echo "Product not found.";
    exit();
}

// UPDATE PRODUCT
if (isset($_POST['update'])) {

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];

    // image update
    if (!empty($_FILES['image']['name'])) {

        $image = time() . "_" . $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        $folder = "../uploads/products/" . $image;

        move_uploaded_file($tmp, $folder);

        $sql = "UPDATE product_listings SET
                product_name='$title',
                product_description='$description',
                product_price='$price',
                category_id='$category_id',
                product_image='$image',
                status='pending'
                WHERE product_id='$id'";

    } else {

        $sql = "UPDATE product_listings SET
                product_name='$title',
                product_description='$description',
                product_price='$price',
                category_id='$category_id',
                status='pending'
                WHERE product_id='$id'";
    }

    mysqli_query($conn, $sql);

    header("Location: products.php");
    exit();
}
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>
<?php include "../includes/security_banner.php"; ?>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="glass-card p-4">

                <h3 class="fw-bold mb-1">Edit Product</h3>

                <p class="text-muted mb-4">
                    Update your product details. Any changes will require admin approval again.
                </p>

                <form method="POST" enctype="multipart/form-data">

                    <!-- TITLE -->
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text"
                               name="title"
                               class="form-control"
                               value="<?php echo $product['product_name']; ?>"
                               required>
                    </div>

                    <!-- DESCRIPTION -->
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description"
                                  class="form-control"
                                  rows="4"
                                  required><?php echo $product['product_description']; ?></textarea>

                        <small class="text-muted">
                            Include brand, type, condition, and key details.
                        </small>
                    </div>

                    <!-- PRICE -->
                    <div class="mb-3">
                        <label class="form-label">Price (₦)</label>
                        <input type="number"
                               name="price"
                               class="form-control"
                               value="<?php echo $product['product_price']; ?>"
                               required>
                    </div>

                    <!-- CATEGORY -->
                    <div class="mb-3">
                        <label class="form-label">Category</label>

                        <select name="category_id" class="form-control" required>

                            <option value="1" <?php if($product['category_id']==1) echo "selected"; ?>>
                                Electronics
                            </option>

                            <option value="2" <?php if($product['category_id']==2) echo "selected"; ?>>
                                Books
                            </option>

                            <option value="3" <?php if($product['category_id']==3) echo "selected"; ?>>
                                Gadgets
                            </option>

                            <option value="4" <?php if($product['category_id']==4) echo "selected"; ?>>
                                Furniture
                            </option>

                        </select>
                    </div>

                    <!-- IMAGE -->
                    <div class="mb-3">

                        <label class="form-label">Current Image</label><br>

                        <img src="../uploads/products/<?php echo $product['product_image']; ?>"
                             class="img-fluid rounded mb-3"
                             style="max-height:180px; object-fit:cover;">

                        <input type="file"
                               name="image"
                               class="form-control">

                        <small class="text-muted">
                            Uploading a new image will reset approval status.
                        </small>

                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                            name="update"
                            class="btn btn-primary w-100">

                        Update Product

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php include "../includes/footer.php"; ?>