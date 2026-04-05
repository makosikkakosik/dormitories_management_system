<?php
    include 'connect.php';
    include 'session_check_student.php';

    $user_id = $_SESSION['user_id'];

    $sql = "SELECT * from users where id = '$user_id'";
    $product = mysqli_query($conn, $sql);

    while($row = mysqli_fetch_assoc($product)){
        $room_number = $row['user_roomNumber'];
        $dorm_name = $row['dorm'];
    }

    $sql_room = "SELECT * from rooms where room_number = '$room_number' and room_dormName = '$dorm_name'";

    $product_room = mysqli_query($conn,$sql_room);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dormitories</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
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

        <h1>Your reservation</h1>
            <div class="card_list">
            <?php  while ($product_row = mysqli_fetch_assoc($product_room)): ?>
                    <div class="card" style="width: 18rem;">
                        <img src="<?php echo $product_row["room_picture"]; ?>" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $product_row["room_type"]; ?></h5>
                                <label for="">Dormitory:</label>
                                <p class="card-text"><?php echo $product_row["room_dormName"]; ?></p>
                                <label for="">Room Number:</label>
                                <p class="card-text"><?php echo $product_row["room_number"]; ?></p>
                                <label for="">Room price:</label>
                                <p class="card-text"><?php echo $product_row["room_price"]; ?></p>
                                <label for="">Room description:</label>
                                <p class="card-text"><?php echo $product_row["room_desc"]; ?></p>
                                <div class="card_buttons">
                                    <?php echo "<td> <button onclick='window.location.href=\"cancel_reservation.php?room_dormName=".$product_row['room_dormName']. "\"'>Cancel</button></td>";?>
                                </div>
                            </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="links">
                <a href="student_home.php">Go Back</a>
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
                    <li><a href="admin_dorms.php">Home</a></li>
                    <li><a href="#">Bookings</a></li>
                    <li><a href="#">Account</a></li>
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

        .links a{
            color:#ffedbf; 
            text-decoration:none;
        }

        .links{
            margin-left:20px; 
            margin-bottom: 15px;
        }

        .body{
            
            
            background: #9b2948;
            border: 8px solid #ffedbf;
            border-radius: 25px;
        }

        h1{
            text-align: center;
            margin-bottom: 35px;
            color: #ffedbf;
            margin-top: 50px;
        }

        .btn{
            margin-top: 10px;
        }

        .card_list{
            display: flex;
            flex-wrap:wrap;
        }

        .card{
            width: 33.33%;
            margin-bottom: 35px;
            margin-left:20px;
            border: 6px solid black;
            background-color: #ffedbf;
            border-radius: 13px;
        }

        .card .card-body label{
            font-weight: 700;
        }

        .card .card-body h5{
            color:#9b2948;
        }

        .card .card-body a{
            background-color: #fff;
            color: black;
            border: 4px solid black;
        }

        .card .card-body a:hover{
            background-color: #9b2948;
        }

        .card .card_buttons{
            display: block;
        }

        .card button{
            
            background-color: #fff;
            border: 4px solid #000;
            border-radius: 8px;
            padding: 5px;
        }

        .card button:hover{
            background-color: #9b2948;
            transition: 0.5s;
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>