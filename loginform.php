<?php
  include('controller/connection.php');
  session_start();
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ZingerZest Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

   <style>

body {
    background: linear-gradient(270deg, #ff7eb3, #ff758c, #ff7eb3, #6dd5ed, #2193b0, #cc2b5e, #753a88);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

@keyframes gradientBG {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}


.container {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

.bg-light {
    background: rgba(135, 40, 40, 0.05) !important;
    box-shadow: 0 40px 32px 0 rgba(31, 38, 135, 0.3);
    backdrop-filter: blur(30px);
    -webkit-backdrop-filter: blur(30px);
    border-radius: 40px;
    color: white !important;
}


input.form-control {
    background-color: rgba(255,255,255,0.1);
    border: none;
    border-bottom: 2px solid #ffffff70;
    color: #fff;
    border-radius: 10px;
}


.btn-hover {
    background: linear-gradient(to right, #ff758c, #ff7eb3);
    border: none;
    color: white;
    transition: all 0.4s ease;
}

.btn-hover:hover {
    background: linear-gradient(to left, #6dd5ed, #2193b0);
    transform: scale(1.05);
}

.alert {
    border-radius: 8px;
}
</style>


</head>
<body >
<div class="container mt-5 pt-5">
    <div class="bg-light p-5 mx-auto d-block rounded" style="width: 100%; max-width: 450px;">

           
            <form action="controller/logincontroller.php" method="POST">
                <h1 class="text-center ">LogIn</h1>

                <?php
if (isset($_GET['msg']) && $_GET['msg'] === 'login_first') {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Note:</strong> Please login first to add items to your wishlist.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}
?>


                 <!-- password error logincontroller -->

                <?php
                    if(isset($_SESSION['errorpass'])){
                    ?>
                    <div class="alert alert-danger">
                        <?php
                            echo $_SESSION['errorpass'];
                            unset($_SESSION['errorpass']);
                        ?>
                    </div>
                    <?php
                    }
                ?>
                 <!-- email error logincontroller -->

                <?php
                    if(isset($_SESSION['erroremail'])){
                    ?>
                    <div class="alert alert-danger">
                        <?php
                            echo $_SESSION['erroremail'];
                            unset($_SESSION['erroremail']);
                        ?>
                    </div>
                    <?php
                    }
                ?>

                    <?php
                    
                    if (isset($_GET['msg']) && $_GET['msg'] === 'login_first') {
                        $_SESSION['message'] = "Please login to add to wishlist.";
                    }
                    ?>


                    <!-- login success logincontroller -->
                <?php
                    if(isset($_SESSION['success'])){
                    ?>
                    <div class="alert alert-success">
                        <?php
                            echo $_SESSION['success'];
                            unset($_SESSION['success']);
                        ?>
                    </div>
                    <?php
                    }
                ?>
                    <!-- Registered successful -->
                <?php
                    if (isset($_SESSION['registered']) && $_SESSION['registered'] == TRUE) {
                  echo '<div class="my-3 p-3 text-center w-100 bg-success rounded">
                          <span class="badge  fs-6"> Registered Successfully!</span>
                      </div>';
                  unset($_SESSION['registered']);
              }
                ?>

                <!-- check that user is blocked error  logincontrolller -->
                <?php
                    if(isset($_SESSION['errorstatus'])){
                    ?>
                    <div class="alert alert-danger">
                        <?php
                            echo $_SESSION['errorstatus'];
                            unset($_SESSION['errorstatus']);
                        ?>
                    </div>
                    <?php
                    }
                ?>   

                <!--  index access denied error -->
                 <?php
                    if (isset($_SESSION['access_denied']) && $_SESSION['access_denied'] == TRUE) {
                  echo '<div class="my-3 p-3 text-center w-100 bg-success rounded">
                          <span class="badge  fs-6">Login Required .!</span>
                      </div>';
                  unset($_SESSION['access_denied']);
                    }
                ?>
                            

                <div class="mb-4">
               
                    <label for="email" class="form-label fw-bold ">Email</label>
                    <input type="email" class="form-control text-dark"  id="email" name="email" >
                    <?php
                        if(isset($_SESSION['email']) && $_SESSION['email'] == TRUE){
                            echo "<span class='text-danger'>Email field is empty.</span>";
                            unset($_SESSION['email']);
                        }
                        if(isset($_SESSION['emailpattern']) && $_SESSION['emailpattern'] == TRUE){
                            echo "<span class='text-danger'>Please input valid email.</span>";
                            unset($_SESSION['emailpattern']);
                        }
                    ?>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label fw-bold ">Password</label>
                    <input type="password" class="form-control" id="password" name="password" >
                    <?php 
                     if(isset($_SESSION['password']) && $_SESSION['password'] == TRUE){
                        echo "<span class='text-danger'>Password field is empty.</span>";
                        unset($_SESSION['password']);
                    }
                    ?>
                </div>
                <button type="submit" name="login_button" style="background-color: orange;" class="btn px-5 py-3 mx-auto d-block fw-bolder btn-hover">Log In</button>
               <div class="text-center mb-3 mt-3">
                <a href="index.php " style="text-decoration:none; font-weight:bold; color:black; " >Back </a>
               </div>
               <div class="text-center">
                <a href="registration.php " style="text-decoration:none; font-weight:bold; color:black; " >Register</a>
               </div>
            </form>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
