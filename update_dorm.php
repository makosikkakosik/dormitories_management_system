<?php
    include 'connect.php';
    include 'session_check_admin.php';

    $id = $_GET['id']; //retrived from the url
    $sql = "SELECT * FROM dormitories where dorm_id = '$id'";

    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $name = $row['dorm_name'];
        $address = $row['dorm_address'];
        $phone = $row['dorm_phone'];
        $picture = $row['dorm_picture'];
        $rooms = $row['dorm_rooms'];

    }

    if(isset($_POST["add_dorm"])){
        $up_name = $_POST["dorms_name"];
        $up_address = $_POST["dorms_address"];
        $up_phone = $_POST["dorms_phone"];
        $up_num_of_rooms = $_POST['dorms_rooms'];
        $up_id = $_POST["id"]; //retrived from the input type hidden
        
        if ($_FILES["dorms_picture"]["error"] == 0){
            $image_path = "uploads/". basename($_FILES["dorms_picture"]["name"]);
            move_uploaded_file($_FILES["dorms_picture"]["tmp_name"], $image_path);
        }
    
        $sql_1 = "UPDATE dormitories set dorm_name='$up_name', dorm_address = '$up_address', dorm_phone = '$up_phone', dorm_picture = '$image_path', dorm_rooms = ' $up_num_of_rooms' WHERE dorm_id = '$up_id'";
        
        if(mysqli_query($conn, $sql_1)){
            header('Location: admin_dorms.php');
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
    <title>Adding a Dorm</title>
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
                <li><a href="admin_dorms.php">Dorms</a></li>
                <li><a href="admin_managers.php">Managers</a></li>
                <li><a href="admin_students.php">Students</a></li>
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
                <div class="title">Update the information</div>
                    <form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="post" enctype="multipart/form-data">

                        <input type="hidden" value="<?php echo $id; ?>" name="id">

                        <div class="user-details">
                            <div class="input-box">
                                <span class="details">Name</span>
                                <input type="text" placeholder="Dorm's name" name="dorms_name" value="<?php echo $name?>">

                            </div>

                            <div class="input-box">
                                <span class="details">Address</span>
                                <input type="text" placeholder="Address of a Dorm" name="dorms_address" value="<?php echo $address?>">
                                
                            </div>

                            <div class="input-box">
                                <span class="details">Phone</span>
                                <input type="text" placeholder="Phone number" name="dorms_phone" value="<?php echo $phone?>">
                                
                            </div>

                            <div class="input-box">
                                <span class="details">Picture</span>
                                <input class="form-control" type="file" id="formFile" name="dorms_picture" value="<?php echo $picture?>">
                                
                            </div>

                            <div class="input-box">
                                <span class="details">Number of Rooms</span>
                                <input type="number" placeholder="Enter a number" name="dorms_rooms" value="<?php echo $rooms?>">
                                
                            </div>
                        </div>

                        <div class="submit-button">
                            <input type="submit" value="Update the information of a Dorm" name="add_dorm">
                        </div>

                        <a href="admin_dorms.php"> Go back</a>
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
                    <li><a href="admin_dorms.php">Dorms</a></li>
                    <li><a href="admin_managers.php">Managers</a></li>
                    <li><a href="admin_students.php">Students</a></li>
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
            padding-top: 2px;
            padding-bottom: 1px;
            border-radius: 25px;
            font-weight: 700;
            background: #fff;
        }

        .header-logo h1{
            letter-spacing: 0px;
            font-family: 'Poppins';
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
                max-width: 80%;            
            }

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
            padding-top: 2px;
            padding-bottom: 1px;
            border-radius: 25px;
            font-weight: 700;
            background: #fff;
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