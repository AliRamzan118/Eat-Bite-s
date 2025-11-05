<?php
session_start();
include('controller/connection.php');


if(isset($_SESSION['login_button']) && isset($_SESSION['admin']) && $_SESSION['admin'] === true){
   session_destroy();
   header('location:loginform.php');
?>
   
<?php

} else {
    $_SESSION['access_denied'] = TRUE;
    header('Location: loginform.php');
    exit;

}
?>