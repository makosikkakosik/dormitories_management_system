<?php
    include "connect.php";
    include 'session_check_manager.php';
    $id = $_GET["id"];

    $sql = "DELETE from rooms where room_id = '$id'";

    if(mysqli_query($conn, $sql)){
            header("Location: manager_rooms.php");
    }
    else{
        echo "Delete failed ". mysqli_error($conn);
    }
?>