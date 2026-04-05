<?php
    include "connect.php";
    include 'session_check_admin.php';
    $id = $_GET["id"];

    $sql = "DELETE from dormitories where dorm_id = '$id'";

    if(mysqli_query($conn, $sql)){
            header("Location: admin_dorms.php");
    }
    else{
        echo "Delete failed ". mysqli_error($conn);
    }
?>