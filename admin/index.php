
<?php
session_start();
include('../controller/connection.php');


if(isset($_SESSION['login_button']) && isset($_SESSION['admin']) && $_SESSION['admin'] === true){
    $admin_id = $_SESSION['admin_id'];
    $fetch_admin =$obj->fetch('user_registration','*','id = "'.$admin_id.'"');
    include('include/header.php');
    include('include/topbar.php');
    include('include/sidebar.php');  
    
    
?>
   
  <style>
    body {
      background: #f9f9f9;
      padding: 40px;
    }

    .dashboard-title {
      font-size: 28px;
      font-weight: bold;
      margin-bottom: 30px;
    }

    .dashboard-box {
      background-color: green;
      color: white;
      text-align: center;
      padding: 40px 0;
      border-radius: 3px;
      box-shadow: 3px 3px 0px rgba(0, 0, 0, 0.1);
      transition: transform 0.2s ease;
    }

    .dashboard-box:hover {
      transform: translateY(-5px);
    }

    .dashboard-box h2 {
      font-size: 40px;
      margin: 0;
      font-weight: bold;
    }

    .dashboard-box p {
      font-size: 16px;
      margin: 0;
      font-weight: bold;
      letter-spacing: 1px;
    }

    @media (max-width: 768px) {
      .dashboard-box {
        margin-bottom: 20px;
      }
    }
  </style>


  <div class="wrapper">
    <main class="page-content">
        <div class="container">
    <h1 class="dashboard-title">Dashboard</h1>
    <div class="row">
      <!-- Box 1 -->
      <div class="col-md-4 col-sm-6 mb-3">
        <div class="dashboard-box">
            <?php
                 $total_user =$obj->fetch('user_registration','*');
            ?>
          <h2><?= count($total_user); ?></h2>
          <p>Total User Login</p>
        </div>
      </div>
      <!-- Box 2 -->
      <div class="col-md-4 col-sm-6 mb-3">
        <div class="dashboard-box">
             <?php
                 $total_category =$obj->fetch('add_category','*');
            ?>
          <h2><?= count($total_category); ?></h2>
          <p>Total Categories</p>
        </div>
      </div>
      <!-- Box 3 -->
      <div class="col-md-4 col-sm-6 mb-3">
        <div class="dashboard-box">
             <?php
                 $total_products =$obj->fetch('products','*');
            ?>
          <h2><?= count($total_products); ?></h2>
          <p>Total Products</p>
        </div>
      </div>
      <!-- Box 4 -->
      <div class="col-md-4 col-sm-6">
        <div class="dashboard-box">
          <?php
                 $total_orders =$obj->fetch('orders','*');
            ?>
          <h2><?= count($total_orders); ?></h2>
          <p>Total Orders</p>
        </div>
      </div>
      <!-- Box 5 -->
      <div class="col-md-4 col-sm-6">
        <div class="dashboard-box">
          <?php
                 $total_contact =$obj->fetch('contact_us','*');
            ?>
          <h2><?= count($total_contact); ?></h2>
          <p>User Message</p>
        </div>
      </div>
      <!-- Box 6 -->
      <div class="col-md-4 col-sm-6">
        <div class="dashboard-box">
           <?php
                 $total_wishlist =$obj->fetch('wishlist','*');
            ?>
          <h2><?= count($total_wishlist); ?></h2>
          <p>User Wishlist</p>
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




