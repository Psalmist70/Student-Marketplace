<?php
include "../auth/authorize.php";
include "../config/database.php";
include "../includes/header.php";
include "../includes/navbar.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$my_id = $_SESSION['user_id'];

/*
|--------------------------------------------------------------------------
| GET CHAT USER (SECURE VERSION)
|--------------------------------------------------------------------------
*/

if (!isset($_GET['user_id'])) {
    echo "Invalid chat.";
    exit();
}

$chat_user = intval($_GET['user_id']);

/*
|--------------------------------------------------------------------------
| SEND MESSAGE
|--------------------------------------------------------------------------
*/

if (isset($_POST['send'])) {

    $message = mysqli_real_escape_string($conn, $_POST['message']);

    mysqli_query($conn, "
        INSERT INTO messages (sender_id, receiver_id, message)
        VALUES ('$my_id', '$chat_user', '$message')
    ");
}

/*
|--------------------------------------------------------------------------
| FETCH MESSAGES
|--------------------------------------------------------------------------
*/

$sql = "
SELECT * FROM messages
WHERE (sender_id='$my_id' AND receiver_id='$chat_user')
OR (sender_id='$chat_user' AND receiver_id='$my_id')
ORDER BY created_at ASC
";

$result = mysqli_query($conn, $sql);

/*
|--------------------------------------------------------------------------
| GET USER INFO
|--------------------------------------------------------------------------
*/

$user = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT fullname FROM users WHERE user_id='$chat_user'"
));
?>

<div class="container mt-5">

    <div class="glass-card p-4">

        <h5 class="fw-bold mb-3">
            Chat with <?php echo $user['fullname']; ?>
        </h5>

        <!-- CHAT BOX -->

        <div style="
            height:420px;
            overflow-y:auto;
            padding:15px;
            border-radius:15px;
            background:rgba(255,255,255,0.6);
            backdrop-filter:blur(10px);
        ">

            <?php while($row = mysqli_fetch_assoc($result)) { ?>

                <?php if ($row['sender_id'] == $my_id) { ?>

                    <div class="text-end mb-3">

                        <span class="chat-bubble me">

                            <?php echo $row['message']; ?>

                        </span>

                    </div>

                <?php } else { ?>

                    <div class="text-start mb-3">

                        <span class="chat-bubble them">

                            <?php echo $row['message']; ?>

                        </span>

                    </div>

                <?php } ?>

            <?php } ?>

        </div>

        <!-- SEND -->

        <form method="POST" class="mt-3 d-flex gap-2">

            <input type="text"
                   name="message"
                   class="form-control"
                   placeholder="Type message..."
                   required>

            <button class="btn btn-primary" name="send">

                Send

            </button>

        </form>

    </div>

</div>

<?php include "../includes/footer.php"; ?>