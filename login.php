<?php
session_start();
include "config/database.php";

$error = "";

if (isset($_POST['login'])) {

    // ✅ NOW USING MATRIC NUMBER
    $matric_number = strtoupper(trim($_POST['matric_number']));
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE matric_number='$matric_number'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $user = mysqli_fetch_assoc($result);

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['fullname'] = $user['fullname'];

            if ($user['role'] == 'buyer') {
                header("Location: buyer/dashboard.php");
                exit();
            } elseif ($user['role'] == 'seller') {
                header("Location: seller/dashboard.php");
                exit();
            } else {
                header("Location: admin/dashboard.php");
                exit();
            }

        } else {
            $error = "Invalid password";
        }

    } else {
        $error = "Matric number not found";
    }
}
?>

<?php include "includes/header.php"; ?>

<section class="auth-section">

    <div class="auth-card">

        <div class="row g-0">

            <!-- LEFT SIDE (KPI + BRAND) -->

            <div class="col-lg-6">

                <div class="auth-left text-center">

                    <img src="assets/images/logo.png"
                         class="auth-logo mb-4">

                    <h1>Welcome Back</h1>

                    <p>
                        Login to continue buying and selling within your verified student marketplace.
                    </p>

                    <!-- KPI LIST -->

                    <div class="kpi-container mt-5 text-start">

                        <div class="kpi-item">
                            ✔ Secure student login system
                        </div>

                        <div class="kpi-item">
                            ✔ Verified marketplace access only
                        </div>

                        <div class="kpi-item">
                            ✔ Safe trading environment
                        </div>

                        <div class="kpi-item">
                            ✔ Fast product browsing
                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT SIDE (FORM) -->

            <div class="col-lg-6">

                <div class="auth-right">

                    <h2 class="auth-title">Login</h2>

                    <p class="auth-subtitle">
                        Access your account
                    </p>

                    <!-- ERROR MESSAGE -->

                    <?php if($error != ""): ?>
                        <div class="error-message mb-3">
                            <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" id="loginForm">

                        <!-- MATRIC NUMBER -->

                        <div class="mb-4">

                            <label>Matric Number ✳️</label>

                            <input type="text"
                                name="matric_number"
                                class="form-control"
                                placeholder="e.g CSC/2017/168"
                                required>

                            <small>
                                Enter your official matric number used during registration.
                            </small>

                        </div>

                        <!-- PASSWORD -->

                        <div class="mb-4 password-wrapper">

                            <label>Password ✳️</label>

                            <input type="password"
                                   name="password"
                                   id="password"
                                   class="form-control"
                                   placeholder="Enter your password"
                                   required>

                            <span class="toggle-password"
                                  onclick="togglePassword()">

                                <i class="bi bi-eye"></i>

                            </span>

                        </div>

                        <!-- LOGIN BUTTON -->

                        <button type="submit"
                                name="login"
                                class="auth-btn">

                            <i class="bi bi-box-arrow-in-right"></i>
                            Login

                        </button>

                    </form>

                    <!-- FOOTER LINK -->

                    <div class="mt-4 text-center">

                        Don't have an account?

                        <a href="register.php" class="auth-link">
                            Create Account
                        </a>

                    </div>

                    <!-- SECURITY NOTE -->

                    <p class="secure-note mt-4">
                        🔒 Your login is encrypted and securely protected.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<?php include "includes/footer.php"; ?>