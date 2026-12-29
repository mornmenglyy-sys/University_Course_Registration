<?php 
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION['user_id'])){
    header("Location: /projectschool/School_management_7_8/auth/login.php");
    exit;
}

?>