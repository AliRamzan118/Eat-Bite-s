<?php
  session_start();
include('controller/connection.php');

// Allow guest cart
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 'guest_' . uniqid();
}


$user_id = $_SESSION['user_id'];
$obj = new connection();




// Now handle logged-in users only for checkout access
// if(isset($_SESSION['login_button']) && isset($_SESSION['user']) && $_SESSION['user'] === true){
//     $fetch_admin = $obj->fetch('user_registration','*','id = "'.$user_id.'"');
    include('header.php');

    
?>
    <!-- Start All Title Box -->
    <div class="all-title-box">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>Cart</h2>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Shop</a></li>
                        <li class="breadcrumb-item active">Cart</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- End All Title Box -->

    <!-- Start Cart  -->
<div class="cart-box-main">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
              <?php if (isset($_SESSION['message'])): ?>
                    <div class="custom-alert alert alert-info shadow-lg" id="sessionMessage">
                        <?= $_SESSION['message'] ?>
                        <?php unset($_SESSION['message']); ?>
                    </div>
                <?php endif; ?>

                <div class="table-main table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Images</th>
                                <th>Product Name</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Stock</th>
                                <th>Total</th>
                                <th>Remove</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                           $cartItems = $obj->customQuery("
                                SELECT cart.id AS cart_id, cart.quantity, cart.product_id, products.title, products.total_discount, products.image, products.status
                                FROM cart
                                JOIN products ON cart.product_id = products.id
                                WHERE cart.user_id = '$user_id'
                            ");

                            $grandTotal = 0;

                            if (!empty($cartItems)) {
                                echo '<pre>';


                               foreach ($cartItems as $item) {



                              $price = isset($item['total_discount']) ? (float) str_replace(['Rs.', 'Rs', ','], '', $item['total_discount']) : 0;

                                $quantity = (int) $item['quantity'];
                                $itemTotal = $price * $quantity;
                                $grandTotal += $itemTotal;
                                 $_SESSION['grand_total'] = $grandTotal;

                            ?>
                            <tr>
                                <td class="thumbnail-img">
                                    <img class="img-fluid" src="uploads/<?= $item['image'] ?>" alt="" width="80">
                                </td>
                                <td class="name-pr"><?= $item['title'] ?></td>
                                <td class="price-pr">Rs <?= number_format($price, 2) ?></td>
                                <td class="quantity-box">
                                   <form action="controller/update_cart.php" method="POST" class="d-flex align-items-center">
                                        <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">

                                        <button type="submit" name="action" value="decrease" class="btn btn-sm btn-outline-secondary">-</button>

                                        <input type="text" name="quantity" value="<?= $item['quantity'] ?>" readonly class="form-control mx-2" style="width: 50px; text-align:center;">

                                        <button type="submit" name="action" value="increase" class="btn btn-sm btn-outline-secondary">+</button>
                                    </form>



                                </td>

                                <td class="total-pr"><?php if ($item['status'] == 1): ?>
                                        <span style="background-color: green; color: white; padding: 5px 10px; border-radius: 4px;">In Stock</span>
                                    <?php else: ?>
                                        <span style="background-color: red; color: white; padding: 5px 10px; border-radius: 4px;">Out of Stock</span>
                                    <?php endif; ?>
                                </td>
                                 


                                <td class="total-pr">Rs <?= number_format($itemTotal, 2) ?></td>
                                <td class="remove-pr">
                                    <a href="controller/delete_cart_item.php?cart_id=<?= $item['cart_id'] ?>" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-times text-danger"></i>
                                    </a>

                                </td>
                            </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='6'>No product in the cart</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Total Section -->
        <div class="row my-4">
            <div class="col-lg-12 text-right">
                <h4><strong>Grand Total: Rs <?= number_format($grandTotal, 2) ?></strong></h4>
            </div>
            <div class="col-lg-12 d-flex justify-content-end mt-2">
                <a href="checkout.php" class="btn btn-success">Checkout</a>
            </div>
        </div>
    </div>
</div>

<!-- End Cart -->


   <script>
    
    setTimeout(function () {
        var alertBox = document.getElementById('sessionMessage');
        if (alertBox) {
            alertBox.style.transition = 'opacity 0.5s ease';
            alertBox.style.opacity = '0';
            setTimeout(function () {
                alertBox.remove();
            }, 500); 
        }
    }, 3000); 
</script>


   
   <?php
    include('footer.php');
    // } else {
    // $_SESSION['access_denied'] = TRUE;
    // header('Location:loginform.php');
    // exit;

// }
   ?>