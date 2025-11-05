<?php

session_start();


include '../../controller/connection.php';
$obj = new connection();

if(isset($_POST['add_subcategory'])){

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $title= $_POST['title'];
        $slug = $_POST['slug'];
        $parent_cat = $_POST['parent_cat'];
        $status = $_POST['status'];
        $image = $_FILES['image'];


         // Check if any field is empty
            if (empty($title) || empty($slug) || empty($parent_cat) || empty($status)  ) {
                $_SESSION['empty'] = "All fields are required!";
                header('Location: ../add_subcategory.php'); 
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
                header('location:../add_subcategory.php');
                exit;
            }
            // image size validation
            if ($imageSize > 150 * 1024) {
                $_SESSION['imagesize'] = TRUE;
                $_SESSION['data']['imagedata'] = $imageName;
                header('location:../add_subcategory.php');
                exit;
            }

            // Upload image to folder
            $uploadPath = '../../uploads/' . $imageName;

            if (!move_uploaded_file($tmpName, $uploadPath)) {
                $_SESSION['image'] = TRUE;
                header('location:../add_subcategory.php');
                exit;
            }
        } else {
            $_SESSION['image'] = TRUE;
            header('location:../add_subcategory.php');
            exit;
        }

        


        
           $insert = $obj->insert('add_subcategory', [
                    'title' => $title,
                    'slug' => $slug,
                    'status' => $status,
                    'image' => $imageName,
                    'parent_cat' => $parent_cat,
                ]);

                if ($insert) {
                    $_SESSION['insert_success'] = TRUE;
                    header('location:../view_subcategory.php');
                } else {
                    $_SESSION['insert_error'] = TRUE;
                    header('location:../view_subcategory.php');
                }

        }

    }


?>

<!-- update subcategory  -->

<?php

if (isset($_POST['subcategory_update'])) {

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $id = $_POST['id'];
        $title = $_POST['title'];
        $slug = $_POST['slug'];
        $parent_cat = $_POST['parent_cat'];
        $status = $_POST['status'];
        $image = $_FILES['image'];

        
        $_SESSION['data'] = [
            'titledata' => $title,
            'slugdata' => $slug,
            'statusdata' => $status
        ];

     // Check if any field is empty
            if (empty($title) || empty($slug)  ) {
                $_SESSION['empty'] = "All fields are required!";
                header('Location: ../update_subcategory.php'); 
                exit;
            }
        // ===== Database Update =====

        if (empty($_FILES['image']['name'])) {
           
            $update = $obj->update('add_subcategory', [
                'title' => $title,
                'slug' => $slug,
                'parent_cat' => $parent_cat,
                'status' => $status
            ], 'id = "' . $id . '"');
        } else {
            // Upload and update with new image
            $image_name = $_FILES['image']['name'];
            $image_tmp = $_FILES['image']['tmp_name'];
            $image_path = '../../uploads/' . $image_name;
            move_uploaded_file($image_tmp, $image_path);

            $update = $obj->update('add_subcategory', [
                'title' => $title,
                'slug' => $slug,
                'image' => $image_name,
                'parent_cat' => $parent_cat,
                'status' => $status
            ], 'id = "' . $id . '"');
        }

        if ($update) {
            
            $_SESSION['update_success'] = true;
            header('Location: ../view_subcategory.php');
        } else {
            $_SESSION['update_error'] = true;
            header('Location:../view_subcategory.php');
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

$deletedata = $obj->delete('add_subcategory', 'id = "' . $user_id . '"');
if ($deletedata) {              
    $_SESSION['delete_success'] = TRUE;
    header('Location: ../view_subcategory.php'); 
    exit;
} else {
    $_SESSION['delete_error'] = TRUE;
    header('Location:../view_subcategory.php ');
    exit;
}

?>