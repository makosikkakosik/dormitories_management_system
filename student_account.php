<?php
    include 'connect.php';
    include 'session_check_student.php';

    $username = $_SESSION['username'];
    
    $sql = "SELECT * FROM reservations where reservation_userName = '$username'";
    // $sql_1 = "SELECT * FROM reservations where reservation_userName = '$username' and reservation_status = 'Reserved'";

    $result = mysqli_query($conn, $sql);
    // $result_1 = mysqli_query($conn, $sql_1);

    // while ($row = mysqli_fetch_assoc($result_1)) {
    //     $start = new DateTime($row['reservation_start']);
    //     $end = new DateTime($row['reservation_end']);

    //     $interval = $start->diff($end);

    //     $months = $interval->m;

    //     if ($months > 0) {
    //         $price_per_day = intval($row['reservation_price'] / $months);
    //     } else {
    //         echo "Error while updating the students information".mysqli_error($conn);
    //     }
    // }
    
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Info</title>
</head>
<body>
<div class="header">
        <div class="header-logo">
            <h2>Dor</h2>
            <p><sup>My</sup></p>
            <h2>Tory</h2>
        </div>

         <nav class="header-nav">
            <ul>
                <li><a href="student_home.php">Home</a></li>
                <li><a href="student_bookings.php">Bookings</a></li>
                <li><a href="student_account.php">Account</a></li>
                <li><a href="logout.php">Log Out</a></li>
            </ul>
         </nav>

         <div class="burger">
            <span></span>
         </div>
    </div>


    <div class="body">

        <h2>Reservation Info</h2>

        <div class="table">
            <table>
                <tr>
                    <th>Dormitory Name</th>
                    <th>Price</th>
                    <th>Room Number</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Price</th>
                    <!-- <th>Monthly payment</th> -->
                    <th>Status</th>
                </tr>
                <?php 
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                            echo "<td>". $row["reservation_dormName"] ."</td>";
                            echo "<td>". $row["reservation_price"] ."</td>";
                            echo "<td>". $row["reservation_roomNumber"] ."</td>";
                            echo "<td>". $row["reservation_start"] ."</td>";
                            echo "<td>". $row["reservation_end"] ."</td>";
                            echo "<td>". $row["reservation_price"] ."</td>";
                            // echo "<td>". $price_per_day ."</td>";
                            echo "<td>". $row["reservation_status"] ."</td>";
                        echo "</tr>";
                    }
                ?>
        
            </table>
        </div>
    </div>

    <div class="footer">
        <div class="footer-logo">
            <h2>Dor</h2>
                <p><sup>My</sup></p>
                <h2>Tory</h2>
            </div>

            <div class="footer-links">
                <ul>
                    <li><a href="student_home.php">Home</a></li>
                    <li><a href="student_bookings.php">Bookings</a></li>
                    <li><a href="student_account.php">Account</a></li>
                    <li><a href="logout.php">Log Out</a></li>
                </ul>
            </div>

            <div class="privacy-policy">
                <a href="privacy-policy.php">Privacy Policy</a>
            </div>

            <div class="social-media">
                <a href="https://www.instagram.com/thelifeofrustamm/"><ion-icon name="logo-instagram"></ion-icon></a>
                <a href="#"><ion-icon name="logo-facebook"></ion-icon></a>
                <a href="#"><ion-icon name="logo-twitter"></ion-icon></a>
            </div>
        </div>
    </div>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        .open{
            display: flex !important;
        }

        /* Main Content */
        .body{
            background: #9b2948;
            border: 8px solid #ffedbf;
            border-radius: 25px;
        }

        .body h2{
            margin-top: 50px;
            text-align: center;
            color: #ffedbf;
        }

        .table {
            margin-top: 20px;
            width: 100%;
            max-width: 100%;
            table-layout: auto;
            overflow-x: auto;  
            margin-bottom: 130px;

        }

        table {
            width: 100%;
            max-width: 100%;
            table-layout: auto;
            border-collapse: collapse;
            margin: 0 auto; 
           

        }

        th{
            padding: 10px;
            color: #ffedbf; 
        }

        td {
            padding: 10px;
            color: #000;
            border-right: 3px solid;
            border-bottom: 3px solid;
            text-align: center;
            font-size: 20px;
            font-weight: 700;

        }

        td:last-child{
            border-right: none;
            border-bottom: 3px solid ;
        }

        .button{
            padding:6px;
            background-color: #fff;
            border: 5px solid #ffedbf;
            border-radius: 15px;
            color: #000;
            font-weight: 700;
        }

        .button:hover{
            background-color: #9b2948;
            transition: 0.7s;
        }


        @media (max-width: 700px) {
            .table {
                overflow-x: auto;  
            }

            table {
                width: 100%;
            }

            th, td {
                padding: 8px; 
                font-size: 16px;
            }

            .button {
                padding: 4px 8px;
                font-size: 14px; 
            }
        }

        /* Header */
         .header{
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 100px;
            background: #ffedbf;
            border: 8px solid #9b2948;
            border-radius: 25px;
            margin-bottom: 10px;
            padding: 0 40px;
        }

        
        /* Logo */
        .header-logo{
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: row;
            border: 4px solid #9b2948;
            margin: 10px;
            padding: 10px;
            padding-top: 3px;
            padding-bottom: 3px;
            border-radius: 25px;
            background: #fff;
        }

        .header-logo h1{
            letter-spacing: 6px;
        }

        .header-logo p{
            font-size: 25px;
            font-weight: 600;
            color: #9b2948;
        }

        /* Navbar */
        .header-nav{
            display: flex;
            width:700px;
            padding: 0 40px;
        }

        .header-nav ul{
            width:100%;
            list-style: none;
            display: flex;
            justify-content: space-between;
        }

        .header-nav ul li a{
            text-decoration: none;
            color: #9b2948;
            font-size: 19px;
            font-weight: 600;
            cursor: pointer;
        }

        /* Add Dorm Button */
        .add_button{
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .add_dorm_link{
            padding: 15px;
            text-decoration: none;
            color: black;
        }

        .add_dorm_button{
            margin: 40px;
            font-size: 16px;
            font-weight: 600;
            background: #fff;
            border: 6px solid #ffedbf;
            border-radius: 25px;
            cursor: pointer;
        }


        /* Burger Menu */
        .burger{
            display: none;
            position: relative;
            z-index: 50;
            align-items: center;
            justify-content: flex-end;
            width: 40px;
            height: 15px;
        }

        .burger span{
            height: 2px;
            width: 100%;
            transform: scale(1);
            background-color: #9b2948;
        }

        .burger::before, .burger::after{
            content: '';
            position: absolute;
            height: 2px;
            width: 100%;
            background-color: #9b2948;
            transition: all 0.3s ease 0s;
        }

        .burger::before{
            top: 0;
        }

        .burger::after{
            bottom: 0;
        }

        /* Burger Animation */
        .burger.active span{
            transform: scale(0);
        }

        .burger.active::before{
            top: 50%;
            transform: rotate(-45deg) translate(0, -70%);
            background-color: #ffedbf;
        }

        .burger.active::after{
            bottom: 50%;
            transform: rotate(45deg) translate(0, 50%);
            background-color: #ffedbf;
        }

        @media (min-width: 901px){

            .header-nav ul>li:last-child{
            padding-left: 160px;
            }
        }

        @media (max-width: 900px){
            .burger{
                display: flex;

            }

            .header-nav{
                display: none;
                flex-direction: column;
                position: fixed;
                height: 100%;
                width: 100%;
                top: 0;
                bottom: 0;
                left: 0;
                right: 0;
                z-index: 50;
                overflow-y: auto;
                padding: 50px 40px;
                background-color: #9b2948;
                animation: burgerAnimation 0.4s;
            }

            .header-nav ul{
                flex-direction: column;
                row-gap: 60px;
                
            }

            .header-nav li{
                border-bottom: 3px solid #ffedbf;

            }

            .header-nav ul li a{
                font-size: 28px;
                color: #ffedbf;
            }

            .header-nav ul>li:last-child{
            padding-top: 160px;
            border-bottom: none;
            }

            .footer-links{
                display: none;
            }

            @keyframes burgerAnimation {
                from{
                    opacity: 0;
                }
                
                to{
                    opacity: 1;
                }
            }
        }

        /* Footer */
        .footer{
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 90px;
            background: #ffedbf;
            border: 8px solid #9b2948;
            border-radius: 25px;
            margin-top: 10px;
        }

        /* Footer Logo */
        .footer-logo{
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: row;
            border: 4px solid #9b2948;
            margin: 10px;
            padding: 10px;
            padding-top: 3px;
            padding-bottom: 3px;
            border-radius: 25px;
            background: #fff;
            width: 150px;
            height: 55px;
        }

        .footer-logo h1{
            letter-spacing: 6px;
        }

        .footer-logo p{
            font-size: 25px;
            font-weight: 600;
            color: #9b2948;
        }
        
        /* Footer Links */
        .footer-links ul li a{
            text-decoration: none;
            color: #9b2948;
            font-size: 15px;
            font-weight: 600;
            padding: 0 8px;
        }
        .footer-links ul{
            display: flex;
            flex-direction: row;
            list-style: none;
        }

        /* Privacy Policy */
        .privacy-policy{
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .privacy-policy a{
            text-decoration: none;
            color: #9b2948;
            font-weight: 600;
        }

        /* Social Media */
        .social-media{
            display: flex;
            justify-content: center;
            align-items: center;
            padding-right: 35px;
        }

        .social-media a{
            padding: 8px;
            color: #9b2948;
        }
    </style>

    <script>
        document.querySelector('.burger').addEventListener('click', function(){
            this.classList.toggle('active');
            document.querySelector('.header-nav').classList.toggle('open');
        })
    </script>
</body>
</html>