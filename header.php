<?php
    require_once 'controller/connection.php';
    $obj = new connection();
?>
<!DOCTYPE html>
<html lang="en">
<!-- Basic -->

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Site Metas -->
    <title>Eat & Bite's</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- Site Icons -->
    <link rel="shortcut icon" href="images/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="images/apple-touch-icon.png">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Site CSS -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="css/responsive.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/custom.css">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://unpkg.com/isotope-layout@3/dist/isotope.pkgd.min.js"></script>
    <!-- CSS Hide Before Init -->

<!-- carouselTicker JS -->
<script src="js/jquery.carouselTicker.min.js"></script>

<script>
    $(document).ready(function(){
        $('#offer-box').carouselTicker();

        // Jab init ho jaye to show karo
        $('#offer-box').on('init', function() {
            $('.offer-box').addClass('carousel-initialized');
        });
    });
</script>

    

</head>

<body>
    <!-- Start Main Top -->
    <div class="main-top">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
					
                    <div class="right-phone-box">
                        <p>Call US :- <a href="03700451036"> +92 3700451036</a></p>
                    </div>
                    <div class="our-link">
                        <ul>
                            <li><a href="my-account.php"><i class="fa fa-user s_color"></i> My Account</a></li>
                            <li><a href="location.php"><i class="fas fa-location-arrow"></i> Our location</a></li>
                            <li><a href="contact-us.php"><i class="fas fa-headset"></i> Contact Us</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 ">
                    <div class="text-slid-box">
                        <div id="offer-box" class="carouselTicker ">
                            <ul class="offer-box">
                                <li>
                                    <i class="fab fa-opencart"></i> Flat 20% Off on All Zinger Burgers Today!
                                </li>
                                <li>
                                    <i class="fab fa-opencart"></i> Buy 1 Pizza, Get 1 Free Limited Time Only!
                                </li>
                                <li>
                                    <i class="fab fa-opencart"></i> Free Delivery in Gulgasht & Model Town!
                                </li>
                                <li>
                                    <i class="fab fa-opencart"></i> Combo Deals Starting Early!
                                </li>
                               
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Main Top -->

    <!-- Start Main Top -->
    <header class="main-header">
        <nav class="navbar navbar-expand-lg navbar-light bg-light navbar-default bootsnav">
            <div class="container">
                <div class="navbar-header">
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbar-menu" aria-controls="navbars-rs-food" aria-expanded="false" aria-label="Toggle navigation">
                        <i class="fa fa-bars"></i>
                    </button>
                    <a class="navbar-brand"  href="index.php"><img src="images/logo1.png" class="logo" alt="logo" width="70" ></a>
                </div>

                <div class="collapse navbar-collapse" id="navbar-menu">
                    <ul class="nav navbar-nav ml-auto" data-in="fadeInDown" data-out="fadeOutUp">
                        <li class="nav-item "><a class="nav-link" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                        <li class="nav-item"><a class="nav-link" href="gallery.php">Collections</a></li>
                        <li class="nav-item"><a class="nav-link" href="contact-us.php">Contact Us</a></li>
                         <li class="nav-item">
                            <?php
                            $wishlistCount = 0;
                            if (isset($_SESSION['user_id'])) {
                                $user_id = $_SESSION['user_id'];
                                $wishlistItems = $obj->fetch("wishlist", "*", "user_id = $user_id");
                                $wishlistCount = is_array($wishlistItems) ? count($wishlistItems) : 0;
                            }
                            ?>
                            <a href="wishlist.php" class="nav-link position-relative">
                                <i class="fas fa-heart fa-lg "></i>
                                <?php if ($wishlistCount > 0): ?>
                                    <span class=" wishlist-count-badge"><?= $wishlistCount ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li class="pt-4">
                             <?php if (isset($_SESSION['login_button']) && isset($_SESSION['user']) && $_SESSION['user'] === true): ?>
                                <a href="logout2.php" class="btn btn-danger py-1 px-3  d-inline-block d-lg-none">
                                    
                                    <i class="fa fa-sign-out-alt"></i> Logout
                                </a>
                            <?php else: ?>
                                <a href="loginform.php" class="btn btn-success py-1 px-3  d-inline-block d-lg-none">
                                    <i class="fa fa-user"></i> Login
                                </a>
                            <?php endif; ?>
                        </li>
                        
                    </ul>
                </div>

                <div class="attr-nav">
                    <ul>
                        <li class="pt-4">
                            <?php if (isset($_SESSION['login_button']) && isset($_SESSION['user']) && $_SESSION['user'] === true): ?>
                                <a href="logout2.php" class="btn btn-danger py-1 px-3 d-none d-lg-inline-block">
                                    <i class="fa fa-sign-out-alt"></i> Logout
                                </a>
                            <?php else: ?>
                                <a href="loginform.php" class="btn btn-success py-1 px-3 d-none d-lg-inline-block">
                                    <i class="fa fa-user"></i> Login
                                </a>
                            <?php endif; ?>
                        </li>

                        <li class="nav-item">
                            <?php
                            $cartCount = 0;
                            if (isset($_SESSION['user_id'])) {
                                $user_id = $_SESSION['user_id'];
                                $cartItems = $obj->fetch("cart", "*", "user_id = '$user_id'");
                                $cartCount = is_array($cartItems) ? count($cartItems) : 0;
                            }
                            ?>
                            <a href="cart.php" class="nav-link position-relative">
                                <i class="fas fa-shopping-cart fa-lg"></i>
                                <?php if ($cartCount > 0): ?>
                                    <span class="badge text-white bg-success position-absolute top--35 start-75 translate-middle rounded-pill">
                                        <?= $cartCount ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>
    </header>


    <!-- End Main Top -->