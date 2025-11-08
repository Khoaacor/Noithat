<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=0, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="../public/assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <title>HOME - SHOP KHOAACOR</title>
</head>
<body>
    <header class="header" id="header" style="position:sticky; top: 0; left: 0; width: 100%; background: white; z-index: 1000; box-shadow: 0 8px 20px 0 rgba(0, 0, 0, 0.1);">   
        <div class="logo">
            <h2><a style="color:black; text-decoration: none;" href="index.php?controller=home&action=home" target="_parent">Khoaacor.</a></h2>
        </div>
        <div class="menu">
            <ul>
                <li><a href="index.php?controller=home&action=home" target="_parent">HOME</a></li>
                <li><a href="index.php?controller=home&action=about" target="_parent">ABOUT</a></li>
                <li><a href="index.php?controller=product&action=store" target="_parent">STORE</a></li>
                <li><a href="index.php?controller=bill&action=home">BILLS</a></li>
                <li><a href="index.php?controller=home&action=contact" target="_parent">CONTACT US</a></li>
            </ul>
        </div>
        <div class="icon">
            <style>
                .icon ul li{
                    position:relative;
                }
                .icon ul li ul{
                    display:none;
                    position:absolute;
                    background-color: white;
                    width:100px;
                    height:90px;
                    text-align: center;
                    line-height: 40px;
                    box-shadow: 0 0px 3px gray;
                    border-radius: 3px;
                    align-content: center;
                }
                .icon ul li ul li a{
                    color:black;
                }
                .icon ul li ul li:hover a{
                    border-bottom: 3px solid gray;
                    color:gray;
                }
                .icon ul li:hover ul{
                    display:block;
                }
                .srea12{
                    position:relative;
                }
                .srea12 input{
                    width:200px;
                    height:35px;
                    right:-10px;
                    top:-4px;
                    border-radius: 100px;
                    border:2px solid #aeaeae;
                    position:absolute;
                    padding-left: 15px;
                }
                .srea12 input:focus{
                    border:2px solid black;
                }
            </style>
            <ul style="align-items: center;">
                <li><a><form class="srea12" action="index.php?controller=product&action=search" method="POST"><input type="text" name="name" placeholder="Search items ..."> <button type="submit" name="search"><i class='bx bx-search'></i></button></form></a></li>
                <li><a href="index.php?controller=wishlist&action=wishlist" target="_parent"><i class='bx bx-heart'></i></a></li>
                <li><a href="index.php?controller=cart&action=index" target="_parent"><i class='bx bx-shopping-bag'></i><b></b></a></li>
                <li><?php if(isset($_SESSION['user'])){ ?><a style="display:flex; align-items:center; gap:10px;"><img style=" cursor:pointer; border:1px solid #aeaeae; border-radius:50%; width:40px; height:40px;" src="../public/assets/images/product-2.webp"><?php echo $_SESSION['user']['firstname'] . ' ' .$_SESSION['user']['lastname']; ?></a>
                    <ul>
                        <li><a style=" text-decoration:none;" href="index.php?controller=user&action=profile">Profile</a></li>
                        <li><a style=" text-decoration:none;" href="index.php?controller=user&action=logout">Logout</a></li>
                    </ul>
                <?php } else { ?>
                    <a href="index.php?controller=user&action=loginForm" target="_parent"><i class='bx bx-user'></i></a>
                <?php } ?>
                </li>
            </ul>
        </div>
    </header>
    <script src="http://localhost/shop_mvc/public/assets/js/js.js">
        window.addEventListener("scroll", function() {
    var header = document.querySelector(".header");
    if (window.scrollY > 50) { 
        header.classList.add("small");
    } else {
        header.classList.remove("small");
    }
});

    </script>
</body>
</html>
