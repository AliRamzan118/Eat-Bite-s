<?php

session_start();
 include '../controller/connection.php';

  $admin_id =  $_SESSION['admin_id'];
    $fetch_admin = $obj->fetch('user_registration','*','id = "'.$admin_id.'"');

if(isset($_SESSION['login_button']) && isset($_SESSION['admin']) && $_SESSION['admin'] === true){

    $obj = new connection();
    

    include('include/header.php');
     include('include/topbar.php');
     include('include/sidebar.php');
   

    $product_comment = $obj->fetch('product_comment' ,'*');
?>
<div class="wrapper">
<main class="page-content">
    <h6 class="mb-0 text-uppercase">All Comments</h6>
        <hr />

        <div class="card">
            <div class="card-body">
                <div class="border p-3 rounded">

                <?php
                 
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
                            <th>Status</th>
                            <th>Comment</th>                           
                            <th>Product Id</th>                           
                            <th>Action Button</th>
                            <th>Reply</th>
                        </tr>
                    </thead>
                    <tbody>
                    
                    <?php

                        if (!empty($product_comment)) {
                            $i = 1;
                            $status = '';
                           
                            foreach($product_comment as $key => $value){
                                 if($value['status'] == 1){
                                    $status = '<span class=" badge bg-success"> Approved </span>';
                                }else{
                                    $status =  '<span class=" badge bg-info"> Pending </span>';
                                }
                                echo '<tr>
                                    
                                    <td>' .$i++ . '</td>
                                    <td>' .$value['name'] . '</td>
                                    <td>' .$value['email'] . '</td>
                                    <td>' .$status . '</td>
                                    <td>' .$value['comment'] . '</td>                                    
                                    <td>' .$value['product_id'] . '</td>                                    
                                                                      
                                    <td>
                                        
                                        <a href="delete_comment.php?a_id='. $value['id'] .'" class="btn btn-danger btn-sm " >Delete</a>
                                        <a href="approve_comment.php?a_id='. $value['id'] .'" class="btn btn-warning btn-sm " >Approve</a>
                                        <a href="reply_comment.php?a_id='. $value['id'] .'" class="btn btn-info btn-sm " >Reply</a>
                                    
                                    </td>  
                                    <td>' .$value['reply'] . '</td>  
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
