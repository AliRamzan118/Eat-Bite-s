<?php

session_start();
 include '../controller/connection.php';

    $obj = new connection();
     $admin_id =  $_SESSION['admin_id'];
    $fetch_admin = $obj->fetch('user_registration','*','id = "'.$admin_id.'"');

    // print_r($fetch_admin);
    // die;

if(isset($_SESSION['login_button']) && isset($_SESSION['admin']) && $_SESSION['admin'] === true){
    include('include/header.php');
    include('include/sidebar.php');
    include('include/topbar.php');   

    $subcategoryfetch = $obj->fetch('add_subcategory' ,'*');
?>

<div class="wrapper">
    <main class="page-content">
     <h6 class="mb-0 text-uppercase">All Sub categories</h6>
        <hr />

        <div class="card">
            <div class="card-body">
                <div class="border p-3 rounded">

           <?php
                if (isset($_SESSION['insert_success']) && $_SESSION['insert_success'] == TRUE) {
                    echo '<div class="my-3 p-3 text-center w-100 bg-success rounded">
                            <span class="badge  fs-6">SubCategory Inserted successfully!</span>
                        </div>';
                    unset($_SESSION['insert_success']);
                }
                
                if (isset($_SESSION['insert_error']) && $_SESSION['insert_error'] == TRUE) {
                    echo '<div class="my-3 p-3 text-center w-100 bg-danger rounded">
                            <span class="badge  fs-6">Something went wrong while Inserting!</span>
                        </div>';
                    unset($_SESSION['insert_error']);
                }
                if (isset($_SESSION['update_success']) && $_SESSION['update_success'] == TRUE) {
                    echo '<div class="my-3 p-3 text-center w-100 bg-success rounded">
                            <span class="badge  fs-6">SubCategory updated successfully!</span>
                        </div>';
                    unset($_SESSION['update_success']);
                }
                
                if (isset($_SESSION['update_error']) && $_SESSION['update_error'] == TRUE) {
                    echo '<div class="my-3 p-3 text-center w-100 bg-danger rounded">
                            <span class="badge  fs-6">Something went wrong while updatingqq!</span>
                        </div>';
                    unset($_SESSION['update_error']);
                }
                
                if (isset($_SESSION['delete_success']) && $_SESSION['delete_success'] == TRUE) {
                    echo '<div class="my-3 p-3 text-center w-100 bg-danger rounded">
                            <span class="badge  fs-6">SubCategory deleted successfully!</span>
                        </div>';
                    unset($_SESSION['delete_success']);
                }
                
                if (isset($_SESSION['delete_error']) && $_SESSION['delete_error'] == TRUE) {
                    echo '<div class="my-3 p-3 text-center w-100 bg-danger rounded">
                            <span class="badge  fs-6">Something went wrong while deleting!</span>
                        </div>';
                    unset($_SESSION['delete_error']);
                }
                ?>

        <div class="table-responsive">
            <table id="myTable" class="table table-bordered table-striped container  ">
                <thead class="table-dark ">
                    <tr>
                        <th class="text-start">Sr. No</th>
                        <th>Title</th>
                        <th>Slug</th>
                        <th class="text-start">Parent Category</th>
                        <th>Image</th>
                        <th>status</th>
                        <th class="text-center">Action Buttons</th>
                        
                    </tr>
                </thead>
                <tbody>

                
                
                <?php
                $all_categories = $obj->fetch('add_category', '*'); 
                    $category_titles = [];

                    foreach ($all_categories as $cat) {
                        $category_titles[$cat['id']] = $cat['title'];
                    }


                    if (!empty($subcategoryfetch)) {
                        $i = 1;
                    
                        $status = '';
                        foreach($subcategoryfetch as $key => $value){
                            
                            if($value['status'] == 1){
                                $status = '<span class=" badge bg-success"> Active </span>';
                            }else{
                                $status =  '<span class=" badge bg-danger"> Block </span>';
                            }

                             $parent_title = isset($category_titles[$value['parent_cat']]) 
                            ? $category_titles[$value['parent_cat']] 
                            : 'Unknown';

                            echo '<tr>
                                
                                <td class="text-start">' .$i++ . '</td>
                                <td>' .$value['title'] . '</td>
                                <td>' .$value['slug'] . '</td>  
                                <td class="text-start">' .$parent_title . '</td>  
                                <td><img src="../uploads/'. $value['image'] . '" alt="User Image" style="width:60px; height:60px; border-radius:50%;"></td>
 
                                <td>' .$status . '</td>
                            
                                <td class="text-center">
                                    <a href="update_subcategory.php?update_id='. $value['id'] .'" class="btn btn-primary btn-sm ">Update</a>
                                    <a href="controller/add_subcategory_cont.php?del_id='. $value['id'] .'" class="btn btn-danger btn-sm " >Delete</a>
                                
                                </td>
                            </tr>';
                        }
                    } else {
                        echo "<tr><td colspan='5'>No data found.</td></tr>";
                    }


                ?>

                </tbody>
            </table>
        </div> 
       </div> 
      </div> 
    </div> 
</main>
</div>
   
<?php
  include('include/footer.php');
} else {
    $_SESSION['access_denied'] = TRUE;
    header('Location: ../loginform.php');
    exit;
  
}
?>
