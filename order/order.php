<?php
session_start();
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

include '../connect.php';


$username = $_SESSION['username'];
$sno = $_SESSION['sno'];

if(isset($_GET['name'])){
    $name = $_GET['name'];
    $sql="delete from orders where oid='$name'"; 
    $last = mysqli_query($connect,$sql);
}

if(!isset($username)){ 
    header("location:../login/login.php");
    exit();
}

$query="SELECT * 
FROM orders
JOIN product ON orders.pr_id = product.sno
WHERE orders.ur_id = '$sno'";
$result = mysqli_query($connect,$query);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maya Shop</title>
    <link rel="stylesheet" href="../home/maya.css">
    <link rel="stylesheet" href="order.css">
    <link rel="shortcut icon" href="../favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
            integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
            crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <div class="main">
        <div class="name"><a href="../home/maya.php">Maya Shop</a></div>
        <div class="menu">
            <div class="cross">
                <div class="cross1"></div>
                <div class="cross1"></div>
            </div>
            <ul>
                <a href="../index.php"><li>Home</li></a>
                <li>About</li>
                <?php
                if(!isset($_SESSION['username'])){
                    echo '<a href="../login/login.php"><li>Login</li></a>';
                }
                ?> 
                <a href="order.php"><li>Order</li></a>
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


<div class="mai">
    <?php
        while($fetch = mysqli_fetch_assoc($result)){
            echo "<div class='order' data-name='{$fetch['sno']}'>
    <div class='up'> <div class='img'><img src='../product/{$fetch['image']}' alt='{$fetch['product']}' class='img1'></div>
    <div class='inf'>
        <div class='oname'>{$fetch['product']}</div>
        <div class='pric'>Price:&nbsp;<font color='red'>{$fetch['price']}</font></div>
        <div class='rat'>Rate:&nbsp;<font color='green'>{$fetch['rate']}</font></div>
</div>
</div>
<div class='mid'>
<div class='uname'>Name:{$fetch['named']}</div>
<div class='mob'>Mobile:{$fetch['mobile']}</div>
</div>
<div class='down'>
    <div class='status'>Status:&nbsp;<font color='blue'>{$fetch['stat']}</font></div>
    <div class='cancel'><a href='order.php?name={$fetch['oid']}'><button class='can'>Cancel Order</button></a></div>
</div>   

</div>";
        }
        

    ?>

</div>

<p>Nothing here..</p>
    <script src="order.js"></script>
</body>
</html>