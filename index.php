<?php
session_start();
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

include 'connect.php';


$sql="select username from com";
$query=mysqli_query($connect,$sql);
$fetch = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maya Shop</title>
    <link rel="stylesheet" href="home/maya.css">
    <link rel="shortcut icon" href="favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
            integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
            crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <!-- navbar -->
    <div class="main">
        <div class="name">Maya Shop</div>
        <div class="menu">
            <div class="cross">
                <div class="cross1"></div>
                <div class="cross1"></div>
            </div>
            <ul>
                <a href="index.php"><li>Home</li></a>
                <li>About</li>
                <?php
                if(!isset($_SESSION['username'])){
                    echo '<a href="login/login.php"><li>Login</li></a>';
                }
                ?> 
                <a href="order/order.php"><li>Order</li></a>
            </ul>
        </div>
        <div class="dot">
            <div class="line"></div>
            <div class="line"></div>
            <div class="line"></div>
        </div>
    </div>
    <div class="searchdiv">
       <div class="hu">
            <input type="text" class="text" placeholder="Search" id="search">
            <i class="fa-solid fa-magnifying-glass"></i>
        </div>
    </div>
    <!-- navbar end -->

    <!-- Mens section -->
    <div class="mens">Mens</div>
    <div class="menpd">
        <div class="menpd1 product" id="menshoe" data-name="Shoes"></div>
        <div class="menpd1 product" data-name="Watches"></div>
        <div class="menpd1 product" data-name="Shirts"></div>
        <div class="menpd1 product" data-name="Jeans"></div>
        <div class="menpd1 product" data-name="Skincare"></div>
        <div class="menpd1 product" data-name="Perfumes"></div>
        <div class="menpd1 product" data-name="Razors"></div>
        <div class="menpd1 product" data-name="Glasses"></div>
    </div>
    <div class="nothing">nothing more here..</div>
    <!--  Mens section end -->

    <!-- women section -->
    <div class="women">Womens</div>

    <div class="womenpd">
        <div class="womenpd1 product" data-name="Jewellery"></div>
        <div class="womenpd1 product" data-name="Suit"></div>
        <div class="womenpd1 product" data-name="Bags"></div>
        <div class="womenpd1 product" data-name="Skincare"></div>
        <div class="womenpd1 product" data-name="Kitchen"></div>
        <div class="womenpd1 product" data-name="Glasses"></div>
        <div class="womenpd1 product" data-name="Lehengas"></div>
        <div class="womenpd1 product" data-name="Sarees"></div>
    </div>
    <div class="nothing">nothing more here..</div>
    
  <div class="footer">
        <div class="social">
            <div class="hum">
             <div class="what"><i class="fa-brands fa-whatsapp lio"></i><p>Whatsapp</p></div>
            <div class="what"><i class="fa-brands fa-facebook lio"></i><p>Facebook</p></div>
            <div class="what"><i class="fa-brands fa-instagram lio"></i><p>Instagram</p></div>
            <div class="what"><i class="fa-regular fa-envelope lio"></i><p>abc@gmail.com</p></div>
        </div>
           
        </div>
        <div class="link">© 2026 | Maya shop</div>
    </div>

    <script src="maya.js"></script>
</body>

</html>