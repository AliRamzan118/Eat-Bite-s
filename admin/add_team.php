<?php
session_start();
include('../controller/connection.php');

if(isset($_SESSION['login_button']) && isset($_SESSION['admin']) && $_SESSION['admin'] === true){

    $admin_id =  $_SESSION['admin_id'];
    $fetch_admin = $obj->fetch('user_registration','*','id = "'.$admin_id.'"');

    include('include/header.php');
    include('include/sidebar.php');
    include('include/topbar.php');
   
?>

<div class="wrapper">
    <main class="page-content">
    <h6 class="mb-0 text-uppercase">Add Team Member</h6>
    <hr />
<div class="card">
    <div class="card-body">
        <div class="border p-3 rounded">
           
        <form action="controller/add_team_cont.php" method="POST"  enctype="multipart/form-data" >
             <div class="row g-5">

              <!-- name -->
                <div class="col-md-4">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" id="name"   value="<?= isset($_SESSION['data']['namedata']) ? $_SESSION['data']['namedata'] : '' ; ?>" class="form-control p-1">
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

                 <!-- job_position -->
                <div class="col-md-4">
                    <label for="job_position" class="form-label">Job Position</label>
                    <input type="text" name="job_position" id="job_position"   value="<?= isset($_SESSION['data']['job_positiondata']) ? $_SESSION['data']['job_positiondata'] : '' ; ?>" class="form-control p-1">
                     <?php
                        if(isset($_SESSION['job_position']) && $_SESSION['job_position'] == TRUE){
                            echo "<span class='text-danger'>job field is empty.</span>";
                            unset($_SESSION['job_position']);
                        }

                        if(isset($_SESSION['job_positionpattern']) && $_SESSION['job_positionpattern'] == TRUE){
                            echo "<span class='text-danger'>Please input valid job Special character are not allowed.</span>";
                            unset($_SESSION['job_positionpattern']);
                        }
                    ?> 
                </div>

                <!-- description -->
                <div class="col-md-4">
                    <label for="description" class="form-label">Description</label>
                    <input type="text" name="description" id="description"   value="<?= isset($_SESSION['data']['descriptiondata']) ? $_SESSION['data']['descriptiondata'] : '' ; ?>" class="form-control p-1">
                     <?php
                        if(isset($_SESSION['description']) && $_SESSION['description'] == TRUE){
                            echo "<span class='text-danger'>description field is empty.</span>";
                            unset($_SESSION['description']);
                        }

                        if(isset($_SESSION['descriptionpattern']) && $_SESSION['descriptionpattern'] == TRUE){
                            echo "<span class='text-danger'>Please input valid description Special character are not allowed.</span>";
                            unset($_SESSION['descriptionpattern']);
                        }
                    ?> 
                </div>

                

                 <!-- image -->
                <div class="col-md-4">
                    <label for="image" class="form-label">Image</label>
                    <input type="file" name="image" id="image" class="form-control p-1">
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
                            unset($_SESSION['imagepattern']);
                        }
                    ?>
                </div>

                 
               
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary px-5 py-3" name="team_inserted">Add team Member</button>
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
