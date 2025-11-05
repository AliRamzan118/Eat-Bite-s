<?php

session_start();
 include '../controller/connection.php';

    $obj = new connection();
     $admin_id =  $_SESSION['admin_id'];
    $fetch_admin = $obj->fetch('user_registration','*','id = "'.$admin_id.'"');

    // print_r($fetch_admin);
    // die;

if(isset($_SESSION['login_button']) && isset($_SESSION['admin']) && $_SESSION['admin'] === true){
    include('include/header.php');
    include('include/sidebar.php');
    include('include/topbar.php');   


if (!isset($_GET['order_id'])) {
    echo "Order ID not found.";
    exit;
}

$order_id = (int)$_GET['order_id'];

// Fetch order
$order = $obj->customQuery("SELECT * FROM orders WHERE id = $order_id");

if (!$order || empty($order)) {
    echo "Order not found.";
    exit;
}

$order = $order[0]; // because customQuery returns array
$current_status = $order['status'];

// If form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_status = (int)$_POST['status'];

    $updated = $obj->customQuery("UPDATE orders SET status = $new_status WHERE id = $order_id");

    if ($updated) {
      $_SESSION['message']= "Status Updated Successfully";
        // Redirect or refresh
        echo "<meta http-equiv='refresh' content='2;url=view_order.php'>";
    } else {
        echo "<div class='alert alert-danger'>Failed to update order status.</div>";
    }
}
?>
<div class="wrapper">
    <main class="page-content">
<!-- Order Status Update Form -->
<div class="container mt-4">
    <h4>Update Order Status (Order ID: <?= htmlspecialchars($order_id) ?>)</h4>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Current Status:</label>
            <select name="status" class="form-select" required>
                <option value="0" <?= ($current_status == 0) ? 'selected' : '' ?>>Pending</option>
                <option value="1" <?= ($current_status == 1) ? 'selected' : '' ?>>Confirmed</option>
                <option value="2" <?= ($current_status == 2) ? 'selected' : '' ?>>Processing</option>
                <option value="3" <?= ($current_status == 3) ? 'selected' : '' ?>>Shipped</option>
                <option value="4" <?= ($current_status == 4) ? 'selected' : '' ?>>Delivered</option>
                <option value="5" <?= ($current_status == 5) ? 'selected' : '' ?>>Cancelled</option>
                <option value="6" <?= ($current_status == 6) ? 'selected' : '' ?>>Returned</option>
                <option value="7" <?= ($current_status == 7) ? 'selected' : '' ?>>Refunded</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update Status</button>
        <a href="view_order.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</main>
</div>
   
<?php
  include('include/footer.php');
} else {
    $_SESSION['access_denied'] = TRUE;
    header('Location: ../loginform.php');
    exit;
  
}
?>
