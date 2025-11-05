<?php
// session_start();
// include('connection.php');

// $obj = new connection();

// if (!isset($_SESSION['user_id'])) {
//     echo "You must be logged in to add to wishlist.";
//     exit;
// }

// $user_id = $_SESSION['user_id'];
// $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

// if (!$product_id) {
//     echo "Invalid product ID.";
//     exit;
// }

// $exists = $obj->fetch("wishlist", "*", "user_id = $user_id AND product_id = $product_id");

// if ($exists) {
//     echo "Already in wishlist!";
//     exit;
// }

// $inserted = $obj->insert("wishlist", [
//     'user_id' => $user_id,
//     'product_id' => $product_id
// ]);

// echo $inserted ? "Added to wishlist!" : "Error adding to wishlist.";
?>



 <?php
// header("Content-Type: text/plain"); // for clean AJAX output
// session_start();
// include('connection.php');
// $obj = new connection();

// if (!isset($_SESSION['user_id'])) {
//     echo "login_required"; 
//     // header('location:../index.php');
//     exit;
// }


// $user_id = $_SESSION['user_id'];
// $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

// if (!$product_id) {
//     echo "Invalid product ID.";
//     exit;
// }

// // Check if already in wishlist
// $exists = $obj->fetch("wishlist", "*", "user_id = $user_id AND product_id = $product_id");
// if ($exists) {
//     echo "Already in wishlist!";
//     exit;
// }

// // Insert
// $inserted = $obj->insert("wishlist", [
//     'user_id' => $user_id,
//     'product_id' => $product_id
// ]);

// if ($inserted) {
//     echo "Added to wishlist!";
// } else {
//     echo "Error adding to wishlist."; -->
// }
?>

<?php
session_start();
include('connection.php');
$obj = new connection();

if (!isset($_SESSION['user_id'])) {
    echo "You must be logged in to add to wishlist.";
    header("Location: ../loginform.php?msg=login_first");
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

if (!$product_id) {
     $_SESSION['message'] = "Invalid product ID.";
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
   
}

// ✅ STEP 3: Verify if user exists in DB
$checkUser = $obj->fetch("user_registration", "*", "id = $user_id");
if (!$checkUser) {
    $_SESSION['msg'] = TRUE;
    header("Location: ../loginform.php?msg=login_first");
    exit;
}

// Check if already in wishlist
$exists = $obj->fetch("wishlist", "*", "user_id = $user_id AND product_id = $product_id");
if ($exists) {
    $_SESSION['message'] = "Product is already in wishlist.";
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    exit;
}


// Insert
$inserted = $obj->insert("wishlist", [
    'user_id' => $user_id,
    'product_id' => $product_id
]);

if ($inserted) {
     $_SESSION['message'] = "Added to Wishlist Successfully.";
    header('Location: ' . $_SERVER['HTTP_REFERER']);
    
} else {
    
     $_SESSION['message'] = "Error adding to wishlist..";
    header('Location: ' . $_SERVER['HTTP_REFERER']);
}


