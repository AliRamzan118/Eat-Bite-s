<?php
session_start();

if (!isset($_SESSION['order_success'])) {
    header("Location: checkout.php");
    exit;
}

unset($_SESSION['order_success']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .thank-you-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            text-align: center;
        }

        .thank-you-icon {
            font-size: 60px;
            color: #28a745;
        }

        .btn-home {
            margin-top: 20px;
        }

        .order-summary {
            text-align: left;
            margin-top: 30px;
        }

        .order-summary h5 {
            margin-bottom: 15px;
        }

        .order-summary p {
            margin: 4px 0;
        }
    </style>
</head>
<body>
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="thank-you-box col-md-8">
            <div class="thank-you-icon">
                ✅
            </div>
            <h2 class="mb-3">Thank You for Your Order!</h2>
            <p>Your order has been placed successfully. You will receive your Order very Soon.</p>

            <div class="order-summary">
                <h5>Order Summary</h5>
                <p><strong>Name:</strong> <?= $_SESSION['fname'] ?? 'N/A' ?> <?= $_SESSION['lname'] ?? '' ?></p>
                <p><strong>Phone Number:</strong> <?= $_SESSION['mobile'] ?? 'N/A' ?></p>
                <p><strong>Shipping Address:</strong> <?= $_SESSION['address'] ?? 'N/A' ?></p>
                <p><strong>City:</strong> <?= $_SESSION['city'] ?? 'N/A' ?></p>
                <p><strong>Grand Total:</strong> Rs.<?= $_SESSION['grand_total'] ?? '0.00' ?></p>
                <?php
                if (isset($_SESSION['tracking_code'])) {
                echo "<h3>Your Tracking Code: <strong>" . $_SESSION['tracking_code'] . "</strong></h3>";
                unset($_SESSION['tracking_code']); // remove it after display
                
                }
                ?>

            </div>

            <a href="index.php" class="btn btn-success btn-home">Back to Home</a>
        </div>
    </div>
</body>
</html>
