<?php
include "includes/header.php";
include "includes/navbar.php";
?>

<!-- HERO SECTION -->

<section class="hero-section section">

    <div class="container text-center">

        <h1 class="hero-title">
            Buy & Sell Easily on Campus
        </h1>

        <p class="hero-text mx-auto">
            A secure marketplace built for students to buy,
            sell, and connect effortlessly.
        </p>

        <div class="mt-4">

            <a href="register.php"
               class="btn btn-primary btn-lg me-2">

                Create Account

            </a>

            <a href="browse.php"
               class="btn btn-outline-primary btn-lg">

                Browse Items

            </a>

        </div>

    </div>

</section>

<?php
include "includes/security_banner.php";
?>

<!-- CATEGORY SECTION -->

<section class="bg-white section">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">
                Browse Categories
            </h2>

            <p class="text-muted">
                Explore products across different categories
            </p>

        </div>

        <div class="row g-4">

            <!-- Electronics -->
            <div class="col-md-3">
                <a href="index.php?category=1" class="text-decoration-none">
                    <div class="card p-4 text-center h-100 category-card">

                        <div class="mb-3">
                            <i class="bi bi-laptop fs-1 text-primary"></i>
                        </div>

                        <h4>Electronics</h4>

                        <p class="text-muted">
                            Phones, laptops, accessories and more
                        </p>

                    </div>
                </a>
            </div>

            <!-- Books -->
            <div class="col-md-3">
                <a href="index.php?category=2" class="text-decoration-none">
                    <div class="card p-4 text-center h-100 category-card">

                        <div class="mb-3">
                            <i class="bi bi-book fs-1 text-primary"></i>
                        </div>

                        <h4>Books</h4>

                        <p class="text-muted">
                            Academic books and study materials
                        </p>

                    </div>
                </a>
            </div>

            <!-- Gadgets -->
            <div class="col-md-3">
                <a href="index.php?category=3" class="text-decoration-none">
                    <div class="card p-4 text-center h-100 category-card">

                        <div class="mb-3">
                            <i class="bi bi-headphones fs-1 text-primary"></i>
                        </div>

                        <h4>Gadgets</h4>

                        <p class="text-muted">
                            Smart gadgets and accessories
                        </p>

                    </div>
                </a>
            </div>

            <!-- Furniture -->
            <div class="col-md-3">
                <a href="index.php?category=4" class="text-decoration-none">
                    <div class="card p-4 text-center h-100 category-card">

                        <div class="mb-3">
                            <i class="bi bi-house-door fs-1 text-primary"></i>
                        </div>

                        <h4>Furniture</h4>

                        <p class="text-muted">
                            Chairs, tables, beds and hostel items
                        </p>

                    </div>
                </a>
            </div>

        </div>

    </div>

</section>

<!-- FEATURED PRODUCTS -->

<section class="section">

    <div class="container">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold">
                    Featured Products
                </h2>

                <p class="text-muted">
                    Recently approved marketplace listings
                </p>

            </div>

        </div>

        <?php
        $featured = mysqli_query($conn,
            "SELECT * FROM product_listings
             WHERE status='approved'
             AND is_featured=1
             ORDER BY product_id DESC
             LIMIT 6"
        );
        ?>

        <div class="row g-4">

            <?php if (mysqli_num_rows($featured) > 0): ?>

                <?php while($row = mysqli_fetch_assoc($featured)): ?>

                    <div class="col-md-4">

                        <div class="card p-3 h-100">

                            <img src="uploads/products/<?php echo $row['product_image']; ?>"
                                 class="product-image mb-3"
                                 style="height:200px; object-fit:cover; border-radius:10px;">

                            <h5><?php echo $row['product_name']; ?></h5>

                            <p class="text-muted">
                                <?php echo substr($row['product_description'],0,80); ?>...
                            </p>

                            <div class="d-flex justify-content-between align-items-center">

                                <h5 class="text-primary">
                                    ₦<?php echo number_format($row['product_price']); ?>
                                </h5>

                                <a href="product.php?id=<?php echo $row['id']; ?>"
                                   class="btn btn-primary">
                                    View
                                </a>

                            </div>

                        </div>

                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <div class="col-12 text-center py-5">

                    <h5>No featured products available</h5>
                    <p class="text-muted">
                        Sellers or admin can mark products as featured
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>

