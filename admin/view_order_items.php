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

            if (isset($_GET['order_id'])) {
                $order_id = (int)$_GET['order_id'];
                    $orderItems = $obj->customQuery("
                        SELECT 
                            oi.*, 
                            p.title AS product_name, 
                            p.image,
                            p.total_discount AS unit_price
                        FROM order_items oi
                        LEFT JOIN products p ON oi.product_id = p.id
                        WHERE oi.order_id = $order_id
                    ");

                                
            } else {
                echo "Order ID not found.";
                exit;
            }
?>

<div class="wrapper">
        <main class="page-content">
            <h3>Order Items for Order ID: <?= htmlspecialchars($order_id) ?></h3>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Image</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($orderItems)) {
                        $i = 1;
                        foreach ($orderItems as $item) {
                              $unitprice = trim($item['unit_price']);
                            echo "<tr>
                                <td>{$i}</td>
                                <td>{$item['product_name']}</td>
                                <td><img src='../uploads/{$item['image']}' width='60'></td>
                                <td>{$item['quantity']}</td>
                                 <td>  $unitprice  </td>
                            </tr>";
                            $i++;
                        }
                    } else {
                        echo "<tr><td colspan='5'>No items found for this order.</td></tr>";
                    } ?>
                </tbody>
            </table>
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
