<?php
include "../auth/authorize.php";
include "../config/database.php";

$user_id = $_SESSION['user_id'];

/*
|--------------------------------------------------------------------------
| MARK AS READ (optional trigger)
|--------------------------------------------------------------------------
*/
if (isset($_GET['read'])) {

    $nid = intval($_GET['read']);

    mysqli_query($conn, "
        UPDATE notifications
        SET is_read = 1
        WHERE id='$nid' AND user_id='$user_id'
    ");
}

/*
|--------------------------------------------------------------------------
| FETCH NOTIFICATIONS
|--------------------------------------------------------------------------
*/

$sql = "
SELECT * FROM notifications
WHERE user_id='$user_id'
ORDER BY created_at DESC
";

$result = mysqli_query($conn, $sql);
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/navbar.php"; ?>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h3 class="fw-bold mb-0">Notifications</h3>

        <span class="text-muted small">
            Your latest updates
        </span>

    </div>

    <?php if (mysqli_num_rows($result) == 0): ?>

        <div class="glass-card p-4 text-center">

            <i class="bi bi-bell-slash fs-1 text-muted"></i>

            <h5 class="mt-2">No notifications yet</h5>

            <p class="text-muted mb-0">
                When something happens, you’ll see it here.
            </p>

        </div>

    <?php else: ?>

        <div class="row g-3">

            <?php while($row = mysqli_fetch_assoc($result)) { ?>

                <div class="col-md-12">

                    <div class="glass-card p-3 d-flex justify-content-between align-items-start">

                        <div>

                            <p class="
                                mb-1
                                <?php echo $row['is_read'] ? '' : 'fw-bold text-primary'; ?>
                            ">

                                <?php echo $row['message']; ?>

                            </p>

                            <small class="text-muted">
                                <?php echo $row['created_at']; ?>
                            </small>

                        </div>

                        <?php if (!$row['is_read']) { ?>

                            <a href="?read=<?php echo $row['id']; ?>"
                               class="btn btn-sm btn-outline-primary">

                                Mark as read

                            </a>

                        <?php } else { ?>

                            <span class="badge bg-secondary">
                                Read
                            </span>

                        <?php } ?>

                    </div>

                </div>

            <?php } ?>

        </div>

    <?php endif; ?>

</div>

<?php include "../includes/footer.php"; ?>