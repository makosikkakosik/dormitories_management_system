
<?php
include "connect.php";
include 'session_check_admin.php';

$id = $_GET["id"];
$dorm_name = $_GET["dormName"];

$sql = "DELETE from users where id = '$id'";

$sql_dorm = "UPDATE dormitories SET dorm_manager = NULL WHERE dorm_name ='$dorm_name'";

if(mysqli_query($conn, $sql) && mysqli_query($conn, $sql_dorm)){
        header("Location: admin_managers.php");
}
else{
    echo "Delete failed ". mysqli_error($conn);
}
?>