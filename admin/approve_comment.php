
<?php
session_start();
  include '../controller/connection.php';
  $obj = new connection();

     $admin_id =  $_SESSION['admin_id'];
    $fetch_admin = $obj->fetch('user_registration','*','id = "'.$admin_id.'"');

if(isset($_SESSION['login_button']) && isset($_SESSION['admin']) && $_SESSION['admin'] === true){

if(isset($_GET['a_id'])){
    $user_id = $_GET['a_id'] ;
}else{
    echo "<p class='text-danger'>User ID not found.</p>";
    exit;
}

 $update = $obj->update('product_comment', ['status' => 1], "id = '$user_id'");

if ($update) {              
    $_SESSION['update_success'] = TRUE;
    header('Location: view_comments.php'); 
    exit;
} else {
    $_SESSION['update_error'] = TRUE;
    header('Location:view_comments.php ');
    exit;
}


 
} else {
    $_SESSION['access_denied'] = TRUE;
    header('Location: ../loginform.php');
    exit;
  
}
?>