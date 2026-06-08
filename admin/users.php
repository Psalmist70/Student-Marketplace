<?php
include "../auth/authorize.php";
include "../config/database.php";

if ($_SESSION['role'] != 'admin') {

    header("Location: ../login.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| SEARCH
|--------------------------------------------------------------------------
*/

$search = isset($_GET['search']) ? $_GET['search'] : '';

/*
|--------------------------------------------------------------------------
| QUERY
|--------------------------------------------------------------------------
*/

$sql = "
SELECT *
FROM users
WHERE fullname LIKE '%$search%'
OR matric_number LIKE '%$search%'
OR department LIKE '%$search%'
ORDER BY user_id DESC
";

$result = mysqli_query($conn, $sql);

/*
|--------------------------------------------------------------------------
| STATS
|--------------------------------------------------------------------------
*/

$total_users = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM users"));

$total_buyers = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM users WHERE role='buyer'"));

$total_sellers = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM users WHERE role='seller'"));

$total_admins = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM users WHERE role='admin'"));
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>
<?php include "../includes/security_banner.php"; ?>

<section class="section">

    <div class="container">

        <!-- HEADER -->

        <div class="glass-card admin-header mb-4">

            <h2 class="fw-bold mb-2">
                User Management
            </h2>

            <p class="text-muted mb-0">
                Monitor students, buyers, sellers, and administrators.
            </p>

        </div>

        <!-- STATISTICS -->

        <div class="row g-4 mb-4">

            <div class="col-md-3">

                <div class="glass-card stats-card">

                    <h3><?php echo $total_users; ?></h3>

                    <p>Total Users</p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="glass-card stats-card">

                    <h3><?php echo $total_buyers; ?></h3>

                    <p>Buyers</p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="glass-card stats-card">

                    <h3><?php echo $total_sellers; ?></h3>

                    <p>Sellers</p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="glass-card stats-card">

                    <h3><?php echo $total_admins; ?></h3>

                    <p>Admins</p>

                </div>

            </div>

        </div>

        <!-- SEARCH -->

        <div class="glass-card p-3 mb-4">

            <form method="GET">

                <div class="row g-3 align-items-center">

                    <div class="col-md-10">

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search by name, matric number or department..."
                               value="<?php echo $search; ?>">

                    </div>

                    <div class="col-md-2">

                        <button class="btn btn-primary w-100">

                            <i class="bi bi-search"></i>
                            Search

                        </button>

                    </div>

                </div>

            </form>

        </div>

        <!-- USERS GRID -->

        <div class="row g-4">

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <div class="col-lg-4 col-md-6">

                    <div class="glass-card user-card h-100">

                        <!-- TOP -->

                        <div class="user-top">

                            <div class="user-avatar">

                                <?php
                                echo strtoupper(substr($row['fullname'],0,1));
                                ?>

                            </div>

                            <?php
                            $role = $row['role'];

                            if($role == "admin"){
                                $badge = "danger";
                            } elseif($role == "seller"){
                                $badge = "success";
                            } else {
                                $badge = "primary";
                            }
                            ?>

                            <span class="badge bg-<?php echo $badge; ?>">

                                <?php echo ucfirst($role); ?>

                            </span>

                        </div>

                        <!-- BODY -->

                        <div class="p-3">

                            <h5 class="fw-bold mb-1">

                                <?php echo $row['fullname']; ?>

                            </h5>

                            <p class="text-muted small mb-3">

                                <?php echo $row['email']; ?>

                            </p>

                            <!-- INFO -->

                            <div class="user-info">

                                <p>

                                    <strong>Matric:</strong>
                                    <?php echo $row['matric_number']; ?>

                                </p>

                                <p>

                                    <strong>Faculty:</strong>
                                    <?php echo $row['faculty']; ?>

                                </p>

                                <p>

                                    <strong>Department:</strong>
                                    <?php echo $row['department']; ?>

                                </p>

                                <p>

                                    <strong>Phone:</strong>
                                    <?php echo $row['phone']; ?>

                                </p>

                                <p>

                                    <strong>WhatsApp:</strong>
                                    <?php echo $row['whatsapp_number']; ?>

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            <?php } ?>

        </div>

    </div>

</section>

<?php include "../includes/footer.php"; ?>