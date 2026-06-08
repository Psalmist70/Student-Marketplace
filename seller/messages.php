<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

include "../includes/header.php";
include "../includes/navbar.php";

$my_id = $_SESSION['user_id'];

/*
|--------------------------------------------------------------------------
| GET CHAT LIST (BOTH SIDES)
|--------------------------------------------------------------------------
*/

$sql = "
SELECT DISTINCT 
    CASE 
        WHEN sender_id = '$my_id' THEN receiver_id
        ELSE sender_id
    END AS chat_user
FROM messages
WHERE sender_id='$my_id' OR receiver_id='$my_id'
";

$result = mysqli_query($conn, $sql);
?>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h3 class="fw-bold mb-0">Messages</h3>

        <span class="text-muted small">
            Your conversations
        </span>

    </div>

    <?php if (mysqli_num_rows($result) == 0): ?>

        <div class="glass-card p-4 text-center">

            <i class="bi bi-chat-dots fs-1 text-muted"></i>

            <h5 class="mt-2">No messages yet</h5>

            <p class="text-muted mb-0">
                Start a conversation by contacting a seller.
            </p>

        </div>

    <?php else: ?>

        <div class="row g-3">

            <?php while($row = mysqli_fetch_assoc($result)) { 

                $chat_user = $row['chat_user'];

                // GET LAST MESSAGE
                $last = mysqli_fetch_assoc(mysqli_query($conn,
                    "SELECT message FROM messages 
                     WHERE (sender_id='$my_id' AND receiver_id='$chat_user')
                     OR (sender_id='$chat_user' AND receiver_id='$my_id')
                     ORDER BY created_at DESC LIMIT 1"
                ));
            ?>

                <div class="col-md-12">

                    <a href="../messages/chat.php?seller_id=<?php echo $chat_user; ?>"
                       class="text-decoration-none">

                        <div class="glass-card p-3 d-flex justify-content-between align-items-center">

                            <div class="d-flex align-items-center gap-3">

                                <!-- AVATAR -->
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                                     style="width:45px;height:45px;font-weight:bold;">

                                    <?php echo substr($chat_user, 0, 2); ?>

                                </div>

                                <!-- INFO -->
                                <div>

                                    <h6 class="mb-1 text-dark">
                                        User #<?php echo $chat_user; ?>
                                    </h6>

                                    <small class="text-muted">
                                        <?php echo substr($last['message'], 0, 40); ?>...
                                    </small>

                                </div>

                            </div>

                            <i class="bi bi-chevron-right text-muted"></i>

                        </div>

                    </a>

                </div>

            <?php } ?>

        </div>

    <?php endif; ?>

</div>

<?php include "../includes/footer.php"; ?>