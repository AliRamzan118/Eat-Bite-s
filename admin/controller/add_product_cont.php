<?php

session_start();
include '../../controller/connection.php';
$obj = new connection();

if(isset($_POST['add_product'])){

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $title= $_POST['title'];
        $slug = $_POST['slug'];
        $p_number = $_POST['p_number'];
        $original = $_POST['original'];
        $discount = $_POST['discount'];
        $total = $_POST['total'];
        $parent_cat = $_POST['parent_cat'];
        $status = $_POST['status'];
        $image = $_FILES['image'];
        $description = $_POST['description'];

        $_SESSION['data'] = [
            'titlepdata' => $title ,
            'slugpdata' => $slug ,
            'p_numberpdata' => $p_number ,
            'originalpdata' => $original ,
            'discountpdata' => $discount ,
            'totalpdata' => $total ,
            'parent_catpdata' => $parent_cat ,
            'statuspdata' => $status ,
            'descriptionpdata' => $description 
        ];


         // Check if any field is empty
            if (empty($title) || empty($slug) || empty($p_number) ||empty($original) || empty($discount) ||empty($total) || empty($parent_cat) || empty($status) || empty($description)  ) {
                $_SESSION['empty'] = "All fields are required!";
                header('Location: ../add_product.php'); 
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
                header('location:../add_product.php');
                exit;
            }
            // image size validation
            if ($imageSize > 150 * 1024) {
                $_SESSION['imagesize'] = TRUE;
                $_SESSION['data']['imagedata'] = $imageName;
                header('location:../add_product.php');
                exit;
            }

            // Upload image to folder
            $uploadPath = '../../uploads/' . $imageName;

            if (!move_uploaded_file($tmpName, $uploadPath)) {
                $_SESSION['image'] = TRUE;
                header('location:../add_product.php');
                exit;
            }
        } else {
            $_SESSION['image'] = TRUE;
            header('location:../add_product.php');
            exit;
        }

        


        
           $insert = $obj->insert('products', [
                    'title' => $title,
                    'slug' => $slug,
                    'product_number' => $p_number,
                    'original_price' => $original,
                    'discount_price' => $discount,
                    'total_discount' => $total,
                    'parent_cat' => $parent_cat,
                    'status' => $status,
                    'image' => $imageName,
                    'description' => $description
                ]);

                if ($insert) {
                    $_SESSION['insert_success'] = TRUE;
                    header('location:../view_product.php');
                } else {
                    $_SESSION['insert_error'] = TRUE;
                    header('location:../view_product.php');
                }

        }

    }


?>

<!-- update product  -->

<?php

if (isset($_POST['product_update'])) {

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $id = $_POST['id'];
        $title= $_POST['title'];
        $slug = $_POST['slug'];
        $p_number = $_POST['p_number'];
        $original = $_POST['original'];
        $discount = $_POST['discount'];
        $total = $_POST['total'];
        $parent_cat = $_POST['parent_cat'];
        $status = $_POST['status'];
        $image = $_FILES['image'];
        $description = $_POST['description'];

     // Check if any field is empty
            // if (empty($title) || empty($slug) || empty($p_number) ||empty($original) || empty($discount) ||empty($total) || empty($parent_cat) || empty($status) || empty($description)  ) {
            //     $_SESSION['empty'] = "All fields are required!";
            //     header('Location: ../update_product.php'); 
            //     // header('Location: ../view_product.php'); 
            //     exit;
            // }

            $required_fields = [$title, $slug, $p_number, $original, $discount, $total, $parent_cat, $status, $description];

            foreach ($required_fields as $field) {
                if (trim($field) === '') {
                    $_SESSION['empty'] = "All fields are required!";
                    header('Location: ../update_product.php'); 
                    exit;
                }
            }


        // ===== Database Update =====

        if (empty($_FILES['image']['name'])) {
           
            $update = $obj->update('products', [
               'title' => $title,
                    'slug' => $slug,
                    'product_number' => $p_number,
                    'original_price' => $original,
                    'discount_price' => $discount,
                    'total_discount' => $total,
                    'parent_cat' => $parent_cat,
                    'status' => $status,
                    'description' => $description,
            ], 'id = "' . $id . '"');
        } else {
            // Upload and update with new image
            $image_name = $_FILES['image']['name'];
            $image_tmp = $_FILES['image']['tmp_name'];
            $image_path = '../../uploads/' . $image_name;
            move_uploaded_file($image_tmp, $image_path);

            $update = $obj->update('products', [
               'title' => $title,
                    'slug' => $slug,
                    'product_number' => $p_number,
                    'original_price' => $original,
                    'discount_price' => $discount,
                    'total_discount' => $total,
                    'parent_cat' => $parent_cat,
                    'status' => $status,
                    'image' => $image_name,
                    'description' => $description,
            ], 'id = "' . $id . '"');
        }

        if ($update) {
            
            $_SESSION['update_success'] = true;
            header('Location: ../view_product.php');
        } else {
            $_SESSION['update_error'] = true;
            header('Location:../view_product.php');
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

$deletedata = $obj->delete('products', 'id = "' . $user_id . '"');
if ($deletedata) {              
    $_SESSION['delete_success'] = TRUE;
    header('Location: ../view_product.php'); 
    exit;
} else {
    $_SESSION['delete_error'] = TRUE;
    header('Location:../view_product.php ');
    exit;
}

?>