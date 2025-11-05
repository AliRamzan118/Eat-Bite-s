<?php

// print_r($_POST);
// die;

session_start();
include 'connection.php';
$obj = new connection();

if(isset($_POST['data_inserted'])){

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $cpassword = $_POST['cpassword'];
        $image = $_FILES['image'];


        $_SESSION['data'] = [
            'namedata' => $username ,
            'emaildata' => $email ,
            'password' => $password ,
            'cpassword' => $cpassword ,
            'imagedata' => $_FILES['image']['name']
            
        ];


        // form validation

        // name validation

        if(!empty($username)){
            $pattern = '/^[ a-zA-Z0-9]+$/';

            if(!preg_match($pattern , $username)){
                $_SESSION['namepattern'] = TRUE;
                header('location:../registration.php');
                exit;
            }
        }else{
            $_SESSION['name'] = TRUE ;
            header('location:../registration.php');
            exit;
        }

        // email validation

        if(!empty($email)){
            $pattern = '/^[a-zA-Z0-9_.-]+[@][a-z]{3,}\.[a-z]{2,3}$/';
            if(!preg_match($pattern , $email)){
                $_SESSION['emailpattern'] = TRUE ; 
                header('location:../registration.php');
                exit;
            }
            $fetch = $obj->fetch('user_registration', '*', "email = '$email'");
            if (!empty($fetch)) {
                $_SESSION['emailexists'] = TRUE;
                header('location:../registration.php');
                exit;
            }
        }else{
            $_SESSION['email'] = TRUE;
            header('location:../registration.php');
            exit;
        }

     
        //password  validation

         if(!empty($password)){
             $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@!%*?&])[A-Za-z\d@!%*?&]{8,}$/';
             if(!preg_match($pattern , $password)){
                 $_SESSION['passpattern'] = TRUE ;
                 header('location:../registration.php');
                exit;
             }else{
                 if($password !== $cpassword){
                     $_SESSION['passerror'] = TRUE;
                     header('location:../registration.php');
                exit;
                 }
             }
         }else{
             $_SESSION['password'] = TRUE;
             header('location:../registration.php');
                exit;
         }

        

       // IMAGE VALIDATION & UPLOAD
        if (!empty($_FILES['image']['name'])) {
            $imageName = $_FILES['image']['name'];
            $tmpName = $_FILES['image']['tmp_name'];
            $imageSize = $_FILES['image']['size'];

            // Validate extension using regex
            $pattern = '/\.(jpg|jpeg|png|gif|bmp)$/i';
            if (!preg_match($pattern, $imageName)) {
                $_SESSION['imagepattern'] = TRUE;
                $_SESSION['data']['imagedata'] = $imageName;
                header('location:../registration.php');
                exit;
            }
            // image size validation
            if ($imageSize > 150 * 1024) {
                $_SESSION['imagesize'] = TRUE;
                $_SESSION['data']['imagedata'] = $imageName;
                header('location:../registration.php');
                exit;
            }

            // Upload image to folder
            $uploadPath = '../uploads/' . $imageName;

            if (!move_uploaded_file($tmpName, $uploadPath)) {
                $_SESSION['image'] = TRUE;
                header('location:../registration.php');
                exit;
            }
        } else {
            $_SESSION['image'] = TRUE;
            header('location:../registration.php');
            exit;
        }

        


        
           $registration = $obj->insert('user_registration', [
                    'name' =>$username,
                    'email' =>$email,
                    'password' =>password_hash($password , PASSWORD_DEFAULT),
                    'image' =>$imageName
                   

                ]);

             if($registration){
                $_SESSION['registered']= TRUE;
                 header("Location:../loginform.php");
                 exit;
             }else{
                 $_SESSION['error']= TRUE;
                 header("Location:registration.php");
                 exit;
             }   
        }

    }



?>

