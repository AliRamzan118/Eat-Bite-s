
<?php

session_start();
include 'connection.php';
$obj = new connection();

if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 'guest_' . uniqid();
}

$user_id = $_SESSION['user_id'];

if (isset($_POST['cart_id'], $_POST['action'])) {
    $cart_id = intval($_POST['cart_id']);
    $action = $_POST['action'];

    $cartItem = $obj->fetch('cart', '*', "id = $cart_id");

    if ($cartItem) {
        $qty = (int)$cartItem[0]['quantity'];

        if ($action === 'increase') {
            $qty++;
        } elseif ($action === 'decrease' && $qty > 1) {
            $qty--;
        }

       $updated = $obj->update('cart', ['quantity' => $qty], "id = $cart_id");
//        echo "Query Update Quantity to: $qty for Cart ID: $cart_id<br>";
// echo "Update Result: ";
// var_dump($updated);
// exit;



        $_SESSION['message'] = $updated ? "Quantity updated successfully!" : "Failed to update quantity.";
    } else {
        $_SESSION['message'] = "Cart item not found.";
    }
} else {
    $_SESSION['message'] = "Invalid request.";
}

header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;