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

    $productfetch = $obj->fetch('order_items' ,'*');
?>

<div class="wrapper">
    <main class="page-content">
     <h6 class="mb-0 text-uppercase">All Orders</h6>
        <hr />

        <div class="card">
            <div class="card-body">
                <div class="border p-3 rounded">

                <?php if (isset($_SESSION['message'])): ?>
                        <div class="alert alert-info">
                        <?= $_SESSION['message'] ?>
                        <?php unset($_SESSION['message']); ?>
                    </div>
                <?php endif; ?>
           

        <div class="table-responsive">
        <table id="myTable" class="table table-bordered table-striped container">
            <thead class="table-dark">
                <tr>
                    <th>Sr. No</th>
                    <th>Order ID</th>
                    <th>Customer Name</th>
                    <th>Phone Number</th>
                    <th>Total Price</th>
                    <th>Address</th>
                    <th>City</th>
                    <th>Tracking Code</th>
                    <th>Status</th>
                    <th class="text-center">Action Buttons</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $orderList = $obj->customQuery("
                    SELECT 
                        o.id as order_id,
                        o.fname, o.lname, o.mobile, o.grand_total, o.address, o.city,  o.tracking_code, o.status
                    FROM orders o
                    ORDER BY o.id DESC
                ");

            
            if (!empty($orderList)) {
                $i = 1;
                foreach ($orderList as $order) {
                switch ($order['status']) {
                case 0: 
                    $status = '<span class="badge bg-warning text-dark">Pending</span>'; 
                    break;
                case 1: 
                    $status = '<span class="badge bg-primary">Confirmed</span>'; 
                    break;
                case 2: 
                    $status = '<span class="badge bg-info text-dark">Processing</span>'; 
                    break;
                case 3: 
                    $status = '<span class="badge bg-secondary">Shipped</span>'; 
                    break;
                case 4: 
                    $status = '<span class="badge bg-success">Delivered</span>'; 
                    break;
                case 5: 
                    $status = '<span class="badge bg-danger">Cancelled</span>'; 
                    break;
                case 6: 
                    $status = '<span class="badge bg-dark">Returned</span>'; 
                    break;
                case 7: 
                    $status = '<span class="badge bg-light text-dark border">Refunded</span>'; 
                    break;
                default: 
                    $status = '<span class="badge bg-secondary">Unknown</span>'; 
            }


                $grandTotal = trim($order['grand_total']);

            echo '<tr>
                <td>' . $i++ . '</td>
                <td>' . htmlspecialchars($order['order_id']) . '</td>
                <td>' . htmlspecialchars($order['fname'] . ' ' . $order['lname']) . '</td>
                <td>' . htmlspecialchars($order['mobile']) . '</td>
                <td>' .  $grandTotal . '</td>
                <td>' . htmlspecialchars($order['address']) . '</td>
                <td>' . htmlspecialchars($order['city']) . '</td>
                <td>' . htmlspecialchars($order['tracking_code']) . '</td>
                <td>' . $status . '</td>
                <td class="text-center">
                    <a href="view_order_items.php?order_id=' . $order['order_id'] . '" class="btn btn-info btn-sm" target="_blank">View Items</a>
                    <a href="update_order.php?order_id=' . $order['order_id'] . '" class="btn btn-primary btn-sm">Update</a>
                    <a href="delete_order.php?order_id=' . $order['order_id'] . '" class="btn btn-danger btn-sm">Delete</a>
                </td>
            </tr>';
        }
} else {
    echo "<tr><td colspan='11' class='text-center'>No orders found.</td></tr>";
}
?>
        </tbody>
    </table>
</div>

       </div> 
      </div> 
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
