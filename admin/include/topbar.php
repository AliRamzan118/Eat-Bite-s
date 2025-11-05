<div class="wrapper">
<!--start top header-->
 <header class="top-header">        
        <nav class="navbar navbar-expand gap-3">
          <div class="mobile-toggle-icon fs-3 d-flex d-lg-none">
              <i class="bi bi-list"></i>
            </div>
            <form class="searchbar">
                <div class="position-absolute top-50 translate-middle-y search-icon ms-3"><i class="bi bi-search"></i></div>
                <input class="form-control" type="text" placeholder="Type here to search">
                <div class="position-absolute top-50 translate-middle-y search-close-icon"><i class="bi bi-x-lg"></i></div>
            </form>
            <div class="top-navbar-right ms-auto">
              <ul class="navbar-nav align-items-center gap-1">
                <li class="nav-item search-toggle-icon d-flex d-lg-none">
                  <a class="nav-link" href="javascript:;">
                    <div class="">
                      <i class="bi bi-search"></i>
                    </div>
                  </a>
               </li>
			   
			      <li class="nav-item dark-mode d-none d-sm-flex">
                  <a class="nav-link dark-mode-icon" href="javascript:;">
                    <div class="">
                      <i class="bi bi-moon-fill"></i>
                    </div>
                  </a>
               </li>

               <!-- product comment show -->
             
               <li class="nav-item dropdown dropdown-large">
                 <?php
                    
                  $fetchcomment = $obj->fetch('product_comment', '*', 'status=0');
                    $i=0;
                 ?>
                <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown">
                  <div class="messages">
                  <?php $i = 0; foreach($fetchcomment as $total) { $i++; ?>
                      <span class="notify-badge"><?= $i ?></span>
                  <?php } ?>

                    <i class="bi bi-chat-text-fill"></i>
                  </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end p-0">
                  <div class="p-2 border-bottom m-2">
                      <h5 class="h5 mb-0">Product Comment</h5>
                  </div>
                 <div class="header-message-list p-2">
                  <?php if (!empty($fetchcomment)) {
                        foreach ($fetchcomment as $comment) {   ?>
                     <a class="dropdown-item" href="view_comments.php">
                       <div class="d-flex align-items-center">
                        
                          <div class="ms-3 flex-grow-1">
                            <h6 class="mb-0 dropdown-msg-user"><?= htmlspecialchars($comment['name']) ?> <span class="msg-time float-end text-secondary"> <?= date("d M", strtotime($comment['created_at'])) ?></span></h6>
                            <small class="mb-0 dropdown-msg-text text-secondary d-flex align-items-center"> <?= htmlspecialchars(substr($comment['comment'], 0, 30)) ?>...</small>
                          </div>
                       </div>
                     </a>
                    <?php } } else { ?>
                        <p class="dropdown-item text-muted">No notifications yet.</p>
                    <?php } ?>
                </div>
                
            </li>

            <!-- orders topbar fetch -->
              <li class="nav-item dropdown dropdown-large">
                <?php
                    
                  $fetchuser = $obj->fetch('orders', '*' , 'status=0');
 
                 ?>
                <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown">
                  <div class="notifications">
                    <?php $i = 0; foreach($fetchuser as $total) { $i++; ?>
                      <span class="notify-badge"><?= $i ?></span>
                   <?php } ?>
                  <i class="bi bi-bag-fill"></i>
                  </div>
                </a>
                

                <div class="dropdown-menu dropdown-menu-end p-0">
                  <div class="p-2 border-bottom m-2">
                      <h5 class="h5 mb-0">Orders Notifications  </h5>

                  </div>
                  <div class="header-notifications-list p-2">
                   <?php if (!empty($fetchuser)) {
                        foreach ($fetchuser as $user) {   ?>
                            <a class="dropdown-item" href="view_order.php">
                                <div class="d-flex align-items-center">
                                    <!-- <div class="notification-box bg-light-primary text-primary">
                                        <i class="bi bi-chat-dots-fill"></i>
                                    </div> -->
                                    <div class="ms-3 flex-grow-1">
                                        <h6 class="mb-0 dropdown-msg-user">
                                            <?= htmlspecialchars($user['fname']) ?> <?= htmlspecialchars($user['lname']) ?>
                                            <span class="msg-time float-end text-secondary">
                                                <?= date("d M", strtotime($user['order_at'])) ?>
                                            </span>
                                        </h6>
                                        <small class="mb-0 dropdown-msg-text text-secondary d-flex align-items-center">
                                            <?= htmlspecialchars(($user['address'])  ) ?>,
                                            <?= htmlspecialchars(($user['state'])  ) ?>,
                                            <?= htmlspecialchars(($user['country'])  ) ?>,
                                            <?= htmlspecialchars(($user['zip'])  ) ?>,
                                            <?='Total Price:', htmlspecialchars(($user['grand_total'])  ) ?>
                                        </small>
                                    </div>
                                </div>
                            </a>
                    <?php } } else { ?>
                        <p class="dropdown-item text-muted">No notifications yet.</p>
                    <?php } ?>

                 </div>
                 
                </div>
              </li>
              </ul>
              </div>
              <div class="dropdown dropdown-user-setting">
                <a class="dropdown-toggle dropdown-toggle-nocaret" href="#" data-bs-toggle="dropdown">
                  <div class="user-setting d-flex align-items-center gap-3">
                    <img src="../uploads/<?php echo  $fetch_admin[0]['image']; ?>" class="user-img" alt="">
                    <div class="d-none d-sm-block">
                       <p class="user-name mb-0"><?php echo  $fetch_admin[0]['name']; ?></p>
                      <small class="mb-0 dropdown-user-designation"><?php echo  $fetch_admin[0]['email']; ?></small>
                    </div>
                  </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                   <li>
                      <a class="dropdown-item" href="update_user.php?update_id=<?= $_SESSION['admin_id'] ?>">
                        <div class="d-flex align-items-center">
                          <div class=""><i class="bi bi-person-fill"></i></div>
                          <div class="ms-3"><span>Profile</span></div>
                        </div>
                      </a>
                    </li>

                    
                    <li>
                      <a class="dropdown-item" href="index.php">
                         <div class="d-flex align-items-center">
                           <div class=""><i class="bi bi-speedometer"></i></div>
                           <div class="ms-3"><span>Dashboard</span></div>
                         </div>
                       </a>
                    </li>
                   
                    
                    <li><hr class="dropdown-divider"></li>
                    <li>
                      <a class="dropdown-item" href="../logout.php">
                         <div class="d-flex align-items-center">
                           <div class=""><i class="bi bi-lock-fill"></i></div>
                           <div class="ms-3"><span>Logout</span></div>
                         </div>
                       </a>
                    </li>
                </ul>
              </div>
        </nav>
      </header>
       <!--end top header-->
</div>