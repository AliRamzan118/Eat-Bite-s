
<?php
session_start();
include 'connection.php';
$obj = new connection();

// Step 1: Generate a unique guest user_id if not logged in
if (!isset($_SESSION['user_id'])) {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    $time = microtime(true);

    // Generate unique guest ID
    $guest_id = 'guest_' . md5($ip . $agent . $time);
    $_SESSION['user_id'] = $guest_id;
}

// Step 2: Migrate guest cart to real user if login just happened
if (isset($_SESSION['logged_in_user_id'])) {
    $real_user_id = $_SESSION['logged_in_user_id'];
    $guest_user_id = $_SESSION['user_id'];

    if (strpos($guest_user_id, 'guest_') === 0) {
        // Update all guest cart rows to the real user ID
        $obj->customQuery("UPDATE cart SET user_id = '$real_user_id' WHERE user_id = '$guest_user_id'");
        $_SESSION['user_id'] = $real_user_id; // overwrite session user_id with real one
    }
}

// Use the final user ID (guest or real)
$user_id = $_SESSION['user_id'];

// Step 3: Optional — Clean up old guest carts (except current user)
$obj->customQuery("DELETE FROM cart WHERE user_id LIKE 'guest_%' AND user_id != '$user_id'");

// Step 4: Handle the cart insert logic
if (isset($_POST['product_id'])) {
    $product_id = intval($_POST['product_id']);

    // Check if product already exists in cart for this user
    $check = $obj->fetch('cart', '*', "product_id = $product_id AND user_id = '$user_id'");

    if (!$check) {
        $insert = $obj->insert('cart', [
            'product_id' => $product_id,
            'quantity' => 1,
            'user_id' => $user_id
        ]);
        $_SESSION['message'] = $insert ? "Product added to cart successfully!" : "Failed to add product.";
    } else {
        $_SESSION['message'] = "Product already in cart!";
    }
} else {
    $_SESSION['message'] = "Invalid request.";
}

// Step 5: Redirect back
header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;
?>


<!-- ya agr user login hoo gaa tab hii add to cart kr sky gaa -->
<?php
// session_start();
// include('connection.php');

// $obj = new connection();

// $user_id = $_SESSION['user_id'] ?? null;
// $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;

// if (!$user_id) {
//     echo "Please login to add products to cart.";
//     exit;
// }

// if (!$product_id) {
//     echo "Invalid product.";
//     exit;
// }

// // Check if product already exists
// $check = $obj->fetch('cart', '*', "product_id = $product_id AND user_id = '$user_id'");
// if ($check && count($check) > 0) {
//     echo "Product is already in your cart.";
// } else {
//     // Insert with default quantity
//     $insert = $obj->insert('cart', [
//         'user_id' => $user_id,
//         'product_id' => $product_id,
//         'quantity' => 1
//     ]);

//     if ($insert) {
//         echo "Product added to cart successfully.";
//     } else {
//         echo "Failed to add product to cart.";
//     }
// }



