<?php
include "../auth/authorize.php";
include "../config/database.php";

$seller_id = $_SESSION['user_id'];

$sql = "SELECT * FROM notifications
        WHERE user_id='$seller_id'
        ORDER BY created_at DESC";

$result = mysqli_query($conn, $sql);
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h3 class="fw-bold">Notifications</h3>

        <span class="text-muted small">
            System updates & alerts
        </span>

    </div>

    <div class="glass-card p-3">

        <?php if (mysqli_num_rows($result) == 0): ?>

            <div class="text-center text-muted p-4">
                No notifications yet
            </div>

        <?php else: ?>

            <?php while($row = mysqli_fetch_assoc($result)) { ?>

                <div class="notification-item p-3 border-bottom">

                    <div class="d-flex justify-content-between">

                        <div>

                            <i class="bi bi-bell-fill text-primary me-2"></i>

                            <?php echo $row['message']; ?>

                        </div>

                        <small class="text-muted">
                            <?php echo date("M d, H:i", strtotime($row['created_at'])); ?>
                        </small>

                    </div>

                </div>

            <?php } ?>

        <?php endif; ?>

    </div>

</div>

<?php include "../includes/footer.php"; ?>