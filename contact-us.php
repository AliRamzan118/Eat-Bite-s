<?php
    session_start();
    include('header.php');
    // include 'controller\connection.php';
?>

    <!-- Start All Title Box -->
    <div class="all-title-box">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>Contact Us</h2>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active"> Contact Us </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End All Title Box -->

    <!-- Start Contact Us  -->
    <div class="contact-box-main">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-sm-12">
                    <div class="contact-form-right">
                        <h2>GET IN TOUCH</h2>
                        <p>Have a question, craving, or special request? We'd love to hear from you! Whether it's feedback, bulk orders, or just a hello. our team at Eat & Bite's is always ready to connect. Reach out via phone, WhatsApp, or our contact form, and we'll get back to you as soon as possible.</p>

                          <?php if (isset($_SESSION['message'])): ?>
                                <div class="custom-alert alert alert-info shadow-lg" id="sessionMessage">
                                    <?= $_SESSION['message'] ?>
                                    <?php unset($_SESSION['message']); ?>
                                </div>
                            <?php endif; ?>


                         <form method="post" action="controller/contactform_cont.php" enctype="">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" id="name" >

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
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="email">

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
                            <div class="mb-3">
                                <label for="number" class="form-label">Phone Number</label>
                                <input type="text" class="form-control" name="number" id="number">

                                 <?php
                                        if (isset($_SESSION['numberpattern']) && $_SESSION['numberpattern'] == TRUE) {
                                            echo "<span class='text-danger'>Please input valid Number without dash or space.</span>";
                                            unset($_SESSION['numberpattern']);
                                        }

                                        if (isset($_SESSION['number']) && $_SESSION['number'] == TRUE) {
                                            echo "<span class='text-danger'>number field is required</span>";
                                            unset($_SESSION['number']);
                                        }
                                    ?>

                            </div>
                            <div class="mb-3">
                                <label for="problem" class="form-label">Any Problem</label>
                                <input type="text" class="form-control" name="problem" id="problem">

                                <?php
                                        if (isset($_SESSION['problempattern']) && $_SESSION['problempattern'] == TRUE) {
                                            echo "<span class='text-danger'>Please input valid problem.</span>";
                                            unset($_SESSION['problempattern']);
                                        }

                                        if (isset($_SESSION['problem']) && $_SESSION['problem'] == TRUE) {
                                            echo "<span class='text-danger'>Problem field is required. please input Some words like 
                                                <ul>
                                                    <li>yes I have problem</li>
                                                    <li>No I do not have problem</li>
                                                </ul>
                                
                                            </span>";
                                            unset($_SESSION['problem']);
                                        }
                                ?>

                            </div>
                        
                            <button type="submit" class="btn btn-primary" name="contact_insert">Submit</button>
                        </form>
                    </div>
                </div>
				<div class="col-lg-4 col-sm-12">
                    <div class="contact-info-left">
                        <h2>CONTACT INFO</h2>
                        <p>Have something to say? Don't hesitate! Message, call, or drop by Eat & Bite's is always happy to hear from you. </p>
                        <ul>
                            <li>
                                <p><i class="fas fa-map-marker-alt"></i>Address: SHALIMAR ROAD OPP STREET #10 T CHOWK NEAR MODEL TOWN MULTAN</p>
                            </li>
                            <li>
                                <p><i class="fas fa-phone-square"></i>Phone: <a href="tel:03700451036">0370-0451036</a></p>
                            </li>
                            <li>
                                <p><i class="fas fa-envelope"></i>Phone: <a href="tel:03106209338">0310-6209338</a></p>
                            </li>
                        </ul>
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
</script>
   
    <?php
    include('footer.php');
   ?>