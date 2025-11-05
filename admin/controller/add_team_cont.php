<?php
session_start();
include '../../controller/connection.php';
$obj = new connection();

if(isset($_POST['team_inserted'])){

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $name = $_POST['name'];
        $job_position = $_POST['job_position'];
        $description = $_POST['description'];
        $image = $_FILES['image'];
        


        $_SESSION['data'] = [
            'namedata' => $name ,
            'job_positiondata' => $job_position ,
            'descriptiondata' => $description       
        ];


        // form validation
       // name validation

        if(!empty($name)){
            $pattern = '/^[ a-zA-Z0-9]+$/';

            if(!preg_match($pattern , $name)){
                $_SESSION['namepattern'] = TRUE;
                header('location:../add_team.php');
                exit;
            }
        }else{
            $_SESSION['name'] = TRUE ;
            header('location:../add_team.php');      
            exit;
        }

        // job_position validation

        if(!empty($job_position)){
            $pattern = '/^[ a-zA-Z0-9]+$/';

            if(!preg_match($pattern , $job_position)){
                $_SESSION['job_positionpattern'] = TRUE;
                header('location:../add_team.php');
                exit;
            }
        }else{
            $_SESSION['job_position'] = TRUE ;
            header('location:../add_team.php');      
            exit;
        }

      
         // description validation
        if(!empty($description)){
            $pattern = "/^[ a-zA-Z0-9\s,+.?’\"%&()\-\[\]\r\n]+$/u";

            if(!preg_match($pattern , $description)){
                $_SESSION['descriptionpattern'] = TRUE;
                header('location:../add_team.php');
                exit;
            }
        }else{
            $_SESSION['description'] = TRUE ;
            header('location:../add_team.php');      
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
                header('location:../add_team.php');
                exit;
            }
            // image size validation
            if ($imageSize > 150 * 1024) {
                $_SESSION['imagesize'] = TRUE;
                $_SESSION['data']['imagedata'] = $imageName;
                header('location:../add_team.php');
                exit;
            }

            // Upload image to folder
            $uploadPath = '../../uploads/' . $imageName;

            if (!move_uploaded_file($tmpName, $uploadPath)) {
                $_SESSION['image'] = TRUE;
                header('location:../add_team.php');
                exit;
            }
        } else {
            $_SESSION['image'] = TRUE;
            header('location:../add_team.php');
            exit;
        }

                $insert = $obj->insert('team', [
                    'name'          => $name,
                    'job_position'  => $job_position,
                    'description'  => $description,
                    'image'        => $imageName
                    
                ]);


            if($insert){
                $_SESSION['insert_success'] = TRUE;
                header('location:../view_team.php');
            }else{
                $_SESSION['insert_error'] = TRUE;
                header('location:../view_team.php');
            }   
        }

    }
?>



<!-- update Team -->

<?php



if(isset($_POST['team_update'])){

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $name = $_POST['name'];
        $job_position = $_POST['job_position'];
        $description = $_POST['description'];
        $image = $_FILES['image'];
  

        // form validation
        // name validation

        if(!empty($name)){
            $pattern = '/^[ a-zA-Z0-9]+$/';

            if(!preg_match($pattern , $name)){
                $_SESSION['namepattern'] = TRUE;
                header('Location: ../update_team.php?update_id=' . $_POST['id']);
                exit;
            }
        }else{
            $_SESSION['name'] = TRUE ;
            header('Location: ../update_team.php?update_id=' . $_POST['id']);     
            exit;
        }

        // job_position validation

        if(!empty($job_position)){
            $pattern = '/^[ a-zA-Z0-9]+$/';

            if(!preg_match($pattern , $job_position)){
                $_SESSION['job_positionpattern'] = TRUE;
                header('Location: ../update_team.php?update_id=' . $_POST['id']);
                exit;
            }
        }else{
            $_SESSION['job_position'] = TRUE ;
            header('Location: ../update_team.php?update_id=' . $_POST['id']);  
            exit;
        }

       

        // description validation
        if(!empty($description)){
             $pattern = "/^[ a-zA-Z0-9\s,+.?’\"%&()\-\[\]\r\n]+$/u";

            if(!preg_match($pattern , $description)){
                $_SESSION['descriptionpattern'] = TRUE;
                header('Location: ../update_team.php?update_id=' . $_POST['id']);
                exit;
            }
        }else{
            $_SESSION['description'] = TRUE ;
            header('Location: ../update_team.php?update_id=' . $_POST['id']);      
            exit;
        }


         
        if (empty($_FILES['image']['name'])) {
            $update = $obj->update('team', [
                  'name'          => $name,
                 'job_position'  => $job_position,
                    'description'  => $description,
                   
            ],  'id = "' . $_POST['id'] . '"');

            if ($update) {
               
                $_SESSION['update_success'] = TRUE;
                header('Location: ../view_team.php'); 
                exit;
            } else {
                $_SESSION['update_error'] = "Something went wrong while updating!";
                header('Location:../view_team.php ');
                exit;
            }
            

        } else {
             $imageName = $_FILES['image']['name'];
            $tmpName = $_FILES['image']['tmp_name'];
            $imageSize = $_FILES['image']['size'];
           

              $pattern = '/\.(jpg|jpeg|png|gif|bmp)$/i';
            if (!preg_match($pattern, $imageName )) {
                $_SESSION['imagepattern'] = TRUE;
                $_SESSION['data']['imagedata'] = $imageName;
                header('location:../update_team.php?update_id=' . $_POST['id']);
                exit;
            }
            // image size validation
            if ($imageSize > 150 * 1024) {
                $_SESSION['imagesize'] = TRUE;
                $_SESSION['data']['imagedata'] = $imageName;
                header('location:../update_team.php?update_id=' . $_POST['id']);
                exit;
            }

             $image_path = '../../uploads/' . $imageName;

                if (!move_uploaded_file($tmpName, $image_path)) {
                $_SESSION['image'] = TRUE;
                header('location:../update_team.php?update_id=' . $_POST['id']);
                exit;
            }

            move_uploaded_file($image_tmp, $image_path);
        
            $update = $obj->update('team', [
                    'name'          => $name,
                    'job_position'  => $job_position,
                    'description'  => $description,
                    'image'        => $imageName
            ],  'id = "' . $_POST['id'] . '"');




            if ($update) {
                $_SESSION['update_success'] = TRUE;
                header('Location: ../view_team.php');
                exit;
            } else {
                $_SESSION['update_error'] =TRUE ;
                header('Location: ../view_team.php');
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

$deletedata = $obj->delete('team', 'id = "' . $user_id . '"');
if ($deletedata) {              
    $_SESSION['delete_success'] = TRUE;
    header('Location: ../view_team.php'); 
    exit;
} else {
    $_SESSION['delete_error'] = TRUE;
    header('Location:../view_team.php ');
    exit;
}

?>


