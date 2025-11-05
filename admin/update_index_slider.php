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

    $fetch_index = $obj->fetch('index_slider', '*', 'id = "' . $user_id . '" ');
 
    
?>

<div class="wrapper">
    <main class="page-content ">
     <h6 class="mb-0 text-uppercase">Update Index Slider</h6>
        <hr />
        <div class="card">
            <div class="card-body">
                <div class="border p-3 rounded">
       <form action="controller/add_slider_cont.php" method="POST" enctype="multipart/form-data">
                     <div class="row g-5 mt-3">

                         <input type="hidden" name="id" value="<?= $fetch_index[0]['id'] ?>">

                        <!-- Title -->
                        <div class="col-md-6">

                            <label for="title" class="form-label text-dark">Title</label>
                            <input type="text" name="title" id="title"   value="<?= $fetch_index[0]['title'] ?>" class="form-control p-1">
                            <?php
                                        if (isset($_SESSION['empty'])) {
                                            echo "<div class='alert alert-danger'>".$_SESSION['empty']."</div>";
                                            unset($_SESSION['empty']);
                                        }
                                ?>
                            

                        </div>

                           
                        <!-- image -->
                         <div class="col-md-6">
                            <label for="image" class="form-label">Image</label>
                            <input type="file" class="form-control" name="image">
                            <img src="../uploads/<?php echo $fetch_index[0]['image'] ?>" width="100" alt="">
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

                         <!-- Description -->
                        <div class="col-12">
                            <label for="description" class="form-label text-dark">Description</label>
                            <textarea name="description" id="description" rows="3" class="form-control p-1"><?= $fetch_index[0]['description'] ?></textarea>

                                <?php
                                        if (isset($_SESSION['empty'])) {
                                            echo "<div class='alert alert-danger'>".$_SESSION['empty']."</div>";
                                            unset($_SESSION['empty']);
                                        }
                                ?>
                            
                        </div>

                        

                      

                        
                        <div class="col-12 text-end">
                            <button type="submit" name="index_update" class="btn btn-primary px-5 py-2">Update Index</button>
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