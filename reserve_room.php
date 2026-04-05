<?php
    include 'connect.php';
    include 'session_check_student.php';

    $room_id = $_GET['id']; //retrived from the url
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];

    $sql = "SELECT * FROM rooms where room_id = '$room_id'";
    $sql_1 = "SELECT * from users where id = '$user_id'";
    $sql_2 = "SELECT * from reservations";

    $result = mysqli_query($conn, $sql);
    $result_1 = mysqli_query($conn, $sql_1);
    $result_2 = mysqli_query($conn, $sql_2);

    while ($row = mysqli_fetch_assoc($result)) {
        $type = $row['room_type'];
        $desc = $row['room_desc'];
        $price = $row['room_price'];
        $room_number = $row['room_number'];
        $number = $row['room_number'];
        $dorm_name = $row['room_dormName'];
    }

    while ($row_user = mysqli_fetch_assoc($result_1)) {
        $user_dormName = $row_user['dorm'];
        $user_roomNumber = $row_user['user_roomNumber'];
        if ($user_dormName!==NULL) {
            echo "<script>alert('You must cancel your last reservation to reserve another room!!!');</script>";
            header("Location: student_home.php");
            
        }
        
    }

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $up_type = $_POST["rooms_type"];
        $up_desc = $_POST["extra_details"];
        $reservation_period = $_POST['reservation_period'];
        $up_price = $_POST['rooms_price'] * $reservation_period;
        $reserve_type = $_POST['reserve_type'];
        $up_dorm_name = $_POST['room_dormName'];
        $number = $_POST['room_number'];

        $up_username = $_POST['username'];

        $up_room_id = $_POST["room_id"]; //retrived from the input type hidden

        $up_user_id = $_POST["user_id"];
        
        $sql_user = "UPDATE users set dorm = '$up_dorm_name', user_roomNumber = '$number' WHERE id = '$up_user_id'";
        $sql_rooms = "UPDATE rooms set room_status = '$reserve_type' where room_id = '$up_room_id'";
        $sql_reserve = "INSERT into reservations (reservation_username, reservation_dormName, reservation_roomNumber, reservation_start, reservation_end, reservation_price, reservation_status)
                        Values ('$up_username', '$up_dorm_name', '$number', SYSDATE(), DATE_ADD(SYSDATE(), interval $reservation_period month), $up_price, 'Reserved')";

        if(mysqli_query($conn, $sql_user) && mysqli_query($conn, $sql_rooms) && mysqli_query($conn, $sql_reserve)){
            header('Location: student_home.php');
        }
        else{
            echo "Error while updating the students information".mysqli_error($conn);
        }

    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adding a Room</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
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
                <li><a href="manager_rooms.php">Rooms</a></li>
                <li><a href="manager_finance.php">Finance</a></li>
                <li><a href="manager_students.php">Students</a></li>
                <li><a href="logout.php">Log Out</a></li>
            </ul>
         </nav>

         <div class="burger">
            <span></span>
         </div>
    </div>


    <div class="body">
        <div class="form">
            <div class="container">
                <div class="title">Reserving a Room</div>
                    <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="post">
                        <div class="user-details">

                            <input type="hidden" value ="<?php echo $dorm_name?>" name="room_dormName">

                            <input type="hidden" value ="<?php echo $number?>" name="room_number">

                            <input type="hidden" value="<?php echo $room_id?>" name="room_id">

                            <input type="hidden" value="<?php echo $user_id?>" name="user_id">

                            <input type="hidden" value="<?php echo $username?>" name="username">

                            <div class="input-box">
                                <span class="details">Room number</span>
                                <input type="text" placeholder="Room number" readonly name="rooms_number" value="<?php echo $number?>">
                                
                            </div>

                            <div class="input-box">
                                <span class="details">Type of a room</span>
                                <select name="rooms_type" id="" value="<?php echo $type?>" readonly>
                                    <option value="<?php echo $type?>"><?php echo $type?></option>
                                </select>
                                
                            </div>

                            <div class="input-box">
                                <span class="details">Extra Description</span>
                                <textarea name="extra_details" id="" readonly><?php echo $desc?></textarea>
                                
                            </div>

                            <div class="input-box">
                                <span class="details">Room price</span>
                                <input type="text" placeholder="Room price" readonly name="rooms_price" value="<?php echo $price?>">
                                
                            </div>

                            <div class="input-box">
                            <span class="details">Want to reserve?</span>
                            <select name="reserve_type" id="">
                                <option value="Unavailable">Yes</option>
                            </select>
                                
                        </div>

                        <div class="input-box">
                            <span class="details">Reservation period</span>
                            <select name="reservation_period" id="">
                                <option value="6">6 months</option>
                                <option value="12">12 months</option>
                            </select>
                                
                        </div>
                        </div>


                        <div class="submit-button">
                            <input type="submit" value="Reserve a Room" name="reserve_room">
                        </div>

                        <a href="student_home.php"> Go back</a>
                    </form>
            </div>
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
                    <li><a href="manager_rooms.php">Rooms</a></li>
                    <li><a href="manager_finance.php">Finance</a></li>
                    <li><a href="manager_students.php">Students</a></li>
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
            height: 100vh;
            background: #9b2948;
            /* border: 8px solid #ffedbf; */
            border-radius: 25px;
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

        /* Adding a Dorm Form */
        .form{
            display: flex;
            height: 100vh;
            justify-content: center;
            align-items: center;
            background: #9b2948;
            border: 8px solid #ffedbf;
            border-radius: 25px;
        }

        .container{
            max-width: 700px;
            width: 100%;
            background: #ffedbf;
            padding: 25px 30px;
            border-radius: 5px;
            
        }

        
        .container .title{
            font-size: 25px;
            font-weight: 600;
            position: relative;
        }

        .container .title::before{
            content: '';
            position: absolute;
            height: 3px;
            width: 30px;
            /* background: #fff; */
        }

        .container form .user-details{
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin: 20px 0 12px 0;
        }

        form .user-details .input-box{
            margin-bottom: 15px;
            width: calc(100% / 2 - 20px);
        }

        .user-details .input-box .details{
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .user-details .input-box input{
            height: 45px;
            width: 100%;
            outline: none;
            border-radius: 5px;
            border: 2px solid #ccc;
            padding-left: 15px;
            font-size: 16px;
            border-bottom-width: 4px;
        }

        .user-details .input-box input:focus,
        .user-details .input-box input:valid{
            border-color: #9b2948;
        }

        form >.user-details .input-box .picture{
            border: 1px solid #ccc;
            display: inline-block;
            padding: 6px 12px;
            cursor: pointer;
        }

        form .submit-button{
            height: 45px;
            margin: 45px 0;
        }

        /* Select Tag */
        .input-box select{
            border: 2px solid #ccc;
            border-radius: 5px;
            height: 45px;
            width: 100%;
            padding-left: 15px;
            font-size: 16px;
            border-bottom-width: 4px;
        }

        form .submit-button input{
            height: 100%;
            width: 100%;
            outline: none;
            color: #fff;
            background: #9b2948;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        form .submit-button input:hover{
            background: #ff7251;
        }

        form a{
            text-decoration: none;
            color: #9b2948;
            font-size: 13px;
            letter-spacing: 1px;
            font-weight: 600;
            cursor:pointer;
        }

        form a:hover{
            color: black;
        }

        @media (max-width: 900px){
            .container{
                max-width: 80%;            }

            form .user-details .input-box{
            margin-bottom: 15px;
            width: 100%;
            }

            .container form .user-details{
                max-height: 300px;
                overflow-y: scroll;
            }

            .user-details::-webkit-scrollbar{
                width: 0;
            }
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