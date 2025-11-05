<?php
session_start();
include 'connection.php';
$obj = new connection();

if (isset($_GET['cart_id']) && is_numeric($_GET['cart_id'])) {
    $cart_id = intval($_GET['cart_id']);

    $deleted = $obj->delete('cart', "id = $cart_id");

    if ($deleted) {
        $_SESSION['message'] = "Item deleted successfully.";
    } else {
        $_SESSION['message'] = "Failed to delete item.";
    }

    header('Location: ../cart.php');
    exit;
} else {
    $_SESSION['message'] = "Invalid request.";
    header('Location: ../cart.php');
    exit;
}
