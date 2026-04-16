<?php

error_reporting(0);

include "connect.php";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username=$_POST['username'];
    $password=password_hash($_POST['password'],PASSWORD_BCRYPT);
    $mobile=$_POST['mobile'];
    $check="select * from com where username='$username'";
    $result = mysqli_query($connect,$check);
    if(mysqli_num_rows($result)>0){
            echo "<div class='otey'>Already username exist</div>";
    }
    else{
        $insert="insert into com(username,pass,mobile) values ('$username','$password','$mobile')";
        $final=mysqli_query($connect,$insert);
        if($final){
            header('location:login/login.php');
            exit();
        }
        else{
            echo "<div class='otey'>There was a problem</div>";
        }
    }
};


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="blue">
    <title>Document</title>
    <link rel="stylesheet" href="login/login.css">
    <link rel="shortcut icon" href="favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <p class="mobile">Please enter valid mobile number</p>
    <div class="main">
        <form action="/commerce/sign.php" method="post">
            <div class="login">Sign Up</div>
            <div class="info">
                <div class="username">

                    <input type="text" class="input" name="username" id="user" minlength="4" maxlength="25" required>
                    <label for="username" class="user">Username</label>
                </div>
                <div class="password">
                    
                    <div class="pass">
                        <input type="password" name="password" id="pass" class="input" minlength="8" maxlength="15"
                        required>
                        <label for="password" class="user pre">Password</label>
                            <i class="fa-solid fa-eye-slash" title="show password"></i>
                    </div>
                </div>
                 <div class="username">

                    <input type="tel" class="input mob" name="mobile" minlength="10" maxlength="10" required>
                    <label for="username" class="user">Mobile</label>
                </div>
            </div>
            <div class="button">
                <button class="btn" title="Sign Up">Sign Up</button>
                <p>Already have an account? <a href="login/login.php">Login</a></p>
            </div>
        </form>
    </div>
</body>
<script src="login/login.js"></script>

</html>