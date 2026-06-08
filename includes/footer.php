<footer class="site-footer">

    <div class="container">

        <div class="row g-4">

            <!-- BRAND -->
            <div class="col-md-4">

                <h4 class="footer-title">
                    Student Marketplace
                </h4>

                <p>
                    A secure platform where students can buy, sell, and connect easily within their campus community.
                </p>

            </div>

            <!-- QUICK LINKS -->
            <div class="col-md-4">

                <h5 class="footer-heading">Quick Links</h5>

                <ul class="footer-links">

                    <li><a href="index.php">Home</a></li>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>

                </ul>

            </div>

            <!-- CONTACT -->
            <div class="col-md-4">

                <h5 class="footer-heading">Contact</h5>

                <p>Email: support@studentmarketplace.com</p>
                <p>Campus Trading System</p>

            </div>

        </div>

        <hr style="opacity:0.2;">

        <div class="text-center">

            <p class="mb-0">
                © <?php echo date("Y"); ?> Student Marketplace. All rights reserved.
            </p>

        </div>

    </div>

</footer>

<script>
function togglePassword() {

    const input = document.getElementById("password");

    if (input.type === "password") {
        input.type = "text";
    } else {
        input.type = "password";
    }
}

function toggleRegisterPassword() {

    const input = document.getElementById("registerPassword");

    if (input.type === "password") {
        input.type = "text";
    } else {
        input.type = "password";
    }
}
</script>