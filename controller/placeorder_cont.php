<?php
 session_start();
 include 'connection.php';
    $obj = new connection();
    date_default_timezone_set('Asia/Karachi');

if(isset($_POST['place_order'])){

    if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
   
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $city = $_POST['city'];

    $sub_total = $_POST['sub_total'];
    $discount = $_POST['discount'];
    $shipping = $_POST['shipping'];
    $grand_total = $_POST['grand_total'];
  

    

    // fname pattern
     if(!empty($fname)){
            $pattern = '/^[ a-zA-Z0-9]+$/';

            if(!preg_match($pattern , $fname)){
                $_SESSION['namepattern'] = TRUE;
                header('location:../checkout.php');
                exit;
            }
        }else{
            $_SESSION['name'] = TRUE ;
            header('location:../checkout.php');
            exit;
        }
    // lname pattern
     if(!empty($lname)){
            $pattern = '/^[ a-zA-Z0-9]+$/';

            if(!preg_match($pattern , $lname)){
                $_SESSION['namepattern'] = TRUE;
                header('location:../checkout.php');
                exit;
            }
        }else{
            $_SESSION['name'] = TRUE ;
            header('location:../checkout.php');
            exit;
        }

        //Mobile validation

        if(!empty($mobile)){
           $pattern = '/^03[0-9]{9}$/';
            if(!preg_match($pattern , $mobile)){
                $_SESSION['mobilepattern'] = TRUE ; 
                header('location:../checkout.php');
                exit;
            }
          
        }else{
            $_SESSION['mobile'] = TRUE;
            header('location:../checkout.php');
            exit;
        }

          // address validation
        if (!empty($address)) {
        $pattern = "/^[a-zA-Z0-9\s,\/\.\-]+$/u";


        if (!preg_match($pattern, $address)) {
            $_SESSION['addressmpattern'] = TRUE;
            header('location:../checkout.php');
            exit;
        }
        } else {
            $_SESSION['address'] =TRUE;
            header('location:../checkout.php');
            exit;
        }


        //city pattern
     if(!empty($city)){
            $pattern = '/^[ a-zA-Z0-9]+$/';

            if(!preg_match($pattern , $city)){
                $_SESSION['citypattern'] = TRUE;
                header('location:../checkout.php');
                exit;
            }
        }else{
            $_SESSION['city'] = TRUE ;
            header('location:../checkout.php');
            exit;
        }
       

        $tracking_code = strtoupper(uniqid('ZZ-'));


   $placeorder = $obj->insert('orders', [
                'fname'    => $fname,
                'lname'   => $lname,
                'mobile' => $mobile,
                'sub_total' => $sub_total,
                'discount' => $discount,
                'grand_total' => $grand_total,
                'sub_total' => $sub_total,
                'address' => $address,
                'city' => $city,
                'tracking_code' => $tracking_code,
                'status' => '0',
                'order_at' => date('Y-m-d H:i:s')
            ]);


if ($placeorder) {
    $user_id = $_SESSION['user_id'];

    // Fetch all items from cart for this user
    $cart_items = $obj->fetch('cart', '*', "user_id = '$user_id'");

    if ($cart_items) {
        foreach ($cart_items as $item) {
            $obj->insert('order_items', [
                'order_id'   => $placeorder,
                'product_id' => $item['product_id'],
                'quantity'   => $item['quantity']
            ]);
        }

        // Optional: Clear the cart after order is placed
        $obj->customQuery("DELETE FROM cart WHERE user_id = '$user_id'");
    }

    // Success message or redirect
    $_SESSION['order_success'] = true;
    $_SESSION['order_success'] = true;
    $_SESSION['fname'] = $fname;
    $_SESSION['lname'] = $lname;
    $_SESSION['mobile'] = $mobile;
    $_SESSION['address'] = $address;
    $_SESSION['city'] = $city;
    $_SESSION['grand_total'] = $grand_total;
    $_SESSION['tracking_code'] = $tracking_code;

// header('Location: ../order-success.php');
// exit;

    header('Location: ../order-success.php');
    exit;
} else {
    $_SESSION['order_error'] = true;
    header('Location: ../checkout.php');
    exit;
}



}
}
?>
