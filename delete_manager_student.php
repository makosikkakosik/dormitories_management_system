<?php
    include "connect.php";
    include 'session_check_manager.php';
    $id = $_GET["username"];
    $std_name = $_SESSION['full_name'];

    $sql = "DELETE from users where username = '$id'";

    $sql_1 = "UPDATE reservations set reservation_status = 'Canceled reservation' where reservation_status = 'Reserved'";

    $sql_2 = "UPDATE rooms set room_status = 'Available' where room_status = 'Unavailable'";

    if(mysqli_query($conn, $sql) && mysqli_query($conn, $sql_1) && mysqli_query($conn, $sql_2)){
            header("Location: manager_finance.php");
    }
    else{
        echo "Delete failed ". mysqli_error($conn);
    }

?>