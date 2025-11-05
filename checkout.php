<?php 
session_start();
include('header.php');
$grandTotal = isset($_SESSION['grand_total']) ? $_SESSION['grand_total'] : 0;
 ?>

<!-- Start All Title Box -->
<div class="all-title-box">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h2>Checkout</h2>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Shop</a></li>
                    <li class="breadcrumb-item active">Checkout</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- End All Title Box -->

<!-- Start Cart -->
<div class="cart-box-main">
    <div class="container">
        <form class="needs-validation" method="POST" action="controller/placeorder_cont.php" novalidate>
            <div class="row">
                <!-- Billing Section -->
                <div class="col-sm-6 col-lg-6 mb-3">
                    <div class="checkout-address">
                        <div class="title-left">
                            <h3>Billing address</h3>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>First name *</label>
                                <input type="text" class="form-control" name="fname" required>
                                <div class="invalid-feedback">Valid first name is required.</div>
                                 <?php
                                        if (isset($_SESSION['name']) && $_SESSION['name'] == TRUE) {
                                            echo "<span class='text-danger'>Name field is required.</span>";
                                            unset($_SESSION['name']);
                                        }

                                        if (isset($_SESSION['namepattern']) && $_SESSION['namepattern'] == TRUE) {
                                            echo "<span class='text-danger'>Only letters, numbers, and spaces are allowed in name.</span>";
                                            unset($_SESSION['namepattern']);
                                        }
                                    ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Last name *</label>
                                <input type="text" class="form-control" name="lname" required>
                                <div class="invalid-feedback">Valid last name is required.</div>
                                 <?php
                                        if (isset($_SESSION['name']) && $_SESSION['name'] == TRUE) {
                                            echo "<span class='text-danger'>Name field is required.</span>";
                                            unset($_SESSION['name']);
                                        }

                                        if (isset($_SESSION['namepattern']) && $_SESSION['namepattern'] == TRUE) {
                                            echo "<span class='text-danger'>Only letters, numbers, and spaces are allowed in name.</span>";
                                            unset($_SESSION['namepattern']);
                                        }
                                    ?>
                            </div>
                        </div>
                       

                         <div class="mb-3">
                            <label>Mobile Number *</label>
                            <input type="text" class="form-control" name="mobile" required>
                              <?php
                                        if (isset($_SESSION['mobilepattern']) && $_SESSION['mobilepattern'] == TRUE) {
                                            echo "<span class='text-danger'>Please input valid Mobile Number.</span>";
                                            unset($_SESSION['mobilepattern']);
                                        }

                                        if (isset($_SESSION['mobile']) && $_SESSION['mobile'] == TRUE) {
                                            echo "<span class='text-danger'>Mobile Number field is required</span>";
                                            unset($_SESSION['mobile']);
                                        }
                                    ?>
                        </div>

                        <div class="mb-3">
                            <label>Address *</label>
                            <input type="text" class="form-control" name="address" required>
                              <?php
                                        if (isset($_SESSION['addresspattern']) && $_SESSION['addresspattern'] == TRUE) {
                                            echo "<span class='text-danger'>Please input valid Address.</span>";
                                            unset($_SESSION['addresspattern']);
                                        }

                                        if (isset($_SESSION['address']) && $_SESSION['address'] == TRUE) {
                                            echo "<span class='text-danger'>Address field is required</span>";
                                            unset($_SESSION['address']);
                                        }
                                    ?>
                        </div>
                        <div class="row">
                           
                            <div class="col-12 mb-3">
                                <label>City *</label>
                                <input type="text" class="form-control" name="city" required>
                                <div class="invalid-feedback">Please provide a valid City.</div>
                                 <?php
                                        if (isset($_SESSION['city']) && $_SESSION['city'] == TRUE) {
                                            echo "<span class='text-danger'>city field is required.</span>";
                                            unset($_SESSION['city']);
                                        }

                                        if (isset($_SESSION['citypattern']) && $_SESSION['citypattern'] == TRUE) {
                                            echo "<span class='text-danger'>Only letters, numbers, and spaces are allowed in name.</span>";
                                            unset($_SESSION['citypattern']);
                                        }
                                    ?>
                            </div>
                            
                        </div>
                    </div>
                </div>

                <!-- Order Summary Section -->
                <div class="col-sm-6 col-lg-6 mb-3">
                    <div class="row">
                        <div class="col-md-12 col-lg-12">
                            <div class="shipping-method-box">
                                <div class="title-left">
                                    <h3>Shipping Method</h3>
                                </div>
                                <p>Standard delivery - Free</p>
                            </div>
                        </div>

                        <div class="col-md-12 col-lg-12">
                            <div class="order-box">
                                <div class="title-left">
                                    <h3>Your order</h3>
                                </div>
                                <div class="d-flex">
                                    <div class="font-weight-bold">Product</div>
                                    <div class="ml-auto font-weight-bold">Total</div>
                                </div>
                                <hr class="my-1">
                                <div class="d-flex">
                                    <h4>Sub Total</h4>
                                    <div class="ml-auto font-weight-bold">Rs:<?= number_format($grandTotal, 2) ?></div>
                                </div>
                                <div class="d-flex">
                                    <h4>Discount</h4>
                                    <div class="ml-auto font-weight-bold">Rs:00</div>
                                </div>
                                <hr class="my-1">
                                
                                <div class="d-flex">
                                    <h4>Shipping Cost</h4>
                                    <div class="ml-auto font-weight-bold">Free</div>
                                </div>
                                <hr>
                                <div class="d-flex gr-total">
                                    <h5>Grand Total</h5>
                                    <div class="ml-auto h5">Rs:<?= number_format($grandTotal, 2) ?></div>
                                </div>
                                <hr>
                            </div>
                        </div>

                        <!-- Hidden Inputs for Order Values -->
                        <input type="hidden" name="sub_total" value="<?= number_format($grandTotal, 2) ?>">
                        <input type="hidden" name="discount" value="0">
                        <input type="hidden" name="coupon_discount" value="10">
                        <input type="hidden" name="tax" value="2">
                        <input type="hidden" name="shipping" value="0">
                        <input type="hidden" name="grand_total" value="<?= number_format($grandTotal, 2) ?>">

                        <!-- Submit Button -->
                        <div class="col-12 d-flex shopping-box">
                            <button type="submit" class="ml-auto btn hvr-hover" name="place_order">Place Order</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- End Cart -->

<?php include('footer.php'); ?>
