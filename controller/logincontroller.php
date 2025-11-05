<?php
session_start();
include 'connection.php';


 $email = $_POST['email'];
 $password = $_POST['password'];

if(isset($_POST['login_button'])){

    if(!empty($email)){
        $pattern = '/^[a-zA-Z0-9_.-]+[@][a-z]{3,}\.[a-z]{2,3}$/';
        if(!preg_match($pattern , $email)){
            $_SESSION['emailpattern'] = TRUE;
            header('location:../loginform.php');
            exit;
        }
    }else{
        $_SESSION['email'] = TRUE;
        header('location:../loginform.php');
        exit;
    }


    if(empty($password)){
        $_SESSION['password'] = TRUE;
        header('location:../loginform.php');
        exit;
    }else{ 
        
       $fetch = $obj->fetch('user_registration', '*', "email = '$email'");


        
        
        if(!empty($fetch)){
            $user_password = $fetch[0]['password'];
            $status = $fetch[0]['status'];
            $hashed_password = password_verify($password , $user_password);

            if($hashed_password){
                if($fetch[0]['status'] == 1){
                    
                    if ($fetch[0]['role'] == 1) {
                        $_SESSION['login_button'] = true;
                        $_SESSION['admin'] = true;
                        $_SESSION['admin_id'] = $fetch[0]['id'];
                        header('location:../admin/index.php');
                        exit;
                    } else {
                        $_SESSION['login_button'] = true;
                        $_SESSION['user'] = true;
                        $_SESSION['user_id'] = $fetch[0]['id'];
                        header("Location:../index.php");
                        exit;
                    }


                }else{
                    $_SESSION['errorstatus'] = "You Are Blocked";
                    header('location:../loginform.php');
                    exit;
                }
                $_SESSION['success'] = "LogIn Successfully";
                header('location:../index.php');
                exit;
            }else{
                $_SESSION['errorpass'] = "Password or Email does not match";
                header('location:../loginform.php');
                exit;
            }

            
        }else{
            $_SESSION['erroremail'] = "You are Not Registered..Please first Registered Yourself";
            header('location:../loginform.php');
            exit;
        }
    }
}


?>