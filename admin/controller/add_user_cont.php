<?php
session_start();
include '../../controller/connection.php';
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
                header('location:../add_user.php');
                exit;
            }
        }else{
            $_SESSION['name'] = TRUE ;
            header('location:../add_user.php');      
            exit;
        }

        // email validation

        if(!empty($email)){
            $pattern = '/^[a-zA-Z0-9_.-]+[@][a-z]{3,}\.[a-z]{2,3}$/';
            if(!preg_match($pattern , $email)){
                $_SESSION['emailpattern'] = TRUE ; 
                header('location:../add_user.php');
                exit;
            }
            $fetch = $obj->fetch('user_registration', '*', "email = '$email'");
            if (!empty($fetch)) {
                $_SESSION['emailexists'] = TRUE;
                header('location:../add_user.php');
                exit;
            }
        }else{
            $_SESSION['email'] = TRUE;
            header('location:../add_user.php');
            exit;
        }

        //password  validation

         if(!empty($password)){
             $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@!%*?&])[A-Za-z\d@!%*?&]{8,}$/';
             if(!preg_match($pattern , $password)){
                 $_SESSION['passpattern'] = TRUE ;
                 header('location:../add_user.php');
                exit;
             }else{
                 if($password !== $cpassword){
                     $_SESSION['passerror'] = TRUE;
                     header('location:../add_user.php');
                     exit;
                 }
             }
         }else{
             $_SESSION['password'] = TRUE;
             header('location:../add_user.php');
            exit;
         }


       // IMAGE VALIDATION & UPLOAD
        if (!empty($_FILES['image']['name'])) {
            $imageName = $_FILES['image']['name'];
            $tmpName = $_FILES['image']['tmp_name'];
            $imageSize = $_FILES['image']['size'];

            // Validate extension using regex
            $pattern = '/\.(jpg|jpeg|png|gif|bmp)$/i';
            if (!preg_match($pattern, $imageName )) {
                $_SESSION['imagepattern'] = TRUE;
                $_SESSION['data']['imagedata'] = $imageName;
                header('location:../add_user.php');
                exit;
            }
            // image size validation
            if ($imageSize > 150 * 1024) {
                $_SESSION['imagesize'] = TRUE;
                $_SESSION['data']['imagedata'] = $imageName;
                header('location:../add_user.php');
                exit;
            }

            // Upload image to folder
            $uploadPath = '../../uploads/' . $imageName;

            if (!move_uploaded_file($tmpName, $uploadPath)) {
                $_SESSION['image'] = TRUE;
                header('location:../add_user.php');
                exit;
            }
        } else {
            $_SESSION['image'] = TRUE;
            header('location:../add_user.php');
            exit;
        }

        


        
           $insert = $obj->insert('user_registration', [
                    'name' =>$username,
                    'email' =>$email,
                    'password' =>password_hash($password , PASSWORD_DEFAULT),
                    'image' => $imageName, 

                ]);

            if($insert){
                $_SESSION['insert_success'] = TRUE;
                header('location:../view_user.php');
            }else{
                $_SESSION['insert_error'] = TRUE;
                header('location:../view_user.php');
            }   
        }

    }
?>



<!-- update user -->

<?php


session_start();
include '../controller/connection.php';
$obj = new connection();

if(isset($_POST['user_updated'])){

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $username = $_POST['username'];
        $email = $_POST['email'];
        $status = $_POST['status'];
        $role = $_POST['role'];       
       $image = $_FILES['image'];

       
  

        // form validation

        // name validation

        if(!empty($username)){
            $pattern = '/^[ a-zA-Z0-9]+$/';

            if(!preg_match($pattern , $username)){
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
                header('location:update_user.php');
                exit;
            }
           
        }else{
            $_SESSION['email'] = TRUE;
            header('location:update_user.php');
            exit;
        }

            $fetchdata = $obj->fetch('user_registration' , '*' , 'id ='. $_POST['id']);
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
                            header('Location: update_user.php?update_id=' . $_POST['id']);
                            exit;
                        } elseif ($newpassword !== $confirm_password) {
                            $_SESSION['passmatch'] = TRUE;
                            header('Location: update_user.php?update_id=' . $_POST['id']);
                            exit;
                        } else {
                            $password = password_hash($newpassword, PASSWORD_DEFAULT);
                        }
                    } else {
                        $_SESSION['password'] = TRUE;
                        header('Location: update_user.php?update_id=' . $_POST['id']);
                        exit;
                    }
                } else {
                    $_SESSION['old-password-mismatch'] = TRUE;
                    header('Location: update_user.php?update_id=' . $_POST['id']);
                    exit;
                }
            } else {
                $_SESSION['old-password-mismatch'] = TRUE;
                header('Location: update_user.php?update_id=' . $_POST['id']);
                exit;
            }



        

   

        
        if (empty($_FILES['image']['name'])) {
            $update = $obj->update('user_registration', [
                'name' => $username,
                'email' => $email,
                'role' => $role,
                'status' => $status,
                'password' => $password,
            ],  'id = "' . $_POST['id'] . '"');

            if ($update) {
               
                $_SESSION['update_success'] = TRUE;
                header('Location: ../view_user.php'); 
                exit;
            } else {
                $_SESSION['update_error'] = "Something went wrong while updating!";
                header('Location:../view_user.php ');
                exit;
            }
            

        } else {
            $image_name = $_FILES['image']['name'];
            $image_tmp = $_FILES['image']['tmp_name'];
            $image_path = '../uploads/' . $image_name;
            move_uploaded_file($image_tmp, $image_path);
        
            $update = $obj->update('user_registration', [
                'name' => $username,
                'email' => $email,
                'role' => $role,
                'status' => $status,
                'image' => $image_name,
                'password' => $password,
            ],  'id = "' . $_POST['id'] . '"');

            if ($update) {
               
                $_SESSION['update_success'] = TRUE;
                header('Location: ../view_user.php'); // Or wherever your user list is
                exit;
            } else {
                $_SESSION['update_error'] = "Something went wrong while updating!";
                header('Location:../view_user.php ');
                exit;
            }
        }
    
        }

       

    }


?>

<!-- delete user -->

<?php

if(isset($_GET['del_id'])){
    $user_id = $_GET['del_id'] ;
}else{
    echo "<p class='text-danger'>User ID not found.</p>";
    exit;
}

$deletedata = $obj->delete('user_registration', 'id = "' . $user_id . '"');
if ($deletedata) {              
    $_SESSION['delete_success'] = TRUE;
    header('Location: ../view_user.php'); 
    exit;
} else {
    $_SESSION['delete_error'] = TRUE;
    header('Location:../view_user.php ');
    exit;
}

?>


