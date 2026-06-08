
<?php
include "config/database.php";


$error = "";
$success = "";

if (isset($_POST['register'])) {

    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $matric_number = strtoupper(trim($_POST['matric_number']));
    $faculty = mysqli_real_escape_string($conn, $_POST['faculty']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $whatsapp = mysqli_real_escape_string($conn, $_POST['whatsapp']);
    $role = $_POST['role'];

    $password_raw = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // TERMS CHECK
    if (!isset($_POST['terms'])) {

        $error = "You must agree to the Terms and Privacy Policy.";

    }

    // PASSWORD MATCH
    elseif ($password_raw != $confirm_password) {

        $error = "Passwords do not match.";

    }

    // PASSWORD LENGTH
    elseif (strlen($password_raw) < 8) {

        $error = "Password must be at least 8 characters.";

    }

    else {

        $password = password_hash($password_raw, PASSWORD_DEFAULT);

        // CHECK MATRIC
        $check = "SELECT * FROM users
                  WHERE matric_number='$matric_number'
                  OR email='$email'";

        $result = mysqli_query($conn, $check);

        if (mysqli_num_rows($result) > 0) {

            $error = "Matric number or email already exists.";

        } else {

            $sql = "INSERT INTO users
            (
                fullname,
                matric_number,
                faculty,
                department,
                email,
                phone,
                whatsapp_number,
                password,
                role
            )

            VALUES
            (
                '$fullname',
                '$matric_number',
                '$faculty',
                '$department',
                '$email',
                '$phone',
                '$whatsapp',
                '$password',
                '$role'
            )";

            if (mysqli_query($conn, $sql)) {

                $success = "Registration successful. You can now login.";

            } else {

                $error = "Error: " . mysqli_error($conn);

            }
        }
    }
}
?>

<?php include "includes/header.php"; ?>

<section class="auth-section">

    <div class="auth-card">

        <div class="row g-0">

            <!-- LEFT SIDE -->

            <div class="col-lg-6">

                <div class="auth-left">

                    <div class="text-center">

                        <img src="assets/images/logo.png"
                             class="auth-logo mb-4">

                        <h1>Create Account</h1>

                        <p>
                            Join the trusted student marketplace community.
                        </p>

                    </div>

                    <!-- KPI BOX -->

                    <div class="kpi-container mt-5">

                        <div class="kpi-item">
                            ✔ Verified students only
                        </div>

                        <div class="kpi-item">
                            ✔ No online payment risks
                        </div>

                        <div class="kpi-item">
                            ✔ Safe student-to-student trading
                        </div>

                        <div class="kpi-item">
                            ✔ List products within minutes
                        </div>

                        <div class="kpi-item">
                            ✔ Secure encrypted platform
                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT SIDE -->

            <div class="col-lg-6">

                <div class="auth-right">

                    <h2 class="auth-title">
                        Register
                    </h2>

                    <p class="auth-subtitle">
                        Create your marketplace account
                    </p>

                    <!-- SUCCESS -->

                    <?php if($success != ""): ?>

                        <div class="success-message mb-3">
                            <?php echo $success; ?>
                        </div>

                    <?php endif; ?>

                    <!-- ERROR -->

                    <?php if($error != ""): ?>

                        <div class="error-message mb-3">
                            <?php echo $error; ?>
                        </div>

                    <?php endif; ?>

                    <form method="POST" id="registerForm">

                        <!-- FULL NAME -->

                        <div class="mb-3">

                            <label>
                                Full Name ✳️
                            </label>

                            <input type="text"
                                   name="fullname"
                                   class="form-control"
                                   required>

                            <small>
                                Enter your official school name.
                            </small>

                        </div>

                        <!-- MATRIC -->

                        <div class="mb-3">

                            <label>
                                Matric Number ✳️
                            </label>

                            <input type="text"
                                   name="matric_number"
                                   id="matric_number"
                                   class="form-control"
                                   required>

                            <small>
                                Example: CSC/2017/168
                            </small>

                        </div>

                        <!-- FACULTY -->

                        <div class="mb-3">

                            <label>
                                Faculty ✳️
                            </label>

                            <input type="text"
                                   name="faculty"
                                   class="form-control"
                                   required>

                        </div>

                        <!-- DEPARTMENT -->

                        <div class="mb-3">

                            <label>
                                Department ✳️
                            </label>

                            <input type="text"
                                   name="department"
                                   class="form-control"
                                   required>

                        </div>

                        <!-- EMAIL -->

                        <div class="mb-3">

                            <label>
                                Email Address ✳️
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   required>

                        </div>

                        <!-- PHONE -->

                        <div class="mb-3">

                            <label>
                                Phone Number ✳️
                            </label>

                            <input type="text"
                                   name="phone"
                                   class="form-control"
                                   required>

                        </div>

                        <!-- WHATSAPP -->

                        <div class="mb-3">

                            <label>
                                WhatsApp Number ✳️
                            </label>

                            <input type="text"
                                   name="whatsapp"
                                   class="form-control"
                                   required>

                        </div>

                        <!-- ROLE -->

                        <label class="mb-2">
                            Select Role ✳️
                        </label>

                        <div class="role-selector">

                            <label class="role-option">

                                <input type="radio"
                                       name="role"
                                       value="buyer"
                                       checked>

                                <div class="role-box">

                                    <i class="bi bi-person"></i>
                                    Buyer

                                </div>

                            </label>

                            <label class="role-option">

                                <input type="radio"
                                       name="role"
                                       value="seller">

                                <div class="role-box">

                                    <i class="bi bi-shop"></i>
                                    Seller

                                </div>

                            </label>

                        </div>

                        <!-- PASSWORD -->

                        <div class="mb-3 mt-4 password-wrapper">

                            <label>
                                Password ✳️
                            </label>

                            <input type="password"
                                   name="password"
                                   id="registerPassword"
                                   class="form-control"
                                   required>

                            <span class="toggle-password"
                                  onclick="toggleRegisterPassword()">

                                <i class="bi bi-eye"></i>

                            </span>

                            <small>
                                Password must contain at least 8 characters.
                            </small>

                        </div>

                        <!-- CONFIRM PASSWORD -->

                        <div class="mb-3 password-wrapper">

                            <label>
                                Confirm Password ✳️
                            </label>

                            <input type="password"
                                   name="confirm_password"
                                   id="confirmPassword"
                                   class="form-control"
                                   required>

                        </div>

                        <!-- TERMS -->

                        <div class="form-check mt-4">

                            <input class="form-check-input"
                                   type="checkbox"
                                   name="terms"
                                   required>

                            <label class="form-check-label">

                                I agree to the
                                Terms of Use
                                and Privacy Policy

                            </label>

                        </div>

                        <!-- BUTTON -->

                        <button type="submit"
                                name="register"
                                class="auth-btn mt-4">

                            <i class="bi bi-person-plus-fill"></i>
                            Create Account

                        </button>

                        <!-- SECURITY NOTE -->

                        <p class="secure-note mt-4">

                            🔒 Your information is securely encrypted and protected.

                        </p>

                    </form>

                    <div class="mt-4 text-center">

                        Already have an account?

                        <a href="login.php" class="auth-link">
                            Login
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<script>

document.getElementById("matric_number").addEventListener("input", function () {

    let value = this.value.toUpperCase();

    value = value.replace(/\s+/g, '');

    this.value = value;

});

</script>

<?php include "includes/footer.php"; ?>

