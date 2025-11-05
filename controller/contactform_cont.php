<?php
    session_start();
    include 'connection.php';
    $obj = new connection();

    date_default_timezone_set('Asia/Karachi');

    // user problem messgae portion

if(isset($_POST['contact_insert'])){

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $number = $_POST['number'];
        $problem = $_POST['problem'];
       
    }

     // name validation

        if(!empty($name)){
            $pattern = '/^[ a-zA-Z0-9]+$/';

            if(!preg_match($pattern , $name)){
                $_SESSION['namepattern'] = TRUE;
                header('location:../contact-us.php');
                exit;
            }
        }else{
            $_SESSION['name'] = TRUE ;
            header('location:../contact-us.php');
            exit;
        }

        // email validation

        if(!empty($email)){
            $pattern = '/^[a-zA-Z0-9_.-]+[@][a-z]{3,}\.[a-z]{2,3}$/';
            if(!preg_match($pattern , $email)){
                $_SESSION['emailpattern'] = TRUE ; 
                header('location:../contact-us.php');
                exit;
            }
          
        }else{
            $_SESSION['email'] = TRUE;
            header('location:../contact-us.php');
            exit;
        }

         //   number validation
        if (!empty($number)) {
       $pattern = '/^03[0-9]{9}$/';
        if (!preg_match($pattern, $number)) {
            $_SESSION['numberpattern'] = TRUE;
            header('location:../contact-us.php');
            exit;
        }
        } else {
            $_SESSION['number'] =TRUE;
            header('location:../contact-us.php');
            exit;
        }

        //   problem validation
        if (!empty($problem)) {
        $pattern = "/^[a-zA-Z0-9\s,.!?@’\"#%&()\-\[\]\r\n]+$/u";


        if (!preg_match($pattern, $problem)) {
            $_SESSION['problempattern'] = TRUE;
            header('location:../contact-us.php');
            exit;
        }
        } else {
            $_SESSION['problem'] =TRUE;
            header('location:../contact-us.php');
            exit;
        }

          $obj = new connection();
   $registration = $obj->insert('contact_us', [
                'name'    => $name,
                'email'   => $email,
                'number' => $number,
                'problem' => $problem,
                'created_at' => date('Y-m-d H:i:s')
            ]);



             if($registration){
                $_SESSION['message']= "Your Problem Submitted Successfully To Eat & Bite's Shop Admin";
                 header("location:../contact-us.php");
                 exit;
             }else{
                 $_SESSION['message']= "OOPS! Fail In Submitted Data Successfully!" ;
                 header("location:../contact-us.php");
                 exit;
             }   
}



// Product Comment portion

$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
if ($product_id === 0) {
    $_SESSION['message'] = "Something went wrong. Please try submitting the comment again.";
    header('location:../shop-detail.php');
    exit;
}



if(isset($_POST['reply_insert'])){

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $comment = $_POST['comment'];
        $product_id = $_POST['product_id'];
       
    }

   


     // name validation

        if(!empty($name)){
            $pattern = '/^[ a-zA-Z0-9]+$/';

            if(!preg_match($pattern , $name)){
                $_SESSION['namepattern'] = TRUE;
                header("location:../shop-detail.php?id=$product_id");
                exit;
            }
        }else{
            $_SESSION['name'] = TRUE ;
            header("location:../shop-detail.php?id=$product_id");
            exit;
        }

        // email validation

        if(!empty($email)){
            $pattern = '/^[a-zA-Z0-9_.-]+[@][a-z]{3,}\.[a-z]{2,3}$/';
            if(!preg_match($pattern , $email)){
                $_SESSION['emailpattern'] = TRUE ; 
                header("location:../shop-detail.php?id=$product_id");
                exit;
            }
           
        }else{
            $_SESSION['email'] = TRUE;
            header("location:../shop-detail.php?id=$product_id");
            exit;
        }

       

        //   comment validation
        if (!empty($comment)) {
         $pattern = "/^[a-zA-Z0-9\s,.!?@’\"#%&()\-\[\]\r\n]+$/u";

        if (!preg_match($pattern, $comment)) {
            $_SESSION['commentpattern'] = TRUE;
            header("location:../shop-detail.php?id=$product_id");
            exit;
        }
        } else {
            $_SESSION['comment'] =TRUE;
            header("location:../shop-detail.php?id=$product_id");
            exit;
        }

          $obj = new connection();
   $registration = $obj->insert('product_comment', [
                'name'    => $name,
                'email'   => $email,
                'comment' => $comment,
                'status' => 0,
                 'product_id'    => $product_id,
                'created_at' => date('Y-m-d H:i:s')
            ]);



            if ($registration) {
                $_SESSION['message'] = "Review Submitted Successfully!";
                header("location:../shop-detail.php?id=$product_id");
                exit;
            } else {
                $_SESSION['message'] = "Error in Review submit!";
                header("location:../shop-detail.php?id=$product_id");
                exit;
            }

}
?>