<?php

error_reporting(0);

session_start();

include "../connect.php";

$username = $_SESSION['username'];

if(isset($username)){
    $sql2 = "select * from com where username='$username'";
    $resul = mysqli_query($connect,$sql2);
    $fetc = mysqli_fetch_assoc($resul);
}
else{
    header("location:../login/login.php");
    exit();
}


if(isset($_GET['value'])){
    $value = $_GET['value'];

    $sql1="select * from product where sno='$value'";
    $result = mysqli_query($connect,$sql1);
    $fetch = mysqli_fetch_assoc($result);
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['username'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $usnum = $_SESSION['sno'];
    
    $main = "insert into orders(named,mobile,address,pr_id,ur_id) values 
    ('$name','$mobile','$address',$value,$usnum);";
    $query = mysqli_query($connect,$main);
    if($query){
        echo "<div class='confirm'>
        <div class='circle3'>
        <div class='circle2'>
        <div class='circle1'>
        <div class='conname'>Order Successful</div>
        </div>
        </div>
        </div>
        <a href='../home/maya.php' class='homie'>Home</a>
        </div>";
    }
    else{
        echo "something went wrong";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maya Shop</title>
    <link rel="stylesheet" href="buy.css">
    <link rel="shortcut icon" href="../favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <div class="searchdiv">
        <div class="name"><a href="../index.php">Maya Shop</a></div>
    </div>
    <?php

   echo "<div class='main'>
        <form action='/commerce/buy/buy.php?value={$value}' method='post'>
            <div class='bname'>Buy</div>
            <div class='prname'>{$fetch['product']}
            </div>
            <div class='box'>
                <div class='username'>
                <label for='username' class='user'>Name</label>
                <input type='text' name='username' value='{$username}' minlength='4' class='input' maxlength='50' required>
            </div>
                <div class='username'>
                <label for='mobile' class='user'>Mobile</label>
                <input type='text' name='mobile' value='{$fetc['mobile']}' minlength='10' maxlength='10' class='input mob' required>
            </div>
                <div class='username'>
                <label for='address' class='user'>Address</label>
                <textarea name='address' minlength='8' max-length='100' required></textarea>
            </div>
            <div class='price'><p>Price:</p><p><font color='green'>{$fetch['price']}</font></p></div>
                <button class='btn'>Place Order</button>
            </div>
        </form>
    </div>";

?>


    <div class="footer">
        <div class="social">
            <div class="hum">
                <div class="what"><i class="fa-brands fa-whatsapp lio"></i>
                    <p>Whatsapp</p>
                </div>
                <div class="what"><i class="fa-brands fa-facebook lio"></i>
                    <p>Facebook</p>
                </div>
                <div class="what"><i class="fa-brands fa-instagram lio"></i>
                    <p>Instagram</p>
                </div>
                <div class="what"><i class="fa-regular fa-envelope lio"></i>
                    <p>abc@gmail.com</p>
                </div>
            </div>
        </div>
        <div class="link">© 2026 | Maya shop</div>
    </div>
    <script src="buy.js"></script>
</body>

</html>