</section>

<!-- SYSTEM OBJECTIVES SECTION -->

<section class="bg-white section">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">
                Why This System
            </h2>

            <p class="text-muted">
                What this marketplace is built to achieve
            </p>

        </div>

        <div class="row g-4">

            <!-- OBJECTIVE 1 -->
            <div class="col-md-3">

                <div class="objective-card">

                    <div class="objective-ribbon">
                        Objective 1
                    </div>

                    <h5>Easy Buying & Selling</h5>

                    <p>
                        To provide students with a simple platform where they can buy and sell items without stress.
                    </p>

                </div>

            </div>

            <!-- OBJECTIVE 2 -->
            <div class="col-md-3">

                <div class="objective-card">

                    <div class="objective-ribbon">
                        Objective 2
                    </div>

                    <h5>Secure Marketplace</h5>

                    <p>
                        To ensure all listings are reviewed and approved before being visible to buyers.
                    </p>

                </div>

            </div>

            <!-- OBJECTIVE 3 -->
            <div class="col-md-3">

                <div class="objective-card">

                    <div class="objective-ribbon">
                        Objective 3
                    </div>

                    <h5>Student Connectivity</h5>

                    <p>
                        To connect students within the campus community for easy exchange of goods.
                    </p>

                </div>

            </div>

            <!-- OBJECTIVE 4 -->
            <div class="col-md-3">

                <div class="objective-card">

                    <div class="objective-ribbon">
                        Objective 4
                    </div>

                    <h5>Convenient Access</h5>

                    <p>
                        To provide a fast and mobile-friendly system accessible anytime, anywhere.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="section-alt section">

    <div class="container">

        <div class="row align-items-center g-5">

            <!-- TEXT SIDE -->
            <div class="col-md-6">

                <h2 class="fw-bold mb-3">
                    Sustainability Matters
                </h2>

                <p class="text-muted mb-4">
                    This platform promotes reuse and reduces waste by helping students resell unused items instead of discarding them.
                </p>

                <!-- ICON POINTS -->
                <div class="sustain-item">

                    <div class="sustain-icon">
                        <i class="bi bi-recycle"></i>
                    </div>

                    <div>
                        <h6 class="mb-0">Reduce Campus Waste</h6>
                        <small class="text-muted">Give unused items a second life</small>
                    </div>

                </div>

                <div class="sustain-item">

                    <div class="sustain-icon">
                        <i class="bi bi-cash-coin"></i>
                    </div>

                    <div>
                        <h6 class="mb-0">Affordable Student Economy</h6>
                        <small class="text-muted">Buy cheaper, save more</small>
                    </div>

                </div>

                <div class="sustain-item">

                    <div class="sustain-icon">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>

                    <div>
                        <h6 class="mb-0">Encourage Reuse</h6>
                        <small class="text-muted">Promote circular campus trade</small>
                    </div>

                </div>

            </div>

            <!-- VISUAL SIDE (ICON CARD INSTEAD OF IMAGE) -->
            <div class="col-md-6 text-center">

                <div class="sustain-visual">

                    <div class="big-icon">
                        <i class="bi bi-globe2"></i>
                    </div>

                    <h4 class="mt-3 fw-bold">
                        Building a Greener Campus Economy
                    </h4>

                    <p class="text-muted">
                        Every transaction contributes to sustainability and responsible consumption.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="bg-white section">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">What Makes Us Different</h2>

            <p class="text-muted">
                A marketplace designed specifically for student life
            </p>

        </div>

        <div class="row g-4">

            <!-- CARD 1 -->
            <div class="col-md-3">

                <div class="trust-card">

                    <div class="icon-box">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <h5>Verified Students Only</h5>
                    <p>Only real students can join the platform.</p>

                </div>

            </div>

            <!-- CARD 2 -->
            <div class="col-md-3">

                <div class="trust-card">

                    <div class="icon-box">
                        <i class="bi bi-lightning-charge"></i>
                    </div>

                    <h5>Fast Listings</h5>
                    <p>Upload and publish products in under 2 minutes.</p>

                </div>

            </div>

            <!-- CARD 3 -->
            <div class="col-md-3">

                <div class="trust-card">

                    <div class="icon-box">
                        <i class="bi bi-cash-coin"></i>
                    </div>

                    <h5>No Online Payments</h5>
                    <p>Safe offline transactions between students.</p>

                </div>

            </div>

            <!-- CARD 4 -->
            <div class="col-md-3">

                <div class="trust-card">

                    <div class="icon-box">
                        <i class="bi bi-people"></i>
                    </div>

                    <h5>Campus Community</h5>
                    <p>Buy and sell within your own school network.</p>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="section section-alt">

    <div class="container text-center">

        <h2 class="fw-bold mb-3">
            Built for the Campus Community
        </h2>

        <p class="text-muted mx-auto mb-5" style="max-width:700px;">
            A dedicated digital marketplace designed to support students in connecting, trading, and building a self-sustaining campus economy.
        </p>

        <div class="row g-4">

            <!-- CARD 1 -->
            <div class="col-md-4">

                <div class="campus-card">

                    <div class="campus-icon">
                        <i class="bi bi-mortarboard"></i>
                    </div>

                    <h5>Student Focused</h5>

                    <p>
                        Designed specifically for campus life and student needs.
                    </p>

                </div>

            </div>

            <!-- CARD 2 -->
            <div class="col-md-4">

                <div class="campus-card">

                    <div class="campus-icon">
                        <i class="bi bi-people"></i>
                    </div>

                    <h5>Community Driven</h5>

                    <p>
                        Encourages interaction and trust between students.
                    </p>

                </div>

            </div>

            <!-- CARD 3 -->
            <div class="col-md-4">

                <div class="campus-card">

                    <div class="campus-icon">
                        <i class="bi bi-laptop"></i>
                    </div>

                    <h5>Digital Campus</h5>

                    <p>
                        Bringing modern e-commerce into student environments.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="bg-white section">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="fw-bold">Your Safety is Our Priority</h2>

            <p class="text-muted">
                Every transaction is designed to be secure, transparent, and student-controlled
            </p>

        </div>

        <div class="row g-4">

            <!-- ITEM 1 -->
            <div class="col-md-3">

                <div class="safety-card">

                    <div class="safety-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <h6>Admin Approval</h6>

                    <p>All listings are reviewed before going live.</p>

                </div>

            </div>

            <!-- ITEM 2 -->
            <div class="col-md-3">

                <div class="safety-card">

                    <div class="safety-icon">
                        <i class="bi bi-person-check"></i>
                    </div>

                    <h6>Verified Students</h6>

                    <p>Only real students can access the platform.</p>

                </div>

            </div>

            <!-- ITEM 3 -->
            <div class="col-md-3">

                <div class="safety-card">

                    <div class="safety-icon">
                        <i class="bi bi-cash-coin"></i>
                    </div>

                    <h6>Offline Payment</h6>

                    <p>No online payments — transact safely in person.</p>

                </div>

            </div>

            <!-- ITEM 4 -->
            <div class="col-md-3">

                <div class="safety-card">

                    <div class="safety-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>

                    <h6>Fraud Protection</h6>

                    <p>System monitoring reduces fake or risky listings.</p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- CTA SECTION -->

<section class="section">

    <div class="container">

        <div class="card p-5 text-center">

            <h2 class="fw-bold mb-3">
                Ready to Start Selling?
            </h2>

            <p class="text-muted mb-4">
                Join the student marketplace today and connect with buyers easily.
            </p>

            <div>

                <a href="register.php" class="btn btn-primary btn-lg">
                    Create Account
                </a>

            </div>

        </div>

    </div>

</section>

<?php
include "includes/footer.php";
?>