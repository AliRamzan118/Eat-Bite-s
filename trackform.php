<?php
session_start();
include('controller/connection.php');
$obj = new connection();

if (isset($_SESSION['login_button']) && isset($_SESSION['user']) && $_SESSION['user'] === true):
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Track Order</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', sans-serif;
            background: url('images/g-burger1.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        .tracking-container {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .tracking-form {
            background-color: rgba(0, 0, 0, 0.6);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.1);
            text-align: center;
            color: white;
            width: 90%;
            max-width: 500px;
        }

        .tracking-form h2 {
            margin-bottom: 25px;
            font-size: 28px;
            color: #ffffff;
            letter-spacing: 1px;
        }

        .tracking-form input[type="text"] {
            width: 80%;
            padding: 12px 15px;
            margin-bottom: 20px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
        }

        .tracking-form button {
            padding: 12px 25px;
            background-color: #ff5f13;
            border: none;
            color: white;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease-in-out;
        }

        .tracking-form button:hover {
            background-color: #e14900;
        }

        @media (max-width: 500px) {
            .tracking-form input[type="text"] {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="tracking-container">
    <form action="controller/trackform_cont.php" method="Post" class="tracking-form">
        <h2>Track Your Order</h2>
        <input type="text" name="tracking_code" placeholder="Enter Tracking Code" >
         <br>
        <?php
            if(isset($_SESSION['code']) && $_SESSION['code'] == TRUE){
                echo "<span style='color:red;'>Please input Tracking Code.</span>";
                unset($_SESSION['code']);
            }

            if(isset($_SESSION['codepattern']) && $_SESSION['codepattern'] == TRUE){
                echo "<span style='color:red;'>Please input Valid Code.</span>";
                unset($_SESSION['codepattern']);
            }
            if(isset($_SESSION['wrongcode']) && $_SESSION['wrongcode'] == TRUE){
                echo "<span style='color:red;'>No order found for this tracking code..</span>";
                unset($_SESSION['wrongcode']);
            }
            if(isset($_SESSION['misscode']) && $_SESSION['misscode'] == TRUE){
                echo "<span style='color:red;'>Tracking code is missing...</span>";
                unset($_SESSION['misscode']);
            }
        ?> 
        <br  >
        <button type="submit" name="track_order"  style="margin-top:10px;">Track</button>
    </form>
</div>

</body>
</html>

<?php
else:
    $_SESSION['access_denied'] = TRUE;
    header('Location: loginform.php');
    exit;
endif;
?>

<?php


