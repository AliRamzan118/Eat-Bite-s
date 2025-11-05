<?php
  session_start();
include('controller/connection.php');
  $obj = new connection();



// Now handle logged-in users only for checkout access
if(isset($_SESSION['login_button']) && isset($_SESSION['user']) && $_SESSION['user'] === true){
    
    include('header.php');
    // Allow guest cart
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 'guest_' . uniqid();
}

$user_id = $_SESSION['user_id'];



    
?>

    <!-- Start All Title Box -->
    <div class="all-title-box">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>Wishlist</h2>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Shop</a></li>
                        <li class="breadcrumb-item active">Wishlist</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End All Title Box -->

    <!-- Start Wishlist  -->
    <div class="wishlist-box-main">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="table-main table-responsive">
                        <table class="table">
                            <?php if (isset($_SESSION['message'])): ?>
                                <div class="custom-alert alert alert-info shadow-lg" id="sessionMessage">
                                    <?= $_SESSION['message'] ?>
                                    <?php unset($_SESSION['message']); ?>
                                </div>
                            <?php endif; ?>
                             

                          
                            <thead>
                                <tr>
                                    <th>Images</th>
                                    <th>Product Name</th>
                                    <th>Unit Price </th>
                                    <th>Stock</th>
                                    <th>Add Item</th>
                                    <th>Remove</th>
                                </tr>
                            </thead>
                            <tbody>
                                   <?php
                                  $wishlistItems = $obj->customQuery("
                                    SELECT 
                                        wishlist.id AS wishlist_id,
                                        products.id AS product_id,
                                        products.title,
                                        products.total_discount,
                                        products.image,
                                        products.status
                                    FROM wishlist
                                    JOIN products ON wishlist.product_id = products.id
                                    WHERE wishlist.user_id = '$user_id'
                                ");

                                ?>
                            <?php if ($wishlistItems): ?>
                                <?php foreach ($wishlistItems as $item): ?>
                                    <tr>
                                        <td class="thumbnail-img">
                                            <a href="#">
                                                <img class="img-fluid" src="uploads/<?= $item['image'] ?>" alt="<?= $item['title'] ?>" />
                                            </a>
                                        </td>
                                        <td class="name-pr">
                                            <a href="#">
                                                <?= htmlspecialchars($item['title']) ?>
                                            </a>
                                        </td>
                                       <?php
                                            $price = str_replace("Rs.", "", $item['total_discount']); // remove Rs.
                                            $price = floatval($price); // convert to float
                                            ?>
                                            <td class="price-pr">
                                                <p>Rs <?= number_format($price, 2) ?></p>
                                            </td>
                                        <td class="quantity-box">
                                           <?php if ($item['status'] == 1): ?>
                                                <span style="background-color: green; color: white; padding: 5px 10px; border-radius: 4px;">In Stock</span>
                                            <?php else: ?>
                                                <span style="background-color: red; color: white; padding: 5px 10px; border-radius: 4px;">Out of Stock</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="add-pr">

                                        <?php if ($item['status'] == 1): ?>
                                            <a href="controller/addtocart2_cont.php?product_id=<?= $item['product_id'] ?>" class="btn btn-sm btn-primary">Add to Cart</a>
                                    <?php else: ?>
                                     <a class="btn btn-sm btn-danger" style="cursor: not-allowed;" >Out of Stock</a>

                                    <?php endif; ?>
                                            
                                        </td>
                                        <td class="remove-pr">                
                                                <a href="controller/remove_wishlist.php?wishlist_id=<?= $item['wishlist_id'] ?>" onclick="return confirm('Are you sure you want to remove this item?')">
                                                    <i class="fas fa-times"></i>
                                                </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">Your wishlist is empty.</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Wishlist -->


    <script>
    
    setTimeout(function () {
        var alertBox = document.getElementById('sessionMessage');
        if (alertBox) {
            alertBox.style.transition = 'opacity 0.5s ease';
            alertBox.style.opacity = '0';
            setTimeout(function () {
                alertBox.remove();
            }, 500); 
        }
    }, 3000); 
</script>

  
  <?php
    include('footer.php');
    } else {
    $_SESSION['access_denied'] = TRUE;
    header('Location:loginform.php');
    exit;

}