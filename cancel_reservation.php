<?php
    include "connect.php";
    include "session_check_student.php";

    $room_dormName = mysqli_real_escape_string($conn, $_GET['room_dormName']);
    $username = $_SESSION['username'];

    $sql = "SELECT * FROM reservations WHERE reservation_dormName = '$room_dormName'";
    $result_reservation = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result_reservation)) {
        $reservation_username = $row['reservation_username'];
        $reservation_roomNumber = $row['reservation_roomNumber'];
    } else {
        echo "No reservation found for this room.";
        exit;
    }

    echo "SQL Query for reservation: " . $sql . "<br>";

    $sql_1 = "UPDATE reservations SET reservation_status = 'Canceled reservation' 
              WHERE reservation_dormName = '$room_dormName' 
              AND reservation_roomNumber = '$reservation_roomNumber' 
              AND reservation_username = '$username'";

    echo "SQL Query for reservation update: " . $sql_1 . "<br>";

    $sql_2 = "UPDATE rooms SET room_status = 'Available' 
              WHERE room_dormName = '$room_dormName' 
              AND room_number = '$reservation_roomNumber'";

    echo "SQL Query for room update: " . $sql_2 . "<br>";


    $sql_3 = "UPDATE users SET dorm = NULL, user_roomNumber = NULL 
              WHERE username = '$username'";

 
    echo "SQL Query for user update: " . $sql_3 . "<br>";

  
    if (mysqli_query($conn, $sql_1) && mysqli_query($conn, $sql_2) && mysqli_query($conn, $sql_3)) {
        echo "<script>alert('Reservation was canceled!');</script>";
        header('Location: student_home.php');
        exit;
    } else {
        echo "Error while canceling the reservation: " . mysqli_error($conn);
    }
?>



