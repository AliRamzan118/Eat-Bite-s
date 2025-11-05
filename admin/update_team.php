<?php


session_start();
include('../controller/connection.php');


if(isset($_SESSION['login_button']) && isset($_SESSION['admin']) && $_SESSION['admin'] === true){
    $admin_id = $_SESSION['admin_id'];
    $fetch_admin =$obj->fetch('user_registration','*','id = "'.$admin_id.'"');
    include('include/header.php');
    include('include/sidebar.php');
    include('include/topbar.php');

     if (isset($_GET['update_id'])) {
    $user_id = $_GET['update_id'];
    } else {
        echo "<p class='text-danger'>User ID not found.</p>";
        exit;
    }

    $fetchdata = $obj->fetch('team', '*', 'id = "' . $user_id . '" ');
 
    
?>

<div class="wrapper">
    <main class="page-content ">
     <h6 class="mb-0 text-uppercase">Update team Member Data</h6>
        <hr />
        <div class="card">
            <div class="card-body">
                <div class="border p-3 rounded">
       <form action="controller/add_team_cont.php" method="POST" enctype="multipart/form-data">
                     <div class="row g-5 mt-3">

                         <input type="hidden" name="id" value="<?= $fetchdata[0]['id'] ?>">

                       

                <!-- name -->
                <div class="col-md-4">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" id="name"  value="<?= $fetchdata[0]['name'] ?>" class="form-control p-1">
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
                    <input type="text" name="job_position" id="job_position"  value="<?= $fetchdata[0]['job_position'] ?>" class="form-control p-1">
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

                         <!-- Description -->
                        <div class="col-12">
                            <label for="description" class="form-label text-dark">Description</label>
                            <textarea name="description" id="description" rows="3" class="form-control p-1"><?= $fetchdata[0]['description'] ?></textarea>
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
                         <div class="col-md-6">
                            <label for="image" class="form-label">Image</label>
                            <input type="file" class="form-control" name="image">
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

                        

                        <div class="col-12 text-end">
                            <button type="submit" name="team_update" class="btn btn-primary px-5 py-2">Update team</button>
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