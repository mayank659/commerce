<?php
session_start();

include "../connect.php";
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $check = "select * from com where username='$username'";
    $result = mysqli_query($connect,$check);
    $fetch = mysqli_fetch_assoc($result);
    if($fetch && password_verify($password, $fetch["pass"])){
        $_SESSION['username']=$fetch['username'];
        $_SESSION['sno'] = $fetch['sno'];
        header( 'location:../index.php');
        exit();
    }
    else{
        echo "<div class='otey'>Please enter valid details</div>";
    }

}




?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="blue">
    <title>Document</title>
    <link rel="stylesheet" href="login.css">
    <link rel="shortcut icon" href="../favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <div class="main">
        <form action="/commerce/login/login.php" method="post">
            <div class="login">Login</div>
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
            </div>
            <div class="button">
                <button class="btn" title="Login">Login</button>
                <p>Don't have an account? <a href="../sign.php">Sign up</a></p>
            </div>
        </form>
    </div>
</body>
<script src="login.js"></script>

</html>