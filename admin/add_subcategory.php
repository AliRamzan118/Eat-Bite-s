<?php
session_start();
include('../controller/connection.php');


if(isset($_SESSION['login_button']) && isset($_SESSION['admin']) && $_SESSION['admin'] === true){
    $admin_id = $_SESSION['admin_id'];
    $fetch_admin =$obj->fetch('user_registration','*','id = "'.$admin_id.'"');
    include('include/header.php');
    include('include/sidebar.php');
    include('include/topbar.php');
   
   
    
?>

<div class="wrapper">
    <main class="page-content ">
     <h6 class="mb-0 text-uppercase">Add sub Category</h6>
        <hr />
        <div class="card">
            <div class="card-body">
                <div class="border p-3 rounded">
        <form action="controller/add_subcategory_cont.php" method="POST"  enctype="multipart/form-data" >
                    <div class="row g-5 mt-3">


                        <!-- Title -->
                        <div class="col-md-6">

                            <label for="title" class="form-label text-dark">Title</label>
                            <input type="text" name="title" id="title"   value="<?= isset($_SESSION['data']['titledata']) ? $_SESSION['data']['titledata'] : '' ; ?>" class="form-control p-1">
                            <?php
                                        if (isset($_SESSION['empty'])) {
                                            echo "<div class='alert alert-danger'>".$_SESSION['empty']."</div>";
                                            unset($_SESSION['empty']);
                                        }
                                ?>

                        </div>

                        <!-- Slug -->
                        <div class="col-md-6">
                            <label for="slug" class="form-label text-dark">Slug</label>
                            <input type="text" name="slug" id="slug" value="<?= isset($_SESSION['data']['slugdata']) ? $_SESSION['data']['slugdata'] : ''; ?>" class="form-control p-1">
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

                        <!-- Status -->
                        <div class="col-md-6 pt-2">
                                    <label for="status" class="form-label mb-0">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="1">Active</option>
                                        <option value="0">Block</option>
                                    </select>
                        </div>

                        <!-- Category parent -->
                         <div class="col-md-6">
                            <label for="parent_cat" class="form-label">Parent Category</label>
                            <select name="parent_cat" class="form-control" id="parent_cat">
                                <?php
                                $parent_category = $obj->fetch("add_category" , "*" , "status = 1" );
                                foreach($parent_category as $category){
                                     echo "<option value =" . $category['id'] . " >" . $category['title'] . "</option>";
                                }
                                ?>
                            </select>

                         </div>
                        
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary px-5 py-3" name="add_subcategory">Insert Sub_Cat</button>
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