<?php
session_start();
include('connection.php');
$obj = new connection();

// Check if ID is passed
if (isset($_GET['wishlist_id'])) {
    $wishlist_id = intval($_GET['wishlist_id']);

    // Delete from wishlist
    $deleted = $obj->delete('wishlist', "id = $wishlist_id");

    if ($deleted) {
        $_SESSION['message'] = "Item removed from wishlist.";
        header("Location: ../wishlist.php");

    } else {
        $_SESSION['message'] = "Failed to remove item.";
        header("Location: ../wishlist.php");
    }
} else {
    $_SESSION['message'] = "Invalid request.";
    header("Location: ../wishlist.php");
}

// Redirect back
header("Location: ../wishlist.php");
exit;
