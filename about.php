<?php
session_start();
    include('header.php');
?>

    <!-- Start All Title Box -->
    <div class="all-title-box">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>ABOUT US</h2>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                        <li class="breadcrumb-item active">ABOUT US</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End All Title Box -->

    <!-- Start About Page  -->
    <div class="about-box-main">
        <div class="container">
            <div class="row">
				<div class="col-lg-6">
                    <div class="banner-frame"> <img class="img-fluid" src="uploads/chickenburger.jpeg" alt="about"  style=" height: 400px; width: 100%; object-fit: cover; "/>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h2 class="noo-sh-title-top">We are <span>Eat & Bite's</span></h2>
                    <p>"At Eat & Bite's, we don't just make fast food. we craft bold, unforgettable flavors that satisfy your deepest cravings. Founded in the heart of Multan, Eat & Bite's was built on one powerful idea: great taste shouldn't wait. Whether it's a juicy zinger burger, a slice of cheesy pizza, or a box full of crispy fries, every bite we serve is a celebration of flavor, quality, and freshness.
                       Our journey began with a small kitchen, a big dream, and a love for bold spices and cheesy indulgence. We realized that Multan needed a food spot that blends the spice of local cravings with the standards of international taste. and that's exactly what Eat & Bite's brings to the table.</p>
                    <p>What sets us apart is our commitment to quality ingredients, fast delivery, and unbeatable taste. We carefully select the freshest meat, prepare our sauces in-house, and toast every bun to perfection. because we believe our customers deserve nothing less. From students pulling an all-nighter, to families enjoying weekend cravings, to night owls looking for a midnight bite , Eat & Bite's is here for everyone.But Eat & Bite's isn't just about food. it's about experience."</p>
					<a class="btn hvr-hover" href="#">Read More</a>
                </div>
            </div>
            <div class="row my-5">
                <div class="col-sm-6 col-lg-4">
                    <div class="service-block-inner">
                        <h3>We are Trusted</h3>
                        <p>We are trusted because we deliver fresh, delicious food on time with quality, hygiene, and customer satisfaction at our core. </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="service-block-inner">
                        <h3>We are Professional</h3>
                        <p>We are professional in every order from food preparation to timely delivery, ensuring quality, care, and customer satisfaction always. </p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="service-block-inner">
                        <h3>We are Expert</h3>
                        <p>With years of experience and passion for flavor, we craft every meal like experts perfectly cooked, packed, and delivered fresh. </p>
                    </div>
                </div>
            </div>
            <div class="row my-4">
                <div class="col-12">
                    <h2 class="noo-sh-title">Meet Our Team</h2>
                </div>

                <?php

                    $fetch_team=$obj->fetch("team", "*");

                    if (!empty($fetch_team)) {
                            foreach($fetch_team as $team){
                    ?>
                <div class="col-sm-6 col-lg-3">
                    <div class="hover-team">
                        <div class="our-team"> <img src="uploads/<?= $team['image'] ?>" alt="" />
                            <div class="team-content">
                                <h3 class="title"> <?= $team['name'] ?></h3> <span class="post"> <?= $team['job_position'] ?></span> </div>
                            <ul class="social">
                                <li>
                                    <a href="#" class="fab fa-facebook"></a>
                                </li>
                                <li>
                                    <a href="#" class="fab fa-twitter"></a>
                                </li>
                                <li>
                                    <a href="#" class="fab fa-google-plus"></a>
                                </li>
                                <li>
                                    <a href="#" class="fab fa-youtube"></a>
                                </li>
                            </ul>
                            <div class="icon"> <i class="fa fa-plus" aria-hidden="true"></i> </div>
                        </div>
                        <div class="team-description">
                            <p><?= $team['description'] ?> </p>
                        </div>
                        <hr class="my-0"> </div>
                </div>

                <?php 
                            }
                        } else {
                            echo "<p>No Team Member found.</p>";
                        }
                ?>

            </div>
        </div>
    </div>
    <!-- End About Page -->

   
     <?php
    include('footer.php');
   ?>