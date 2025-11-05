<?php
session_start();
include('connection.php');
$obj = new connection();

if (isset($_POST['update_profile'])) {
    

    $user_id = intval($_POST['user_id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Prepare data array
    $updateData = [
        'name' => $name,
        'email' => $email
    ];

            // name validation

        if(!empty($name)){
            $pattern = '/^[ a-zA-Z0-9]+$/';

            if(!preg_match($pattern , $name)){
                $_SESSION['namepattern'] = TRUE;
                header('location:update_user.php');
                exit;
            }
        }else{
            $_SESSION['name'] = TRUE ;
            header('location:update_user.php');      
            exit;
        }

    // email validation

        if(!empty($email)){
            $pattern = '/^[a-zA-Z0-9_.-]+[@][a-z]{3,}\.[a-z]{2,3}$/';
            if(!preg_match($pattern , $email)){
                $_SESSION['emailpattern'] = TRUE ; 
                header('Location: ../profile.php');
                exit;
            }
           
        }else{
            $_SESSION['email'] = TRUE;
            header('Location: ../profile.php');
            exit;
        }

     $fetchdata = $obj->fetch('user_registration' , '*' , 'id ='. $user_id);
            $store_password = $fetchdata[0]['password'];

            if (!empty($_POST['old-password'])) {
                 $password_verify = password_verify( $_POST['old-password'] ,$store_password);
                if ($password_verify) {
                    $newpassword = $_POST['new-password'];
                    $confirm_password = $_POST['c-password'];

                    if (!empty($newpassword)) {
                        $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@!%*?&])[A-Za-z\d@!%*?&]{8,}$/';
                        if (!preg_match($pattern , $newpassword)) {
                            $_SESSION['passpattern'] = TRUE;
                            header('Location: ../profile.php?update_id=' . $user_id);
                            exit;
                        } elseif ($newpassword !== $confirm_password) {
                            $_SESSION['passmatch'] = TRUE;
                            header('Location: ../profile.php?update_id=' . $user_id);
                            exit;
                        } else {
                            $password = password_hash($newpassword, PASSWORD_DEFAULT);
                             $updateData['password'] = $password;
                        }
                    } else {
                        $_SESSION['password'] = TRUE;
                        header('Location: ../profile.php?update_id=' . $user_id);
                        exit;
                    }
                } else {
                    $_SESSION['old-password-mismatch'] = TRUE;
                    header('Location: ../profile.php?update_id=' . $user_id);
                    exit;
                }
            } else {
                $_SESSION['old-password-mismatch'] = TRUE;
                header('Location: ../profile.php?update_id=' . $user_id);
                exit;
            }


    // Update user
    $update = $obj->update('user_registration', $updateData, "id = $user_id");


    if ($update) {
        $_SESSION['message'] = "Profile updated successfully.";
        header('Location: ../profile.php');
        exit;
    } else {
         $_SESSION['message'] = "Failed to Update Profile.";
        header('Location: ../profile.php');
        exit;
    }
} else {
    $_SESSION['message'] = "Invalid Request.";
        header('Location: ../profile.php');
        exit;
}
