<?php
    session_start();
include('controller/connection.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); 
    $products = $obj->fetch('products', '*', "id = $id");

    if (!empty($products)) {
        
    } else {
        
        echo "Product not found.";
        exit;
    }

} else {
    echo "Invalid request. Product ID is missing.";
    exit;
}

$comments = $obj->fetch('product_comment', '*', "status = 1 AND product_id = $id");

    include('header.php');
?>

    <!-- Start All Title Box -->
    <div class="all-title-box">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>Shop Detail</h2>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Shop</a></li>
                        <li class="breadcrumb-item active">Shop Detail </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End All Title Box -->

    <!-- Start Shop Detail  -->
    <div class="shop-detail-box-main">
        <div class="container">

        <?php if (isset($_SESSION['message'])): ?>
            <div class="custom-alert alert alert-info shadow-lg" id="sessionMessage">
                <?= $_SESSION['message'] ?>
                <?php unset($_SESSION['message']); ?>
            </div>
        <?php endif; ?>

            <div class="row">
                <div class="col-xl-5 col-lg-5 col-md-6">
                   <img src="uploads/<?= $products[0]['image'] ?>" alt="product Image"  class="img-fluid w-100">
                </div>
                <div class="col-xl-7 col-lg-7 col-md-6">
                    <div class="single-product-details">
                        <h2><?= $products[0]['title'] ?></h2>
                        <h5> <del><?= $products[0]['original_price'] ?></del><?= $products[0]['total_discount'] ?></h5>
                        <p class="available-stock"><span> More than 20 available / <a href="#">8 sold </a></span><p>
						<h4>Short Description:</h4>
						<p><?= $products[0]['description'] ?></p>
						

						<div class="price-box-bar">
                            <div class="cart-and-buy-btn" style="display: flex; gap: 10px; flex-wrap: wrap;">
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <form action="controller/wishlist_cont.php" method="POST" style="display:inline;">
                                        <input type="hidden" name="product_id" value="<?= $products[0]['id'] ?>">
                                        <button type="submit" class="btn hvr-hover"
                                            style="border: none; color:white; padding: 11px 20px; font-size: 14px; font-weight:bold; display: inline-flex; align-items: center; gap: 6px; cursor: pointer;">
                                            <i class="far fa-heart"></i> Add to Wishlist
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <a href="loginform.php?msg=login_first" title="Login to add to Wishlist" class="btn hvr-hover"
                                        style="padding: 11px 20px; font-size: 14px; display: inline-flex; align-items: center; gap: 6px;">
                                        <i class="fas fa-heart"></i> Add to Wishlist
                                    </a>
                                <?php endif; ?>

                                
                                    <?php if ($products[0]['status'] == 1): ?>
                                        <form method="POST" action="controller/addtocart_cont.php" style="display: inline;">
                                        <input type="hidden" name="product_id" value="<?= $products[0]['id'] ?>">
                                        <button type="submit" class="btn hvr-hover" data-fancybox-close=""
                                            style="border: none; color: white; font-weight:bold; padding: 11px 20px; font-size: 14px; cursor: pointer;">
                                            <i class="fas fa-shopping-cart"></i> Add to Cart
                                        </button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST"  style="display: inline;">
                                            <input type="hidden" name="product_id" value="<?= $products[0]['id'] ?>">
                                            <button  class="btn hvr-hover " data-fancybox-close=""
                                                style="border: none; color: white; font-weight:bold; padding: 11px 20px; font-size: 14px; cursor: not-allowed;">
                                                <i class="fas fa-shopping-cart"></i> Out of Stock
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    


                                
                            </div>
                        </div>


						<div class="add-to-btn">
							<div class="add-comp">
								
							</div>
							<div class="share-bar">
								<a class="btn hvr-hover" href="#"><i class="fab fa-facebook" aria-hidden="true"></i></a>
								<a class="btn hvr-hover" href="#"><i class="fab fa-google-plus" aria-hidden="true"></i></a>
								<a class="btn hvr-hover" href="#"><i class="fab fa-twitter" aria-hidden="true"></i></a>
								<a class="btn hvr-hover" href="#"><i class="fab fa-pinterest-p" aria-hidden="true"></i></a>
								<a class="btn hvr-hover" href="#"><i class="fab fa-whatsapp" aria-hidden="true"></i></a>
							</div>
						</div>
                    </div>
                </div>
            </div>
			
	<!-- Review Section -->
<div class="row my-5">
    <div class="card card-outline-secondary my-4">
        <div class="card-header">
            <h2>Product Reviews</h2>
        </div>
        <div class="card-body">
            <!-- Review 1 -->
        <?php foreach ($comments as $comment): {?>
            <div class="media mb-3">
                <div class="media-body">
                    <p><?=  $comment['comment']; ?></p> 
                          
                        <p class="date"> <?php
                        
                            $rawTime = $comment['created_at'];
                            $formatted = date("d M Y \\a\\t h:i A", strtotime($rawTime));
                        ?>
                         <span class="pe-4">By <?= $comment['name']; ?></span>
                        Commented on: <?php echo $formatted; ?> 
                    </p>
                    <p><?php if (!empty($comment['reply'])): ?>
                                       
                            <strong>Admin Reply:</strong>
                            <p><?php echo $comment['reply']; ?></p>
                                    
                        <?php endif; ?>
                    </p>
                </div>
            </div>
            <hr>
        <?php } endforeach; ?>    

           

           

            <!-- Leave Review Button -->
            <a href="#" class="btn hvr-hover" data-bs-toggle="offcanvas" data-bs-target="#reviewCanvas" aria-controls="reviewCanvas">
                Leave a Review
            </a>

                <?php if (isset($_SESSION['message'])): ?>
                    <div class="custom-alert alert alert-info shadow-lg" id="sessionMessage">
                        <?= $_SESSION['message'] ?>
                        <?php unset($_SESSION['message']); ?>
                    </div>
                <?php endif; ?>

        </div>
    </div>
