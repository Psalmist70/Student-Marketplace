<?php
include "../auth/authorize.php";
include "../config/database.php";
include "../includes/header.php";
include "../includes/navbar.php";

$my_id = $_SESSION['user_id'];

/*
|--------------------------------------------------------------------------
| GET CONVERSATIONS (LATEST MESSAGE PER USER PAIR)
|--------------------------------------------------------------------------
*/

$sql = "
SELECT m1.*
FROM messages m1
INNER JOIN (
    SELECT
        CASE
            WHEN sender_id = '$my_id' THEN receiver_id
            ELSE sender_id
        END AS chat_user,
        MAX(message_id) AS last_msg_id
    FROM messages
    WHERE sender_id='$my_id' OR receiver_id='$my_id'
    GROUP BY chat_user
) m2
ON m1.message_id = m2.last_msg_id
ORDER BY m1.created_at DESC
";

$result = mysqli_query($conn, $sql);
?>

<div class="container mt-5">

    <h3 class="fw-bold mb-4">Messages</h3>

    <div class="row g-3">

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

            <?php
                $chat_user = ($row['sender_id'] == $my_id)
                    ? $row['receiver_id']
                    : $row['sender_id'];

                $user = mysqli_fetch_assoc(mysqli_query($conn,
                    "SELECT fullname FROM users WHERE user_id='$chat_user'"
                ));
            ?>

            <div class="col-md-12">

                <a href="chat.php?user_id=<?php echo $chat_user; ?>"
                   class="text-decoration-none">

                    <div class="glass-card p-3 d-flex justify-content-between align-items-center">

                        <div>

                            <h6 class="mb-1 fw-bold">
                                <?php echo $user['fullname']; ?>
                            </h6>

                            <p class="text-muted mb-0 small">
                                <?php echo substr($row['message'],0,40); ?>...
                            </p>

                        </div>

                        <small class="text-muted">
                            <?php echo $row['created_at']; ?>
                        </small>

                    </div>

                </a>

            </div>

        <?php } ?>

    </div>

</div>

<?php include "../includes/footer.php"; ?>