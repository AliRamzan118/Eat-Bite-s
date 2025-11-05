<?php
session_start();
    include('header.php');
    
    $obj = new connection();
  
?>

    <!-- Start Slider -->
    <div id="slides-shop" class="cover-slides">
        <ul class="slides-container">
            <?php
                $fetch_index = $obj->fetch("index_slider" , "*");

                foreach($fetch_index as $index){
            ?>
            <li class="text-center">
                <img src="uploads/<?= $index['image'] ?>" alt="Slider Image">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <h1 class="m-b-20"><?= $index['title'] ?></h1>
                            <p class="m-b-40"><?= $index['description'] ?></p>
                            <p><a class="btn hvr-hover" href="gallery.php">Shop New</a></p>
                        </div>
                    </div>
                </div>
            </li>
                <?php
                } 
                ?>
            
        </ul>
        <div class="slides-navigation">
            <a href="#" class="next"><i class="fa fa-angle-right" aria-hidden="true"></i></a>
            <a href="#" class="prev"><i class="fa fa-angle-left" aria-hidden="true"></i></a>
        </div>
    </div>
    <!-- End Slider -->

    <!-- Start Categories  -->
    <div class="categories-shop">
        <div class="container">
            <div class="row">
                <?php
                    $fetch_category = $obj->fetch('add_category', '*','status= 1');
                        if (!empty($fetch_category)) {
                            foreach($fetch_category as $catgory){
                ?>

                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                    <div class="shop-cat-box">
                        <img class="img-fluid" src="uploads/<?= $catgory['image'] ?>" alt="Category Image" style=" height: 350px; width: 100%; object-fit: cover; "  />
                       <a class="btn hvr-hover" href="category_products.php?cat_id=<?= $catgory['id'] ?>">
                            <?= $catgory['title'] ?>
                        </a>


                    </div>
                </div>

                <?php 
                            }
                        } else {
                            echo "<p>No Category found.</p>";
                        }
                   
                ?>
               
            </div>
        </div>
    </div>
    <!-- End Categories -->
	
	<div class="box-add-products">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 col-md-6 col-sm-12">
					<div class="offer-box-products">
						<img class="img-fluid" src="uploads/bonefire.jpeg" alt="Product 1" style=" height: 400px; width: 100%; object-fit: cover; " />
					</div>
				</div>
				<div class="col-lg-6 col-md-6 col-sm-12">
					<div class="offer-box-products">
						<img class="img-fluid" src="uploads/chickenburger.jpeg" alt="product 2" style=" height: 400px; width: 100%; object-fit: cover; "  />
					</div>
				</div>
			</div>
		</div>
	</div>

    <!-- Start Products  -->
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
                        <h1>Our Top Picks for You</h1>
                        <p>Explore our most loved, most ordered, and most drool-worthy bites.</p>
                    </div>
                </div>
            </div>
           

            <div class="row special-list justify-content-start ">

            <?php
                       
                        $fetch_products = $obj->fetch('products', '*');
                        

                        if (!empty($fetch_products)) {
                            foreach($fetch_products as $product){
                         ?>

        

                <div class="col-lg-3 col-md-6 special-grid  ">
                    

                    <div class="products-single fix" style="cursor: pointer;" data-link="shop-detail.php?id=<?= $product['id'] ?>" >
                        <div class="box-img-hover">
                            <div class="type-lb">
                                <p class="sale"><?= $product['slug'] ?></p>
                            </div>
                            <img src="uploads/<?= $product['image'] ?>" class="img-fluid" alt="Image" style=" height: 200px; width: 100%; object-fit: cover; " >
                            <div class="mask-icon">
                                <ul>
                                    
                                    <!-- <li>
                                        <a href="javascript:void(0);"  class="add-to-wishlist"  data-product-id="<?= $product['id'] ?>"   title="Add to Wishlist">
                                        <i class="far fa-heart"></i>
                                        </a>
                                    </li> -->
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


                                <!-- agr user login hoo gaa tab hii add to cart kr sku -->
                                <!-- <a href="javascript:;" class="add-to-cart cart" 
                                    data-product-id="
                                    style="color: #e5390f; font-weight: bold;">Add to Cart</a> -->


                            </div>
                        </div>
                       
                        <div class="why-text" style="background-color:#1c1c1c; min-height: 130px; width:100%;">
                            <h4 class="text-white" ><?= $product['title'] ?></h4>
                            <h5 class="text-white" > <?= $product['total_discount'] ?></h5>
                        </div>

                        
                        
                    </div>
                </div>
                <?php 
                            }
                        } else {
                            echo "<p>No Pizza products found.</p>";
                        }
                   
                ?>

                
            </div>
        </div>

    </div>
    <!-- End Products  -->

    <!-- Start Instagram Feed  -->
    <div class="instagram-box">
        <div class="main-instagram owl-carousel owl-theme">
            <div class="item">
                <div class="ins-inner-box">
                    <img src="images/banner3.jpg" alt="" />
                    <div class="hov-in">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="ins-inner-box">
                    <img src="images/banner2.jpg" alt="" />
                    <div class="hov-in">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="ins-inner-box">
                    <img src="images/signature-zingers.jpg" alt="" />
                    <div class="hov-in">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="ins-inner-box">
                    <img src="images/fries-bites.jpg" alt="" />
                    <div class="hov-in">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="ins-inner-box">
                    <img src="images/zest-combos1.jpg" alt="" />
                    <div class="hov-in">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="ins-inner-box">
                    <img src="images/fries-bites.jpg" alt="" />
                    <div class="hov-in">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="ins-inner-box">
                    <img src="images/banner2.jpg" alt="" />
                    <div class="hov-in">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="ins-inner-box">
                    <img src="images/signature-zingers.jpg" alt="" />
                    <div class="hov-in">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="ins-inner-box">
                    <img src="images/fries-bites.jpg" alt="" />
                    <div class="hov-in">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            <div class="item">
                <div class="ins-inner-box">
                    <img src="images/zest-combos1.jpg" alt="" />
                    <div class="hov-in">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Instagram Feed  -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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


<!-- <script>
    $(document).ready(function () {
        $('.add-to-wishlist').click(function () {
            var productId = $(this).data('product-id');

            $.ajax({
                url: 'controller/wishlist_cont.php',
                method: 'POST',
                data: { product_id: productId },
                success: function (response) {
                    if (response === 'login_required') {
                        alert("You must be logged in to add to wishlist.");
                        setTimeout(function () {
                            window.location.href = "loginform.php?msg=login_first";
                        }, 800);
                    } else {
                        alert(response);
                        location.reload();
                    }
                },
                error: function () {
                    alert('Failed to add to wishlist.');
                }
            });
        });
    });
</script> -->



<!-- agr user login hoo ga tab hii add to cart javascript -->
<!-- <script>
    $(document).ready(function () {
        $('.add-to-cart').click(function () {
            var productId = $(this).data('product-id');

            $.ajax({
                url: 'controller/addtocart_cont.php',
                method: 'POST',
                data: { product_id: productId },
                success: function (response) {
                    alert(response); // you can replace this with toast or modal
                },
                error: function () {
                    alert('Something went wrong while adding to cart.');
                }
            });
        });
    });
</script> -->




   <?php
    include('footer.php');
   ?>