</div>

            <!-- Offcanvas Start -->
            <div class="offcanvas offcanvas-start" data-bs-backdrop="static" tabindex="-1" id="reviewCanvas" aria-labelledby="reviewCanvasLabel">
                <div class="offcanvas-header">
                    <h1 class="offcanvas-title" id="reviewCanvasLabel">Leave Your Review</h1>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    
                   


                  <form  method="post" action="controller/contactform_cont.php"  id="commentForm">
                     <div class="row">
                        <input type="hidden" name="product_id" value="<?= $products[0]['id'] ?>">

                        <div class="col-12">
                           <div class="form-group">
                            <label for="name" class="form-label">Name</label>
                              <input class="form-control" name="name" id="name" type="text" placeholder="Name">
                               <?php
                                        if (isset($_SESSION['name']) && $_SESSION['name'] == TRUE) {
                                            echo "<span class='text-danger'>Name field is required.</span>";
                                            unset($_SESSION['name']);
                                        }

                                        if (isset($_SESSION['namepattern']) && $_SESSION['namepattern'] == TRUE) {
                                            echo "<span class='text-danger'>Only letters, numbers, and spaces are allowed in name.</span>";
                                            unset($_SESSION['namepattern']);
                                        }
                                 ?>

                           </div>
                        </div>
                        <div class="col-12">
                           <div class="form-group">
                              <label for="email" class="form-label">Email</label>
                              <input class="form-control" name="email" id="email" type="email" placeholder="Email">

                               <?php
                                        if (isset($_SESSION['email']) && $_SESSION['email'] == TRUE) {
                                            echo "<span class='text-danger'>Email field is required.</span>";
                                            unset($_SESSION['email']);
                                        }

                                        if (isset($_SESSION['emailpattern']) && $_SESSION['emailpattern'] == TRUE) {
                                            echo "<span class='text-danger'>Please input valid Email.</span>";
                                            unset($_SESSION['emailpattern']);
                                        }
                                        if (isset($_SESSION['emailexists']) && $_SESSION['emailexists'] == TRUE) {
                                            echo "<span class='text-danger'>This Email already existsPlease Input another Email.</span>";
                                            unset($_SESSION['emailexists']);
                                        }
                                    ?>

                           </div>
                        </div>

                        <div class="col-12">
                           <div class="form-group">
                              <label for="comment" class="form-label">Review</label>
                              <textarea class="form-control w-100" name="comment" id="comment" cols="10" rows="3"
                                 placeholder="Write Comment"></textarea>
                                  <?php
                                        if (isset($_SESSION['commentpattern']) && $_SESSION['commentpattern'] == TRUE) {
                                            echo "<span class='text-danger'>Please input valid Review.</span>";
                                            unset($_SESSION['commentpattern']);
                                        }

                                        if (isset($_SESSION['comment']) && $_SESSION['comment'] == TRUE) {
                                            echo "<span class='text-danger'>Review field is required. please input Some words 
                                               
                                
                                            </span>";
                                            unset($_SESSION['comment']);
                                        }
                                ?>
                           </div>
                        </div>
                       
                     </div>
                     <div class="form-group">
                        <button type="submit" class="button button-contactForm btn_1 boxed-btn" name="reply_insert">Send Message</button>
                     </div>
                  </form>
                </div>
            </div>

            <div class="row my-5">
                <div class="col-lg-12">
                    <div class="title-all text-center">
                        <h1>Featured Products</h1>
                        <p>Handpicked for true food lovers our most loved, most ordered, and most craved item of the week!</p>
                    </div>
                    <div class="featured-products-box owl-carousel owl-theme">
                        <?php
                                
                                    $fetch_products = $obj->fetch('products', '*');

                                    if (!empty($fetch_products)) {
                                        foreach($fetch_products as $product){
                        ?>
                            <div class="item">
                                <div class="products-single fix"  style="cursor: pointer;" data-link="shop-detail.php?id=<?= $product['id'] ?>" >
                                    <div class="box-img-hover">
                                        <img src="uploads/<?= $product['image'] ?>" class="img-fluid" alt="Image" style=" height: 200px; width: 100%; object-fit: cover; " >
                                        <div class="mask-icon">
                                                <ul>
                                                    <!-- <li><a href="shop-detail.php?id=<?= $product['id'] ?>" data-toggle="tooltip" data-placement="right" title="View"><i class="fas fa-eye"></i></a></li> -->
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
                                    <div class="why-text">
                                    <h4><?= $product['title'] ?></h4>
                                    <h5> <?= $product['total_discount'] ?></h5>
                                </div>
                                </div>
                            </div>

                        <?php 
                            }
                                } else {
                                    echo "<p>No  products found.</p>";
                                }
                           
                        ?>

                       
                    </div>
                </div>
            </div>

        </div>
    </div>
    <!-- End Cart -->

    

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

   
   <?php
    include('footer.php');
   ?>