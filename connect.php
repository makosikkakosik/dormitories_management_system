<?php 

    $conn = mysqli_connect("localhost", "root", "", "dorms_project");
    if (mysqli_connect_error()){
        printf("Failed to connect", mysqli_connect_error());
    }

?>