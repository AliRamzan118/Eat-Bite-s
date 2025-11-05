<?php
session_start();
include('controller/connection.php');


if(isset($_SESSION['login_button']) && isset($_SESSION['user']) || isset($_SESSION['admin'])  && $_SESSION['user'] === true || $_SESSION['admin'] === true){
   session_destroy();
   header('location:index.php');
?>
   
<?php

} else {
    $_SESSION['access_denied'] = TRUE;
    header('Location: loginform.php');
    exit;

}
?>