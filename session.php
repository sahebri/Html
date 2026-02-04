<?php


    session_start();

// print_r($_SESSION['email']);
// exit();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['email']))  {
    header("Location: Login.php");
    exit;

}    
?>