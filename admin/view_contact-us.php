<?php

session_start();
 include '../controller/connection.php';

    $obj = new connection();

     $admin_id =  $_SESSION['admin_id'];
    $fetch_admin = $obj->fetch('user_registration','*','id = "'.$admin_id.'"');

if(isset($_SESSION['login_button']) && isset($_SESSION['admin']) && $_SESSION['admin'] === true){
    

    include('include/header.php');
     include('include/topbar.php');
    include('include/sidebar.php');
   
    $user_contact = $obj->fetch('contact_us' ,'*');
?>
<div class="wrapper">
<main class="page-content">
    <h6 class="mb-0 text-uppercase">All Users</h6>
        <hr />

        <div class="card">
            <div class="card-body">
                <div class="border p-3 rounded">

            <div class="table-responsive">
                <table id="myTable" class="table table-bordered table-striped container ">
                    <thead class="table-dark">
                        <tr>
                            <th>Sr. No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone Number</th>
                            <th>Problem</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                    
                    <?php

                        if (!empty($user_contact)) {
                            $i = 1;
                           
                            foreach($user_contact as $key => $value){
                               
                                echo '<tr>
                                    <td>' . $i++ . '</td>
                                    <td>' . htmlspecialchars($value['name']) . '</td>
                                    <td>' . htmlspecialchars($value['email']) . '</td>
                                    <td>' . htmlspecialchars($value['number']) . '</td>
                                    <td>' . htmlspecialchars($value['problem']) . '</td>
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
