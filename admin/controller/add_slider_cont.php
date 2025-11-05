<?php

session_start();
include '../../controller/connection.php';
$obj = new connection();

if(isset($_POST['index_slider'])){

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $title= $_POST['title'];
        $image = $_FILES['image'];
        $description = $_POST['description'];

        $_SESSION['data'] = [
            'titlesdata' => $title ,
            'descriptionsdata' => $description 
        ];


         // Check if any field is empty
            if (empty($title) || empty($description)  ) {
                $_SESSION['empty'] = "All fields are required!";
                header('Location: ../add_index_slider.php'); 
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
                header('location:../add_index_slider.php');
                exit;
            }
            // image size validation
            if ($imageSize > 150 * 1024) {
                $_SESSION['imagesize'] = TRUE;
                $_SESSION['data']['imagedata'] = $imageName;
                header('location:../add_index_slider.php');
                exit;
            }

            // Upload image to folder
            $uploadPath = '../../uploads/' . $imageName;

            if (!move_uploaded_file($tmpName, $uploadPath)) {
                $_SESSION['image'] = TRUE;
                header('location:../add_index_slider.php');
                exit;
            }
        } else {
            $_SESSION['image'] = TRUE;
            header('location:../add_index_slider.php');
            exit;
        }

        
           $insert = $obj->insert('index_slider', [
                    'title' => $title,
                    'image' => $imageName,
                    'description' => $description
                ]);

                if ($insert) {
                    $_SESSION['insert_success'] = TRUE;
                    header('location:../view_index_slider.php');
                } else {
                    $_SESSION['insert_error'] = TRUE;
                    header('location:../view_index_slider.php');
                }

        }

    }


?>

<!-- update product  -->

<?php

if (isset($_POST['index_update'])) {

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $id = $_POST['id'];
        $title= $_POST['title'];
        $image = $_FILES['image'];
        $description = $_POST['description'];

     // Check if any field is empty
            if (empty($title) || empty($description)  ) {
                $_SESSION['empty'] = "All fields are required!";
                header('Location: ../update_index_slider.php'); 
                exit;
            }
        // ===== Database Update =====

        if (empty($_FILES['image']['name'])) {
           
            $update = $obj->update('index_slider', [
                    'title' => $title,
                    'description' => $description,
            ], 'id = "' . $id . '"');
        } else {
            // Upload and update with new image
            $image_name = $_FILES['image']['name'];
            $image_tmp = $_FILES['image']['tmp_name'];
            $image_path = '../../uploads/' . $image_name;
            move_uploaded_file($image_tmp, $image_path);

            $update = $obj->update('index_slider', [
                    'title' => $title,
                    'image' => $image_name,
                    'description' => $description,
            ], 'id = "' . $id . '"');
        }

        if ($update) {
            
            $_SESSION['update_success'] = true;
            header('Location: ../view_index_slider.php');
        } else {
            $_SESSION['update_error'] = true;
            header('Location:../view_index_slider.php');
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

$deletedata = $obj->delete('index_slider', 'id = "' . $user_id . '"');
if ($deletedata) {              
    $_SESSION['delete_success'] = TRUE;
    header('Location: ../view_index_slider.php'); 
    exit;
} else {
    $_SESSION['delete_error'] = TRUE;
    header('Location:../view_index_slider.php ');
    exit;
}

?>