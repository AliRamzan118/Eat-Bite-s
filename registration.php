<?php
session_start();

include 'controller\connection.php';

?>


<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Eat & Bite's</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">

    <style>
/* Gradient animated background */
body {
    background: linear-gradient(270deg, #00c6ff, #0072ff, #ff758c, #ff7eb3, #6dd5ed, #2193b0, #cc2b5e);
    background-size: 500% 500%;
    animation: gradientFlow 18s ease infinite;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

@keyframes gradientFlow {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Glassmorphism card */
.p-5.m-5 {
    background: rgba(255, 255, 255, 0.06);
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.2);
    color: #fff;
}

/* Inputs */
input.form-control, textarea.form-control {
    background-color: rgba(255,255,255,0.1);
    border: none;
    border-bottom: 2px solid #ffffff80;
    color: #fff;
    border-radius: 0;
}

input::placeholder,
textarea::placeholder {
    color: #ccc;
}

label {
    color: #ffffff;
    font-weight: 500;
}

/* Button */
button.btn {
    background: linear-gradient(to right, #00c6ff, #0072ff);
    border: none;
    transition: 0.3s ease;
}

button.btn:hover {
    background: linear-gradient(to right, #ff758c, #ff7eb3);
    transform: scale(1.03);
}

/* Error text */
.text-danger {
    font-size: 0.85rem;
    margin-top: 2px;
    display: block;
}
</style>


  </head>

<body>
    <h2 class="text-center text-white pt-5">Registration Form</h2>
    <!-- Form for Registration -->
    <div class="p-5 m-5  mx-auto" style="max-width: 1000px;">

         <form action="controller/RegistrationController.php" method="POST"  enctype="multipart/form-data" >
            <div class="row g-5">

             <!-- name -->
                <div class="col-md-4">

                    <label for="name" class="form-label text-white">Name</label>
                    <input type="text" name="username" id="name"   value="<?= isset($_SESSION['data']['namedata']) ? $_SESSION['data']['namedata'] : '' ; ?>" class="form-control p-1">
                    <?php
                        if(isset($_SESSION['error']) && $_SESSION['error'] == TRUE){
                            echo "<span class='text-danger'>User Does Not registered.</span>";
                            unset($_SESSION['error']);
                        }
                        if(isset($_SESSION['name']) && $_SESSION['name'] == TRUE){
                            echo "<span class='text-danger'>Name field is empty.</span>";
                            unset($_SESSION['name']);
                        }

                        if(isset($_SESSION['namepattern']) && $_SESSION['namepattern'] == TRUE){
                            echo "<span class='text-danger'>Please input valid name Special character are not allowed.</span>";
                            unset($_SESSION['namepattern']);
                        }
                    ?> 

                </div>

                <!-- email -->
                <div class="col-md-4">
                    <label for="email" class="form-label text-white">Email</label>
                    <input type="email" name="email" id="email" value="<?= isset($_SESSION['data']['emaildata']) ? $_SESSION['data']['emaildata'] : ''; ?>" class="form-control p-1">
                        <?php
                        if(isset($_SESSION['email']) && $_SESSION['email'] == TRUE){
                            echo "<span class='text-danger'>Email field is empty.</span>";
                            unset($_SESSION['email']);
                        }
                        if(isset($_SESSION['emailpattern']) && $_SESSION['emailpattern'] == TRUE){
                            echo "<span class='text-danger'>Please input valid email.</span>";
                            unset($_SESSION['emailpattern']);
                        }
                        if (isset($_SESSION['emailexists']) && $_SESSION['emailexists'] == TRUE) {
                            echo "<span class='text-danger'>This email is already registered.</span>";
                            unset($_SESSION['emailexists']);
                        }
                    ?>
                    

                </div>

                <!-- password -->
                <div class="col-md-4">
                    <label for="password" class="form-label text-white">Password</label>
                    <input type="password" name="password" id="password"  class="form-control p-1">

                    <?php
                        if(isset($_SESSION['password']) && $_SESSION['password'] == TRUE){
                            echo "<span class='text-danger'>Password field is empty.</span>";
                            unset($_SESSION['password']);
                        }
                        if(isset($_SESSION['passpattern']) && $_SESSION['passpattern'] == TRUE){
                            echo "<span class='text-danger'>Please input valid password there is required of
                                <ul>
                                    <li>One UpperCase letter</li>
                                    <li>One LowerCase letter</li>
                                    <li>One digit</li>
                                    <li>One special character</li>
                                    <li>Atleast 8 digits</li>
                                </ul>
                            </span>";
                            unset($_SESSION['passpattern']);
                        }

                        if(isset($_SESSION['passerror']) && $_SESSION['passerror'] == TRUE){
                            echo "<span class='text-danger'>Password and Confirm password does not matched..please input same password.</span>";
                            unset($_SESSION['passerror']);
                        }
                    ?>
                    

                </div>

                <!-- confirm password -->
                <div class="col-md-4">
                    <label for="cpassword" class="form-label text-white">Confirm Password</label>
                    <input type="password" name="cpassword" id="cpassword"  class="form-control p-1">

                </div>

                <!-- image -->
                <div class="col-md-4">
                    <label for="image" class="form-label text-white">Image</label>
                    <input type="file" name="image" id="image" class="form-control p-1">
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

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary px-5 py-3" name="data_inserted">Register</button>
                </div>
            </div>
         </form>
     </div>


      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>

</html>