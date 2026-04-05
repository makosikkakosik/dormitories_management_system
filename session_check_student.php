<?php
    session_start();

    if($_SESSION['user_role'] != 'Student' && $_SESSION['role'] != 'Admin' || $_SESSION["loggedin"] != true){
        header("Location: login.php");
        exit();
    }

?>