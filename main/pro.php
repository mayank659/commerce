<?php
session_start();

include "../connect.php";
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maya Shop</title>
    <link rel="stylesheet" href="pro.css">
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
    
    if(isset($_GET['name'])){
    $sno = $_GET['name'];
    $sql = "select * from product where sno='$sno'";
    $query= mysqli_query($connect,$sql);
    $fetch = mysqli_fetch_assoc($query);

        echo " <div class='main'>
        <div class='image'><img src='../product/{$fetch['image']}' alt='{$fetch['product']}' class='img' id='zoomImg'></div>
        <div class='info'><div class='prname'>{$fetch['product']}</div>
    <div class='price'>Price:<font color='green'>&nbsp;{$fetch['price']}</font></div>
    <div class='cash'><img src='cod.png' alt='Cash on delivery' height='80'> Cash on delivery Available</div>
       <div class='rate'>Rating:<font color='blue'>&nbsp;{$fetch['rate']}</font></div>
       <div class='verify'>Verified<i class='fa-solid fa-user-check'></i></div>
       <div class='buy'><button class='btnbuy' data-name='{$sno}'>Buy Now</button></div>
    </div>
    </div>";
   
}

?>
  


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

    <script src="pro.js"></script>
</body>

</html>