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

    $datafetch = $obj->fetch('user_registration' ,'*');
?>

<div class="wrapper">
    <main class="page-content">
    <h6 class="mb-0 text-uppercase">All Users</h6>
        <hr />

        <div class="card">
            <div class="card-body">
                <div class="border p-3 rounded">

                <?php
                if (isset($_SESSION['insert_success']) && $_SESSION['insert_success'] == TRUE) {
                    echo '<div class="my-3 p-3 text-center w-100 bg-success rounded">
                            <span class="badge  fs-6">User updated successfully!</span>
                        </div>';
                    unset($_SESSION['insert_success']);
                }
                
                if (isset($_SESSION['insert_error']) && $_SESSION['insert_error'] == TRUE) {
                    echo '<div class="my-3 p-3 text-center w-100 bg-danger rounded">
                            <span class="badge  fs-6">Something went wrong while updating!</span>
                        </div>';
                    unset($_SESSION['insert_error']);
                }
                if (isset($_SESSION['update_success']) && $_SESSION['update_success'] == TRUE) {
                    echo '<div class="my-3 p-3 text-center w-100 bg-success rounded">
                            <span class="badge  fs-6">User updated successfully!</span>
                        </div>';
                    unset($_SESSION['update_success']);
                }
                
                if (isset($_SESSION['update_error']) && $_SESSION['update_error'] == TRUE) {
                    echo '<div class="my-3 p-3 text-center w-100 bg-danger rounded">
                            <span class="badge  fs-6">Something went wrong while updating!</span>
                        </div>';
                    unset($_SESSION['update_error']);
                }
                
                if (isset($_SESSION['delete_success']) && $_SESSION['delete_success'] == TRUE) {
                    echo '<div class="my-3 p-3 text-center w-100 bg-danger rounded">
                            <span class="badge  fs-6">User deleted successfully!</span>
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
                <table id="myTable" class="table table-bordered table-striped container ">
                    <thead class="table-dark">
                        <tr>
                            <th>Sr. No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>image</th>
                            <th>Status</th>
                            <th>Role</th>
                            <th>Action Button</th>
                        </tr>
                    </thead>
                    <tbody>
                    
                    <?php

                        if (!empty($datafetch)) {
                            $i = 1;
                            $role = '';
                            $status = '';
                            foreach($datafetch as $key => $value){
                                if($value['role'] == 1){
                                    $role = '<span class=" badge bg-primary"> Admin </span>';
                                }else{
                                    $role =  '<span class=" badge bg-info"> User </span>';
                                }
                                if($value['status'] == 1){
                                    $status = '<span class=" badge bg-success"> Active </span>';
                                }else{
                                    $status =  '<span class=" badge bg-danger"> Block </span>';
                                }
                                echo '<tr>
                                    
                                    <td>' .$i++ . '</td>
                                    <td>' .$value['name'] . '</td>
                                    <td>' .$value['email'] . '</td>
                                    <td><img src="../uploads/'. $value['image'] . '" alt="User Image" style="width:60px; height:60px; border-radius:50%;"></td>
                                    <td>' .$status . '</td>
                                    <td>' .$role . '</td>
                                    <td>
                                        <a href="update_user.php?update_id='. $value['id'] .'" class="btn btn-primary btn-sm">Update</a>
                                        <a href="controller/add_user_cont.php?del_id='. $value['id'] .'" class="btn btn-danger btn-sm" >Delete</a>
                                    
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
