<?php
include __DIR__ . "/../config/database.php";

$user_id = $_SESSION['user_id'] ?? null;
$role = $_SESSION['role'] ?? null;
$fullname = $_SESSION['fullname'] ?? null;

// notifications (only if logged in)
$notif_count = 0;
$notifications = [];

if ($user_id) {

    $notif_count = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT COUNT(*) as total FROM notifications
         WHERE user_id='$user_id' AND is_read=0"
    ))['total'];

    $notifications = mysqli_query($conn,
        "SELECT * FROM notifications
         WHERE user_id='$user_id'
         ORDER BY created_at DESC LIMIT 5"
    );
}
?>

<nav class="navbar navbar-expand-lg custom-navbar">

    <div class="container">

        <!-- BRAND -->
        <a class="navbar-brand d-flex align-items-center fw-bold"
           href="/student_marketplace/">

            <img src="/student_marketplace/assets/images/logo.png"
                 alt="Logo"
                 class="navbar-logo">

            Student Marketplace

        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a class="nav-link" href="/student_marketplace/index.php">Home</a>
                </li>

                <?php if (!$user_id): ?>

                    <li class="nav-item">
                        <a class="nav-link" href="/student_marketplace/login.php">Login</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="/student_marketplace/register.php">Register</a>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="nav-link"
                           href="/student_marketplace/<?php echo $role; ?>/dashboard.php">
                            Dashboard
                        </a>
                    </li>

                    <!-- NOTIFICATIONS -->
                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">

                            🔔

                            <?php if ($notif_count > 0): ?>
                                <span class="badge bg-danger">
                                    <?php echo $notif_count; ?>
                                </span>
                            <?php endif; ?>

                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">

                            <?php while($n = mysqli_fetch_assoc($notifications)) { ?>

                                <li>
                                    <a class="dropdown-item <?php echo $n['is_read'] ? '' : 'fw-bold'; ?>"
                                       href="/student_marketplace/notifications/mark_read.php?id=<?php echo $n['id']; ?>">

                                        <?php echo $n['message']; ?>

                                    </a>
                                </li>

                            <?php } ?>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item"
                                   href="/student_marketplace/notifications/index.php">
                                    View All
                                </a>
                            </li>

                        </ul>

                    </li>

                    <li class="nav-item">
                        <span class="nav-link text-white fw-bold">
                            👤 <?php echo $fullname; ?>
                        </span>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-warning"
                           href="/student_marketplace/logout.php">
                            Logout
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                            href="/student_marketplace/buyer/wishlist.php">

                            <i class="bi bi-heart"></i>
                            Wishlist

                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                            href="/student_marketplace/messages/inbox.php">

                            <i class="bi bi-heart"></i>
                            Messages

                        </a>
                    </li>

                <?php endif; ?>

            </ul>

        </div>

    </div>

</nav>