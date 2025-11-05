<?php
session_start();
include '../controller/connection.php';
$obj = new connection();

if (isset($_POST['submit_reply'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'];
        $reply = trim($_POST['reply_text']);

        $update = $obj->update('product_comment', [
            'reply' => $reply
        ], "id = '$id'");

        if ($update) {
            $_SESSION['reply_success'] = TRUE;
        } else {
            $_SESSION['reply_error'] = TRUE;
        }

        header("Location: reply_comment.php?a_id=$id");
        exit;
    }
}

if (isset($_GET['a_id'])) {
    $id = $_GET['a_id'];
    $comment = $obj->fetch('product_comment', '*', "id = '$id'")[0];
} else {
    die("Invalid access.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reply to Comment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h3>Reply to Comment</h3>

    <?php
    if (isset($_SESSION['reply_success'])) {
        echo '<div class="alert alert-success">Reply submitted successfully!</div>';
        unset($_SESSION['reply_success']);
    }

    if (isset($_SESSION['reply_error'])) {
        echo '<div class="alert alert-danger">Something went wrong while submitting reply!</div>';
        unset($_SESSION['reply_error']);
    }
    ?>

    <p><strong>User Comment:</strong></p>
    <div class="alert alert-secondary"><?php echo htmlspecialchars($comment['comment']); ?></div>

    <form action="" method="POST">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <div class="mb-3">
            <label>Reply:</label>
            <textarea name="reply_text" class="form-control" rows="4" required><?= htmlspecialchars($comment['reply'] ?? '') ?></textarea>
        </div>
        <button type="submit" name="submit_reply" class="btn btn-primary">Submit Reply</button>
    </form>
</body>
</html>
