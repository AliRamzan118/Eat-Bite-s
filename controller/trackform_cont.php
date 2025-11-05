<?php
session_start();
include('connection.php');
$obj = new connection();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Important for responsiveness -->
    <title>Track Order - ZingerZest</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('../images/banner2.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Arial', sans-serif;
            color: #fff;
        }

        .tracking-container {
            max-width: 600px;
            margin: 80px auto;
            background: rgba(0, 0, 0, 0.6);
            padding: 30px 20px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(255,255,255,0.3);
        }

        .tracking-container h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 2rem;
            color: #ffcb05;
        }

        .tracking-container p {
            font-size: 1rem;
            margin: 10px 0;
            word-break: break-word;
        }

        .badge {
            padding: 8px 12px;
            font-size: 0.9rem;
            border-radius: 10px;
            font-weight: bold;
        }

        @media (max-width: 576px) {
            .tracking-container {
                margin: 40px 15px;
                padding: 20px;
            }

            .tracking-container h2 {
                font-size: 1.5rem;
            }

            .tracking-container p {
                font-size: 0.95rem;
            }

            .badge {
                font-size: 0.8rem;
                padding: 6px 10px;
            }
        }
    </style>
</head>
<body>

<div class="tracking-container">
    <?php
    if (isset($_POST['tracking_code'])) {
        $code = $_POST['tracking_code'];
        
        if(!empty($code)){
            $pattern = '/^[ a-zA-Z0-9-]+$/';

            if(!preg_match($pattern , $code)){
                $_SESSION['codepattern'] = TRUE;
                header('location:../trackform.php');
                exit;
            }
        }else{
            $_SESSION['code'] = TRUE ;
            header('location:../trackform.php');      
            exit;
        }
        $data = $obj->fetch('orders', '*', "tracking_code = '$code'");

        if (!empty($data)) {
            $order = $data[0];
            $statusValue = $order['status'] ?? null;

            switch ($statusValue) {
                case 0: $statusBadge = '<span class="badge bg-warning text-dark">Pending</span>'; break;
                case 1: $statusBadge = '<span class="badge bg-primary">Confirmed</span>'; break;
                case 2: $statusBadge = '<span class="badge bg-info text-dark">Processing</span>'; break;
                case 3: $statusBadge = '<span class="badge bg-secondary">Shipped</span>'; break;
                case 4: $statusBadge = '<span class="badge bg-success">Delivered</span>'; break;
                case 5: $statusBadge = '<span class="badge bg-danger">Cancelled</span>'; break;
                case 6: $statusBadge = '<span class="badge bg-dark">Returned</span>'; break;
                case 7: $statusBadge = '<span class="badge bg-light text-dark border">Refunded</span>'; break;
                default: $statusBadge = '<span class="badge bg-secondary">Unknown</span>'; break;
            }

            echo "<h2>Tracking Details</h2>";
            echo "<p><strong class='text-info'>Status:</strong> $statusBadge</p>";
            echo "<p><strong class='text-info'>Date:</strong> {$order['order_at']}</p>";
            echo "<p><strong class='text-info'>Address:</strong> {$order['address']}</p>";
            echo "<p><strong class='text-info'>Tracking Code:</strong> {$order['tracking_code']}</p>";
        } else {
             $_SESSION['wrongcode'] = TRUE ;
            header('location:../trackform.php');      
            exit;
            
        }
    } else {
          $_SESSION['misscode'] = TRUE ;
            header('location:../trackform.php');      
            exit;
       
    }
    ?>
</div>

</body>
</html>
