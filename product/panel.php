<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maya shop</title>
    <link rel="stylesheet" href="panel.css">
    <link rel="shortcut icon" href="../favicon.png" type="image/x-icon">
    <var>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
            integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
            crossorigin="anonymous" referrerpolicy="no-referrer" />
    </var>
</head>

<body>
    <div class="searchdiv">
        <div class="name"><a href="../index.php">Maya Shop</a></div>
        <div class="hu">
            <input type="text" class="text" placeholder="Search" id="search">
            <i class="fa-solid fa-magnifying-glass"></i>
        </div>
    </div>
    <div class="main">
    <?php
        session_start();
        
        include "../connect.php";

        if(isset($_GET['name'])){
            $name = $_GET['name'];
            
            $sql="select *,product.sno As pid from product join category on product.catid=category.sno where category.cat='$name'";
            $result = mysqli_query($connect,$sql);
            while($hlo = mysqli_fetch_assoc($result)){
                echo "<div class='content' data-name='{$hlo['pid']}'>
        <div class='box'>
            <div class='image'><img src='{$hlo['image']}' alt='{$hlo['product']}' class='img'></div>
            <div class='info'>";

             echo   "<div class='txt'>{$hlo['product']}</div>";

         echo  "<div class='txt'>Price:<font color='red'>&nbsp;{$hlo['price']}</font></div>
                <div class='txt'>Rating:&nbsp;<font color='green'>{$hlo['rate']}</font></div>
            </div>
        </div>
    </div>";
            }
        }
    ?></div>
        <div class="nothing">No more products</div>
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
    <script src="panel.js"></script>
</body>

</html>