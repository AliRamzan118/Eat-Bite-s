<?php
session_start();
    include('header.php');
    // include('controller/connection.php');
    $obj = new connection();
?>

    <!-- Start All Title Box -->
    <div class="all-title-box">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>Services</h2>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Services</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End All Title Box -->

    <!-- Start Gallery  -->
    <div class="products-box">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="title-all text-center">
                        <h1>Our Collections</h1>
                        <p>A visual taste of Eat & Bite's explore our sizzling dishes, behind-the-scenes moments, and mouth-watering food shots.</p>
                         <?php if (isset($_SESSION['message'])): ?>
                        <div class="custom-alert alert alert-info shadow-lg" id="sessionMessage">
                            <?= $_SESSION['message'] ?>
                            <?php unset($_SESSION['message']); ?>
                        </div>
                    <?php endif; ?>
                    </div>
                </div>
            </div>
            <!-- piza deal start -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="special-menu text-start">
                        <h2 class="glow-text">Pizza Products</h2>
                    </div>
                   
                </div>
            </div>
            <div class="row special-list">
                    <?php
                    $pizzaCategory = $obj->fetch('add_category', '*', "title = 'Pizza'");

                    if ($pizzaCategory && isset($pizzaCategory[0]['id'])) {
                        $pizzaCategoryId = $pizzaCategory[0]['id'];
                        $fetch_products = $obj->fetch('products', '*', "parent_cat = '$pizzaCategoryId'");

                        if (!empty($fetch_products)) {
                            foreach($fetch_products as $product){
                    ?>
                    <div class="col-lg-3 col-md-6 special-grid Pizzas">
                       

                        <div class="products-single fix"  style="cursor: pointer;" data-link="shop-detail.php?id=<?= $product['id'] ?>">
                            <div class="box-img-hover">
                                <div class="type-lb">
                                    <p class="sale"><?= $product['slug'] ?></p>
                                </div>
                                <img src="uploads/<?= $product['image'] ?>" class="img-fluid" alt="Image" style=" height: 200px; width: 100%; object-fit: cover; " >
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
                            <div class="text-center mt-0" style="background-color:#1c1c1c;">
                                <h5 class="pt-2 fw-bold text-white"><?= $product['title'] ?></h5>
                                <h5 class=" fw-bold text-white">Rs:<?= $product['total_discount'] ?></h5>
                            </div>
                        </div>
                    </div>
                    <?php 
                            }
                        } else {
                            echo "<p>No Pizza products found.</p>";
                        }
                    } else {
                        echo "<p>Pizza category not found.</p>";
                    }
                    ?>
            </div>
             <hr>

            <!-- piza deal end -->

            <!-- Burger deal Start -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="special-menu text-start">
                        <h2 class="glow-text">Burger Products</h2>
                    </div>
                  
                </div>
            </div>
            <div class="row special-list">
                    <?php
                    $burgerCategory = $obj->fetch('add_category', '*', "title = 'Burger'");

                    if ($burgerCategory && isset($burgerCategory[0]['id'])) {
                        $burgerCategoryId = $burgerCategory[0]['id'];
                        $fetch_products = $obj->fetch('products', '*', "parent_cat = '$burgerCategoryId'");

                        if (!empty($fetch_products)) {
                            foreach($fetch_products as $product){
                    ?>
                    <div class="col-lg-3 col-md-6 special-grid Pizzas">
                        <div class="products-single fix"  style="cursor: pointer;" data-link="shop-detail.php?id=<?= $product['id'] ?>">
                            <div class="box-img-hover">
                                <div class="type-lb">
                                    <p class="sale"><?= $product['slug'] ?></p>
                                </div>
                                <img src="uploads/<?= $product['image'] ?>" class="img-fluid" alt="Image" style=" height: 200px; width: 100%; object-fit: cover; " >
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
                            <div class="text-center mt-0" style="background-color:#1c1c1c;">
                                <h5 class="pt-2 fw-bold text-white"><?= $product['title'] ?></h5>
                                <h5 class=" fw-bold text-white">Rs:<?= $product['total_discount'] ?></h5>
                            </div>
                        </div>
                    </div>
                    <?php 
                            }
                        } else {
                            echo "<p>No Burger products found.</p>";
                        }
                    } else {
                        echo "<p>Burger category not found.</p>";
                    }
                    ?>
            </div>
              <hr>

            <!-- Burger deal end -->

             <!-- Roll deal Start -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="special-menu text-start">
                        <h2 class="glow-text">Roll Products</h2>
                    </div>
                    
                </div>
            </div>
            <div class="row special-list">
                    <?php
                    $RollCategory = $obj->fetch('add_category', '*', "title = 'Roll'");

                    if ($RollCategory && isset($RollCategory[0]['id'])) {
                        $RollCategoryId = $RollCategory[0]['id'];
                        $fetch_products = $obj->fetch('products', '*', "parent_cat = '$RollCategoryId'");

                        if (!empty($fetch_products)) {
                            foreach($fetch_products as $product){
                    ?>
                    <div class="col-lg-3 col-md-6 special-grid Pizzas">
                        <div class="products-single fix"  style="cursor: pointer;" data-link="shop-detail.php?id=<?= $product['id'] ?>">
                            <div class="box-img-hover">
                                <div class="type-lb">
                                    <p class="sale"><?= $product['slug'] ?></p>
                                </div>
                                <img src="uploads/<?= $product['image'] ?>" class="img-fluid" alt="Image" style=" height: 200px; width: 100%; object-fit: cover; " >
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
                           <div class="text-center mt-0" style="background-color:#1c1c1c;">
                                <h5 class="pt-2 fw-bold text-white"><?= $product['title'] ?></h5>
                                <h5 class=" fw-bold text-white">Rs:<?= $product['total_discount'] ?></h5>
                            </div>
                        </div>
                    </div>
                    <?php 
                            }
                        } else {
                            echo "<p>No Roll products found.</p>";
                        }
                    } else {
                        echo "<p>Roll category not found.</p>";
                    }
                    ?>
            </div>
            <hr>
            <!-- Roll deal end -->

            <!-- Fries&Pasta deal Start -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="special-menu text-start">
                        <h2 class="glow-text">Fries & Pasta Products</h2>
                    </div>
                    
                </div>
            </div>
            <div class="row special-list">
                    <?php
                    $friesCategory = $obj->fetch('add_category', '*', "title = 'Fries & Pasta'");

                    if ($friesCategory && isset($friesCategory[0]['id'])) {
                        $friesCategoryId = $friesCategory[0]['id'];
                        $fetch_products = $obj->fetch('products', '*', "parent_cat = '$friesCategoryId'");

                        if (!empty($fetch_products)) {
                            foreach($fetch_products as $product){
                    ?>
                    <div class="col-lg-3 col-md-6 special-grid Pizzas">
                        <div class="products-single fix"  style="cursor: pointer;" data-link="shop-detail.php?id=<?= $product['id'] ?>">
                            <div class="box-img-hover">
                                <div class="type-lb">
                                    <p class="sale"><?= $product['slug'] ?></p>
                                </div>
                                <img src="uploads/<?= $product['image'] ?>" class="img-fluid" alt="Image" style=" height: 200px; width: 100%; object-fit: cover; " >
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
                            <div class="text-center mt-0" style="background-color:#1c1c1c;">
                                <h5 class="pt-2 fw-bold text-white"><?= $product['title'] ?></h5>
                                <h5 class=" fw-bold text-white">Rs:<?= $product['total_discount'] ?></h5>
                            </div>
                        </div>
                    </div>
                    <?php 
                            }
                        } else {
                            echo "<p>No Fries And Pasta products found.</p>";
                        }
                    } else {
                        echo "<p>Freis And Pasta category not found.</p>";
                    }
                    ?>
            </div>
            <hr>
            <!-- Fries&Pasta deal end -->

             <!-- Broast deal Start -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="special-menu text-start">
                        <h2 class="glow-text">Broast Products</h2>
                    </div>
                    
                </div>
            </div>
            <div class="row special-list">
                    <?php
                    $BroastCategory = $obj->fetch('add_category', '*', "title = 'Broast'");

                    if ($BroastCategory && isset($BroastCategory[0]['id'])) {
                        $BroastCategoryId = $BroastCategory[0]['id'];
                        $fetch_products = $obj->fetch('products', '*', "parent_cat = '$BroastCategoryId'");

                        if (!empty($fetch_products)) {
                            foreach($fetch_products as $product){
                    ?>
                    <div class="col-lg-3 col-md-6 special-grid Pizzas">
                        <div class="products-single fix"  style="cursor: pointer;" data-link="shop-detail.php?id=<?= $product['id'] ?>">
                            <div class="box-img-hover">
                                <div class="type-lb">
                                    <p class="sale"><?= $product['slug'] ?></p>
                                </div>
                                <img src="uploads/<?= $product['image'] ?>" class="img-fluid" alt="Image" style=" height: 200px; width: 100%; object-fit: cover; " >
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
                            <div class="text-center mt-0" style="background-color:#1c1c1c; min-height: 100px; width:100%;">
                                <h5 class="pt-2 fw-bold text-white"><?= $product['title'] ?></h5>
                                <h5 class=" fw-bold text-white">Rs:<?= $product['total_discount'] ?></h5>
                            </div>
                        </div>
                    </div>
                    <?php 
                            }
                        } else {
                            echo "<p>No Broast products found.</p>";
                        }
                    } else {
                        echo "<p>Broast category not found.</p>";
                    }
                    ?>
            </div>
            <hr>
            <!-- Broast deal end -->

             <!-- Regular deal Start -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="special-menu text-start">
                        <h2 class="glow-text">Regular deal </h2>
                    </div>
                    
                </div>
            </div>
            <div class="row special-list">
                    <?php
                    $RegularCategory = $obj->fetch('add_category', '*', "title = 'Regular Deals'");

                    if ($RegularCategory && isset($RegularCategory[0]['id'])) {
                        $RegularCategoryId = $RegularCategory[0]['id'];
                        $fetch_products = $obj->fetch('products', '*', "parent_cat = '$RegularCategoryId'");

                        if (!empty($fetch_products)) {
                            foreach($fetch_products as $product){
                    ?>
                    <div class="col-lg-3 col-md-6 special-grid Pizzas">
                        <div class="products-single fix"  style="cursor: pointer;" data-link="shop-detail.php?id=<?= $product['id'] ?>">
                            <div class="box-img-hover">
                                <div class="type-lb">
                                    <p class="sale"><?= $product['slug'] ?></p>
                                </div>
                                <img src="uploads/<?= $product['image'] ?>" class="img-fluid" alt="Image" style=" height: 200px; width: 100%; object-fit: cover; " >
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
                            <div class="text-center mt-0" style="background-color:#1c1c1c; min-height: 100px; width:100%;">
                                <h5 class="pt-2 fw-bold text-white"><?= $product['title'] ?></h5>
                                <h5 class=" fw-bold text-white">Rs:<?= $product['total_discount'] ?></h5>
                            </div>
                        </div>
                    </div>
                    <?php 
                            }
                        } else {
                            echo "<p>No Regular  products found.</p>";
                        }
                    } else {
                        echo "<p>Regular  category not found.</p>";
                    }
                    ?>
            </div>
            <hr>
            <!-- Regular Deal  end -->

            <!-- Family and Friend deal Start -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="special-menu text-start">
                        <h2 class="glow-text">Friendly & Family Deal </h2>
                    </div>
                    
                </div>
            </div>
            <div class="row special-list">
                    <?php
                    $FamilyCategory = $obj->fetch('add_category', '*', "title = 'Friendly & Family Deal'");

                    if ($FamilyCategory && isset($FamilyCategory[0]['id'])) {
                        $FamilyCategoryId = $FamilyCategory[0]['id'];
                        $fetch_products = $obj->fetch('products', '*', "parent_cat = '$FamilyCategoryId'");

                        if (!empty($fetch_products)) {
                            foreach($fetch_products as $product){
                    ?>
                    <div class="col-lg-3 col-md-6 special-grid Pizzas">
                        <div class="products-single fix"  style="cursor: pointer;" data-link="shop-detail.php?id=<?= $product['id'] ?>">
                            <div class="box-img-hover">
                                <div class="type-lb">
                                    <p class="sale"><?= $product['slug'] ?></p>
                                </div>
                                <img src="uploads/<?= $product['image'] ?>" class="img-fluid" alt="Image" style=" height: 200px; width: 100%; object-fit: cover; " >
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
                            <div class="text-center mt-0" style="background-color:#1c1c1c; min-height: 100px; width:100%;">
                                <h5 class="pt-2 fw-bold text-white"><?= $product['title'] ?></h5>
                                <h5 class=" fw-bold text-white">Rs:<?= $product['total_discount'] ?></h5>
                            </div>
                        </div>
                    </div>
                    <?php 
                            }
                        } else {
                            echo "<p>No Family And Friend  products found.</p>";
                        }
                    } else {
                        echo "<p>Family And Friend  category not found.</p>";
                    }
                    ?>
            </div>
            <hr>
            <!-- Family And Friend Deal  end -->

            <!-- Bevarage deal Start -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="special-menu text-start">
                        <h2 class="glow-text">Bavereges deal </h2>
                    </div>
                    
                </div>
            </div>
            <div class="row special-list">
                    <?php
                    $BevaregeCategory = $obj->fetch('add_category', '*', "title = 'Bavereges'");

                    if ($BevaregeCategory && isset($BevaregeCategory[0]['id'])) {
                        $BevaregeCategoryId = $BevaregeCategory[0]['id'];
                        $fetch_products = $obj->fetch('products', '*', "parent_cat = '$BevaregeCategoryId'");

                        if (!empty($fetch_products)) {
                            foreach($fetch_products as $product){
                    ?>
                    <div class="col-lg-3 col-md-6 special-grid Pizzas">
                        <div class="products-single fix"  style="cursor: pointer;" data-link="shop-detail.php?id=<?= $product['id'] ?>">
                            <div class="box-img-hover">
                                <div class="type-lb">
                                    <p class="sale"><?= $product['slug'] ?></p>
                                </div>
                                <img src="uploads/<?= $product['image'] ?>" class="img-fluid" alt="Image" style=" height: 200px; width: 100%; object-fit: cover; " >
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
                            <div class="text-center mt-0" style="background-color:#1c1c1c;min-height: 80px; width:100%;">
                                <h5 class="pt-2 fw-bold text-white"><?= $product['title'] ?></h5>
                                <h5 class=" fw-bold text-white">Rs:<?= $product['total_discount'] ?></h5>
                            </div>
                        </div>
                    </div>
                    <?php 
                            }
                        } else {
                            echo "<p>No Bevarage  products found.</p>";
                        }
                    } else {
                        echo "<p>Bevarage  category not found.</p>";
                    }
                    ?>
            </div>
            <hr>
            <!-- Bevarage Deal  end -->

        </div>
    </div>
    <!-- End Gallery  -->

    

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