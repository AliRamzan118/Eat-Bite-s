<?php
session_start();
include('controller/connection.php');
$obj = new connection();
include('header.php');

if (isset($_GET['cat_id'])) {
    $cat_id = intval($_GET['cat_id']);

    // Fetch category name
    $category = $obj->fetch('add_category', '*', "id = $cat_id");
    // Fetch products from products table
    $products = $obj->fetch('products', '*', "parent_cat = $cat_id");
}
?>

<div class="products-box">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
    
                    <?php if (isset($_SESSION['message'])): ?>
                        <div class="custom-alert alert alert-info shadow-lg" id="sessionMessage">
                            <?= $_SESSION['message'] ?>
                            <?php unset($_SESSION['message']); ?>
                        </div>
                    <?php endif; ?>


                    <div class="title-all text-center">
                        <?php  if (!empty($category)) {
                            echo "<h1 class='text-center my-4'>Products in " . htmlspecialchars($category[0]['title']) . "</h1>";
                        } ?>
                       
                    </div>
                </div>
            </div>
           

            <div class="row special-list justify-content-start ">

            <?php
                       
                        if (!empty($products)) {
                            foreach($products as $product){
                         ?>

                <div class="col-lg-3 col-md-6 special-grid  ">
                    

                    <div class="products-single fix" style="cursor: pointer;" data-link="shop-detail.php?id=<?= $product['id'] ?>" >
                        <div class="box-img-hover">
                            <div class="type-lb">
                                <p class="sale"><?= $product['slug'] ?></p>
                            </div>
                            <img src="uploads/<?= $product['image'] ?>" class="img-fluid" alt="Image"  style=" height: 200px; width: 100%; object-fit: cover; " >
                            <div class="mask-icon">
                                <ul>
                                   
                                    
                                    <?php if (isset($_SESSION['user_id'])): ?>
                                        <li>
                                            <form action="controller/wishlist_cont.php" method="POST" style="display:inline;">
                                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                               <button type="submit" title="Add to Wishlist" class="wishlist-btn">
                                                    <i class="far fa-heart"></i>
                                                </button>
                                            </form>
                                        </li>
                                    <?php else: ?>
                                        <li>
                                            <a href="loginform.php?msg=login_first" title="Login to add to Wishlist"  >
                                                <i class="far fa-heart" ></i>
                                            </a>
                                        </li>
                                    <?php endif; ?>




                                </ul>


                                <?php if ($product['status'] == 1): ?>
                                    <form method="POST" action="controller/addtocart_cont.php" >
                                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                    <button type="submit" style="background-color: transparent; border: none; color: #e5390f; font-weight: bold; cursor: pointer;" ><a  class="cart">Add to Cart</a></button>
                                </form>
                                <?php else: ?>
                                     <button disabled style="background-color: transparent; border: none; color: #e5390f; font-weight: bold; cursor: not-allowed;" ><a  class="cart">Out of Stock</a></button>
                                <?php endif; ?>

                            </div>
                        </div>
                        <div class="why-text" style="background-color:#1c1c1c; min-height: 130px; width:100%;" >
                            <h4 class="text-white" ><?= $product['title'] ?></h4>
                            <h5> <?= $product['total_discount'] ?></h5>
                        </div>
                    </div>
                </div>
                <?php 
                            }
                        } else {
                            echo "<p>No products found.</p>";
                        }
                   
                ?>

                
            </div>
        </div>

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

    document.querySelectorAll('.products-single').forEach(function(card) {
    card.addEventListener('click', function() {
        window.location.href = this.getAttribute('data-link');
    });
     });
</script>

<?php include('footer.php'); ?>
