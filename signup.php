<?php
    include "connect.php";

    if(isset($_POST['submit'])){
        $name = $_POST['name'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $conf_password = $_POST['conf_password'];

        $hash_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "insert into `users` (name, username, password, email, role) values ('$name', '$username', '$hash_password', '$email', 'Student')";

        if($password === $conf_password && mysqli_query($conn, $sql)){

            echo "<script> alert('User added successfully!') </script>";

        }

        else{

            echo "<script> alert('Confirm the password!') </script>";

        }
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign up</title>
</head>
<body>

    <div class="header">
        <div class="logo">
            <h2>Dor</h2>
            <p><sup>My</sup></p>
            <h2>Tory</h2>
        </div>
    </div>

    <div class="form">
        <div class="container">
            <div class="title">Registration</div>
                <form action="#" method="POST">
                    <div class="user-details">
                        <div class="input-box">
                            <span class="details">Name</span>
                            <input type="text" name="name" placeholder="Your name" required>

                        </div>

                        <div class="input-box">
                            <span class="details">Username</span>
                            <input type="text" name="username" placeholder="Username" required>
                            
                        </div>

                        <div class="input-box">
                            <span class="details">Email</span>
                            <input type="text" name="email" placeholder="Email" required>
                            
                        </div>

                        <div class="input-box">
                            <span class="details">Password</span>
                            <input type="password" name="password" placeholder="Password" required>
                            
                        </div>

                        <div class="input-box">
                            <span class="details">Confirm Password</span>
                            <input type="password" name="conf_password" placeholder="Confirm your Password" required>
                            
                        </div>
                    </div>

                    <div class="submit-button">
                        <input type="submit" name="submit" value="Register">
                    </div>

                    <div class="submit-button">
                        <input type="reset" value="Reset">
                    </div>

                    <a href="login.php"> I already have an account</a>
                </form>
        </div>
    </div>

    <div class="footer">
        <label class="copyright">&copy; DorMyTory</>
    </div>
    

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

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

        .header{
            display: flex;
            justify-content: center;
            height: 90px;
            background: #ffedbf;
            border: 8px solid #9b2948;
            border-radius: 25px;
            margin-bottom: 10px;
        }


        .header .logo{
            display: flex;
            align-items: center;
        }

        .header .logo{
            display: flex;
            align-items: center;
            border: 4px solid #9b2948;
            margin: 10px;
            padding: 10px;
            border-radius: 25px;
            background: #fff;
        }

        .header .logo h1{
            letter-spacing: 6px;
            font-weight: 600;
        }

        .header .logo p{
            font-size: 25px;
            font-weight: 600;
            color: #9b2948;
        }

        .footer{
            display: flex;
            justify-content: center;
            align-items: center;
            height: 90px;
            background: #ffedbf;
            border: 8px solid #9b2948;
            border-radius: 25px;
            margin-top: 10px;
        }

        .copyright{
            font-weight: 600;
            font-size: 13px;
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
    </style>
</body>
</html>
