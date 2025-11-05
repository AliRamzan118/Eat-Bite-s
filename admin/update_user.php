<?php
session_start();
include('../controller/connection.php');
$obj = new connection();
if(isset($_SESSION['login_button']) && isset($_SESSION['admin']) && $_SESSION['admin'] === true){
    include('include/header.php');
   
   

    if(isset($_GET['update_id'])){
        $user_id = $_GET['update_id'];
    }else if($_SESSION['update_id']){
        $user_id = $_SESSION['update_id'];
    }
     else {
        echo "<p class='text-danger'>User ID not found.</p>";
        exit;
    }

    
    

     $admin_id =  $_SESSION['admin_id'];
    $fetch_admin = $obj->fetch('user_registration','*','id = "'.$admin_id.'"');
    
   
    
    $fetchdata = $obj->fetch('user_registration', '*', 'id = "' . $user_id . '" ');

    include('include/sidebar.php');
    include('include/topbar.php');
    
   
?>

<div class="wrapper">
    <main class="page-content">
     <h6 class="mb-0 text-uppercase">Update Users</h6>
    <hr />
    <div class="card">
        <div class="card-body">
            <div class="border p-3 rounded">

   

    <form action="controller/add_user_cont.php" method="POST"  enctype="multipart/form-data" >
                <div class="row g-5">

                <!-- name -->
                    <div class="col-md-4">

                       <input type="hidden" name="id" value="<?php echo $fetchdata[0]['id'] ?>" id="">

                        <label for="name" class="form-label">Name</label>
                        <input type="text" name="username" id="name"   value="<?= $fetchdata[0]['name'] ?>" class="form-control p-1">
                        <?php
                            if(isset($_SESSION['name']) && $_SESSION['name'] == TRUE){
                                echo "<span class='text-danger'>Name field is empty.</span>";
                                unset($_SESSION['name']);
                            }

                            if(isset($_SESSION['namepattern']) && $_SESSION['namepattern'] == TRUE){
                                echo "<span class='text-danger'>Please input valid name Special character are not allowed.</span>";
                                unset($_SESSION['namepattern']);
                            }
                        ?> 

                    </div>

                    <!-- email -->
                    <div class="col-md-4">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" value="<?= $fetchdata[0]['email'] ?>" class="form-control p-1">
                            <?php
                            if(isset($_SESSION['email']) && $_SESSION['email'] == TRUE){
                                echo "<span class='text-danger'>Email field is empty.</span>";
                                unset($_SESSION['email']);
                            }
                            if(isset($_SESSION['emailpattern']) && $_SESSION['emailpattern'] == TRUE){
                                echo "<span class='text-danger'>Please input valid email.</span>";
                                unset($_SESSION['emailpattern']);
                            }
                            if (isset($_SESSION['emailexists']) && $_SESSION['emailexists'] == TRUE) {
                                echo "<span class='text-danger'>This email is already registered.</span>";
                                unset($_SESSION['emailexists']);
                            }
                        ?>
                        

                    </div>

                    <!-- image -->
                    <div class="col-md-4">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" name="image" id="image" class="form-control p-1">
                        <img src="../uploads/<?php echo $fetchdata[0]['image'] ?>" width="100" alt="">
                        <?php
                            if(isset($_SESSION['image']) && $_SESSION['image'] == TRUE){
                                echo "<span class='text-danger'>Image field is empty.</span>";
                                unset($_SESSION['image']);
                            }
                            if(isset($_SESSION['imagepattern']) && $_SESSION['imagepattern'] == TRUE){
                                echo "<span class='text-danger'>Please upload a valid image (jpg, jpeg, png, gif, bmp).</span>";
                                unset($_SESSION['imagepattern']);
                            }
                            if(isset($_SESSION['imagesize']) && $_SESSION['imagesize'] == TRUE){
                                echo "<span class='text-danger'>Please upload image less than 150 kb.</span>";
                                unset($_SESSION['imagesize']);
                            }
                        ?>
                    </div>

                    <!-- role -->
                    <div class="col-4">
                        <label for="role" class="form-label">Role</label>
                        <select name="role" id="role"  class="form-select">
                            <option value="1" <?php if($fetchdata[0]['role'] == 1) { echo 'selected';} ?> >Admin</option>
                            <option value="0" <?php if($fetchdata[0]['role'] == 0) { echo 'selected';} ?>>User</option>
                        </select>

                    </div>

                    <!-- status -->
                    <div class="col-4">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status"  class="form-select">
                            <option value="1" <?php if($fetchdata[0]['status'] == 1) { echo 'selected';} ?> >Active</option>
                            <option value="0" <?php if($fetchdata[0]['status'] == 0) { echo 'selected';} ?>>Block</option>
                        </select>

                    </div>

                    <!-- old password -->
                    <div class="col-md-4">
                        <label for="old-password" class="form-label">Old Password*</label>
                        <input type="password" name="old-password" id="old-password" class="form-control p-1">

                        <?php
                            if(isset($_SESSION['old-password-mismatch']) && $_SESSION['old-password-mismatch'] == TRUE){
                                echo "<span class='text-danger'>Old Password Does Not Match.</span>";
                                unset($_SESSION['old-password-mismatch']);
                            }
                           
                        ?>

                    </div>

                    
                    <!-- new password -->
                    <div class="col-md-4">
                        <label for="new-password" class="form-label">New Password</label>
                        <input type="password" name="new-password" id="new-password"  class="form-control p-1">

                        <?php
                            if(isset($_SESSION['passpattern']) && $_SESSION['passpattern'] == TRUE){
                                echo "<span class='text-danger'>Please input valid password there is required of
                                    <ul>
                                        <li>One UpperCase letter</li>
                                        <li>One LowerCase letter</li>
                                        <li>One digit</li>
                                        <li>One special character</li>
                                        <li>Atleast 8 digits</li>
                                    </ul>
                                </span>";
                                unset($_SESSION['passpattern']);
                            }
                            if(isset($_SESSION['passmatch']) && $_SESSION['passmatch'] == TRUE){
                                echo "<span class='text-danger'>New Password And Confirm Password Does Not Match</span>";
                                unset($_SESSION['passmatch']);
                            }
                            if(isset($_SESSION['password']) && $_SESSION['password'] == TRUE){
                                echo "<span class='text-danger'>Password is Empty!</span>";
                                unset($_SESSION['password']);
                            }
                        ?>

                    </div>

                    
                    <!-- confirm password -->
                    <div class="col-md-4">
                        <label for="c-password" class="form-label">Confirm Password</label>
                        <input type="password" name="c-password" id="c-password" class="form-control p-1">

                      

                    </div>

                    
                    

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary px-5 py-3" name="user_updated">Update</button>
                    </div>
                </div>
    </form>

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
