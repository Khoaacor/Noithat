<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=0, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="image/png" href="../public/image/LOGO.png">
    <link rel="stylesheet" href="http://localhost/shop_mvc/public/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <title>LOGIN - REGISTER - SHOP KHOAACOR</title>
    <style>
    .login div form .chia2 a{
        text-decoration: none;
        color:black;
    }
    </style>
</head>
<body>
<?php include( '../app/views/layout/header.php'); ?>
    <div class="login">
    <ul>
        <li id="login" class="active2">Login</li>|
        <li id="register">Register</li>
    </ul>
    <div id="login-box" class="show">
        <form method="Post" action="index.php?controller=user&action=login">
            <input placeholder="Email" name="email" type="email">
            <input placeholder="Password" name="password" type="password">
            <div class="chia2">
                <div style="align-content: center;">
                    <input type="checkbox"> <b style="vertical-align:top;">Remember me</b>
                </div>
                <a href="">Forget Password ?</a>
            </div>
            <button type="submit">LOGIN</button>
        </form>
    </div>
    <div id="register-box">
        <form method="Post" action="index.php?controller=user&action=register">
            <input name="email" placeholder="Email" type="email">
            <input name="firstname" placeholder="First name" type="text">
            <input name="lastname" placeholder="Last name" type="text">
            <input name="password" placeholder="Password" type="password"><br>
            <button type="submit">REGISTER</button>
        </form>
    </div>
</div>
<script src="http://localhost/shop_mvc/public/assets/js/js.js"></script>
</body>
</html>