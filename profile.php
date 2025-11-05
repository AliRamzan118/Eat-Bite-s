<?php
session_start();
include('controller/connection.php');

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$obj = new connection();
$user_id = $_SESSION['user_id'];
$user = $obj->fetch('user_registration', '*', "id = $user_id")[0];

if (isset($_SESSION['login_button']) && isset($_SESSION['user']) && $_SESSION['user'] === true) {
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Profile - ZingerZest</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        background-image: url('images/banner2.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .form-container {
        width: 100%;
        max-width: 600px;
        background: rgba(255, 255, 255, 0.95);
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 0 25px rgba(0, 0, 0, 0.3);
        margin: 20px;
    }

    .form-header {
        background-color: #0d6efd;
        color: #fff;
        padding: 15px;
        border-radius: 10px 10px 0 0;
        margin: -30px -30px 30px -30px;
        text-align: center;
    }

    .form-header h3 {
        margin: 0;
    }

    .form-control:focus {
        box-shadow: none;
        border-color: #0d6efd;
    }

    .btn-primary {
        background-color: #0d6efd;
        border: none;
    }

    .btn-primary:hover {
        background-color: #084dca;
    }

    ul {
        padding-left: 20px;
    }

    @media (max-width: 768px) {
        .form-container {
            padding: 20px;
            margin: 15px;
        }
    }

    @media (max-width: 576px) {
        .form-container {
            padding: 15px;
            margin: 10px;
        }

        .form-header h3 {
            font-size: 1.2rem;
        }

        .btn {
            font-size: 0.9rem;
        }

        .form-control {
            font-size: 0.9rem;
        }
    }
</style>

</head>
<body>

<div class="container">
    <div class="form-container">
        <div class="form-header">
            <h3>🍕 Update Your Profile</h3>
        </div>

        <?php
        if (isset($_SESSION['message'])) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">'.$_SESSION['message'].'
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>';
            unset($_SESSION['message']);
        }
        ?>

        <form action="controller/profile_cont.php" method="POST">
            <input type="hidden" name="user_id" value="<?= $user_id ?>">

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>

              <!-- image -->
                <div class="col-12">
                    <label for="image" class="form-label text-white">Image</label>
                    <input type="file" name="image" id="image" class="form-control p-1">
                    <?php
                        if(isset($_SESSION['image']) && $_SESSION['image'] == TRUE){
                            echo "<span class='text-danger'>Image field is empty.</span>";
                            unset($_SESSION['image']);
                        }
                        if(isset($_SESSION['imagepattern']) && $_SESSION['imagepattern'] == TRUE){
                            echo "<span class='text-danger'>Please upload a valid image (jpg, jpeg, png, gif, bmp).</span>";
                            unset($_SESSION['imagepattern']);
                        }
                        if(isset($_SESSION['imagesize']) && $_SESSION['imagesize'] == TRUE){
                            echo "<span class='text-danger'>Please upload image less than 150 kb.</span>";
                            unset($_SESSION['imagesize']);
                        }
                     ?>
                </div>

            <hr class="my-4">

            <h6 class="text-muted"> Change Password</h6>

            <div class="mb-3">
                <label for="old-password" class="form-label">Old Password*</label>
                <input type="password" name="old-password" id="old-password" class="form-control">
                <?php
                if (isset($_SESSION['old-password-mismatch'])) {
                    echo "<small class='text-danger'>Old password does not match.</small>";
                    unset($_SESSION['old-password-mismatch']);
                }
                ?>
            </div>

            <div class="mb-3">
                <label for="new-password" class="form-label">New Password</label>
                <input type="password" name="new-password" id="new-password" class="form-control">
                <?php
                if (isset($_SESSION['passpattern'])) {
                    echo "<div class='text-danger'>
                        Password must contain:
                        <ul>
                            <li>One uppercase letter</li>
                            <li>One lowercase letter</li>
                            <li>One digit</li>
                            <li>One special character</li>
                            <li>At least 8 characters</li>
                        </ul>
                    </div>";
                    unset($_SESSION['passpattern']);
                }

                if (isset($_SESSION['passmatch'])) {
                    echo "<small class='text-danger'>New password and confirm password do not match.</small>";
                    unset($_SESSION['passmatch']);
                }

                if (isset($_SESSION['password'])) {
                    echo "<small class='text-danger'>Password is empty!</small>";
                    unset($_SESSION['password']);
                }
                ?>
            </div>

            <div class="mb-3">
                <label for="c-password" class="form-label">Confirm New Password</label>
                <input type="password" name="c-password" id="c-password" class="form-control">
            </div>

            <button type="submit" name="update_profile" class="btn btn-primary w-100">Update Profile</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
} else {
    $_SESSION['access_denied'] = TRUE;
    header('Location:loginform.php');
    exit;
}
?>
