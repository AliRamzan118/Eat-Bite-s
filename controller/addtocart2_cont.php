<?php
session_start();
include('connection.php');
$obj = new connection();

if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 'guest_' . uniqid();
}
$user_id = $_SESSION['user_id'];


$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;


if ($product_id <= 0) {
    $_SESSION['message'] = "Invalid product selected.";
    header("Location: ../wishlist.php");
    exit;
}


$check = $obj->fetch('cart', '*', "product_id = $product_id AND user_id = '$user_id'");
if ($check && count($check) > 0) {
    $_SESSION['message'] = "This product is already in your cart.";
} else {
    $insert = $obj->insert('cart', [
        'user_id' => $user_id,
        'product_id' => $product_id,
        'quantity' => 1
    ]);

    $_SESSION['message'] = $insert ? "Product successfully added to your cart." : "Something went wrong. Please try again.";
}

header("Location: ../wishlist.php");
exit;
?>
