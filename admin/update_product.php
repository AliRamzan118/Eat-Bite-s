<?php


session_start();
include('../controller/connection.php');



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

    $fetch_products = $obj->fetch('products', '*', 'id = "' . $user_id . '" ');
 
    
?>

<div class="wrapper">
    <main class="page-content ">
     <h6 class="mb-0 text-uppercase">Update Product</h6>
        <hr />
        <div class="card">
            <div class="card-body">
                <div class="border p-3 rounded">
       <form action="controller/add_product_cont.php" method="POST" enctype="multipart/form-data">
                     <div class="row g-5 mt-3">

                         <input type="hidden" name="id" value="<?= $fetch_products[0]['id'] ?>">

                        <!-- Title -->
                        <div class="col-md-6">

                            <label for="title" class="form-label text-dark">Title</label>
                            <input type="text" name="title" id="title"   value="<?= $fetch_products[0]['title'] ?>" class="form-control p-1">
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
                            <input type="text" name="slug" id="slug" value="<?= $fetch_products[0]['slug'] ?>" class="form-control p-1">
                                <?php
                                        if (isset($_SESSION['empty'])) {
                                            echo "<div class='alert alert-danger'>".$_SESSION['empty']."</div>";
                                            unset($_SESSION['empty']);
                                        }
                                ?>
                            
                        </div>

                        <!-- Product Number -->
                        <div class="col-md-6">
                            <label for="p_number" class="form-label text-dark">Product Number</label>
                            <input type="text" name="p_number" id="p_number" value="<?= $fetch_products[0]['product_number'] ?>" class="form-control p-1">
                                <?php
                                        if (isset($_SESSION['empty'])) {
                                            echo "<div class='alert alert-danger'>".$_SESSION['empty']."</div>";
                                            unset($_SESSION['empty']);
                                        }
                                ?>
                            
                        </div>

                         <!-- Original Price -->
                        <div class="col-md-6">
                            <label for="original" class="form-label text-dark">Original Price</label>
                            <input type="text" name="original" id="original" value="<?= $fetch_products[0]['original_price'] ?>" class="form-control p-1">
                                <?php
                                        if (isset($_SESSION['empty'])) {
                                            echo "<div class='alert alert-danger'>".$_SESSION['empty']."</div>";
                                            unset($_SESSION['empty']);
                                        }
                                ?>
                            
                        </div>

                         <!-- Discount Price -->
                        <div class="col-md-6">
                            <label for="discount" class="form-label text-dark">Discount Price</label>
                            <input type="text" name="discount" id="discount" value="<?= $fetch_products[0]['discount_price'] ?>" class="form-control p-1">
                                <?php
                                        if (isset($_SESSION['empty'])) {
                                            echo "<div class='alert alert-danger'>".$_SESSION['empty']."</div>";
                                            unset($_SESSION['empty']);
                                        }
                                ?>
                            
                        </div>

                         <!-- Total Discount -->
                        <div class="col-md-6">
                            <label for="total" class="form-label text-dark">Total Discount</label>
                            <input type="text" name="total" id="total" value="<?= $fetch_products[0]['total_discount'] ?>" class="form-control p-1">
                                <?php
                                        if (isset($_SESSION['empty'])) {
                                            echo "<div class='alert alert-danger'>".$_SESSION['empty']."</div>";
                                            unset($_SESSION['empty']);
                                        }
                                ?>
                            
                        </div>

                          <!--  parent Category -->
                         <div class="col-md-6">
                            <label for="parent_cat" class="form-label">Parent Category</label>
                            <select name="parent_cat" class="form-control" id="parent_cat">
                                        <?php
                                        $parent_category = $obj->fetch("add_category", "*", "status = 1");
                                        foreach ($parent_category as $category) {
                                            $selected = ($fetch_products[0]['parent_cat'] == $category['id']) ? 'selected' : '';
                                            echo '<option value="' . $category['id'] . '" ' . $selected . '>' . $category['title'] . '</option>';
                                        }
                                        ?>
                                    </select>


                         </div>

                         <!-- Status -->
                        <div class="col-md-6 pt-2">
                                    <label for="status" class="form-label mb-0">Status</label>
                                    <select name="status" class="form-select">
                                    <option value="1" <?= $fetch_products[0]['status'] == 1 ? 'selected' : '' ?>>Active</option>
                                    <option value="0" <?= $fetch_products[0]['status'] == 0 ? 'selected' : '' ?>>Block</option>

                                </select>
                        </div>
                           
                        <!-- image -->
                         <div class="col-md-6">
                            <label for="image" class="form-label">Image</label>
                            <input type="file" class="form-control" name="image">
                            <img src="../uploads/<?php echo $fetch_products[0]['image'] ?>" width="100" alt="">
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
                            <label for="description" class="form-label text-dark">Slug</label>
                            <textarea name="description" id="description" rows="3" class="form-control p-1"><?= $fetch_products[0]['description'] ?></textarea>

                                <?php
                                        if (isset($_SESSION['empty'])) {
                                            echo "<div class='alert alert-danger'>".$_SESSION['empty']."</div>";
                                            unset($_SESSION['empty']);
                                        }
                                ?>
                            
                        </div>

                        
                        <div class="col-12 text-end">
                            <button type="submit" name="product_update" class="btn btn-primary px-5 py-2">Update Product</button>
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


?>