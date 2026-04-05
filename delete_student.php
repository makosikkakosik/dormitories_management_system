<?php
    include "connect.php";
    include 'session_check_admin.php';
    $id = $_GET["id"];
    $dormName = $_SESSION['dorm_name'];

    $sql = "DELETE from users where id = '$id'";

    if(mysqli_query($conn, $sql)){
            header("Location: admin_dorms.php");
    }
    else{
        echo "Delete failed ". mysqli_error($conn);
    }

?>