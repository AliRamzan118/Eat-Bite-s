<?php
session_start();
include('../controller/connection.php');
$obj = new connection();
if(isset($_SESSION['login_button']) && isset($_SESSION['admin']) && $_SESSION['admin'] === true){
    include('include/header.php');
   
   

  if (isset($_GET['update_id'])) {
    $user_id = $_GET['update_id'];
} else {
    echo "<p class='text-danger'>User ID not found.</p>";
    exit;
}


    $admin_id =  $_SESSION['admin_id'];
    $fetch_admin = $obj->fetch('user_registration','*','id = "'.$admin_id.'"');
    
    $fetch_category = $obj->fetch('add_category', '*', 'id = "' . $user_id . '" ');
    include('include/sidebar.php');
    include('include/topbar.php');
    
   
?>

<div class="wrapper">
    <main class="page-content">
    <h6 class="mb-0 text-uppercase">Update category</h6>
    <hr />
    <div class="card">
        <div class="card-body">
            <div class="border p-3 rounded">

   

        <form action="controller/add_category_cont.php" method="POST"  enctype="multipart/form-data" >
                    <div class="row g-5">

                   

                    <!-- Titel -->
                        <div class="col-md-6">

                    <input type="hidden" name="id" value="<?= $fetch_category[0]['id'] ?>">


                            <label for="title" class="form-label">Title</label>
                            <input type="text" name="title" id="title"   value="<?= $fetch_category[0]['title'] ?>" class="form-control p-1">
                           <?php
                                        if (isset($_SESSION['empty'])) {
                                            echo "<div class='alert alert-danger'>".$_SESSION['empty']."</div>";
                                            unset($_SESSION['empty']);
                                        }
                                    ?>
                        </div>

                    <!-- Slug -->
                        <div class="col-md-6">

                            <label for="slug" class="form-label">Slug</label>
                            <input type="text" name="slug" id="slug"   value="<?= $fetch_category[0]['slug'] ?>" class="form-control p-1">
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
                            <img src="../uploads/<?php echo $fetch_category[0]['image'] ?>" width="100" alt="">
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


                        <!-- status -->
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status"  class="form-select">
                                <option value="1" <?php if($fetch_category[0]['status'] == 1) { echo 'selected';} ?> >Active</option>
                                <option value="0" <?php if($fetch_category[0]['status'] == 0) { echo 'selected';} ?>>Block</option>
                            </select>

                        </div>

                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary px-5 py-3" name="category_update">Update Category</button>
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
