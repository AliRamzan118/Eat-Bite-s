<?php
session_start();
include('../controller/connection.php'); // adjust path if needed
$obj = new connection();

if (isset($_GET['order_id'])) {
    $order_id = $_GET['order_id'];

    // Sanitize input
    $order_id = intval($order_id);

    // Delete query
   $delete = $obj->delete("orders", "id = $order_id");


    if ($delete) {
        $_SESSION['message'] = "Order deleted successfully.";
    } else {
        $_SESSION['message'] = "Failed to delete the order.";
    }

    // Redirect back to orders page
    header("Location: view_order.php");
    exit;
} else {
    $_SESSION['error'] = "Invalid order ID.";
    header("Location: view_order.php");
    exit;
}
?>
