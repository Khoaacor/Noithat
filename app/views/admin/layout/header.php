<?php 
if (!isset($_SESSION['user']) || !isset($_SESSION['user']['role']) || $_SESSION['user']['role'] === 'customer') {
    header("Location: index.php?controller=home&action=home");
    exit();
}
9?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=0, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="image/png" href="../public/assets/images/LOGO.png">
    <link rel="stylesheet" href="http://localhost/shop_mvc/public/assets/css/admin.css?v=<?php echo time(); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <title>HOME - SHOP KHOAACOR</title>
</head>
<body>
    <aside>
        <?php if(isset($_SESSION['user'])){ $user = $_SESSION['user']; ?>
        <img src="../public/assets/images/<?php echo $user['image'];  ?> ">
        <h2><?php echo $user['firstname'] . ' ' .$user['lastname'] ;?></h2>
        <?php } ?>
        <hr>
        <ul id="menu">
            <li><i class='bx bx-desktop'></i> <a href="index.php?controller=admin&action=home">Dashboard</a></li>
            <li><i class='bx bxs-user'></i> <a href="index.php?controller=admin&action=user">Admins/Users</a></li>
            <li><i class='bx bx-category' ></i> <a href="index.php?controller=admin&action=categories">Categories</a></li>
            <li><i class='bx bx-hotel'></i> <a href="index.php?controller=admin&action=products">Products</a></li>
            <li><i class='bx bx-cart-alt' ></i> <a href="index.php?controller=admin&action=bills">Bills</a></li>
            <li><i class='bx bx-chat'></i> <a href="index.php?controller=admin&action=comments">Comments</a></li>
        </ul>
        <h5>ACCOUNT PAGES</h5>
        <ul id="menu">
            <li><i class='bx bx-user-circle' ></i> <a href="index.php?controller=admin&action=profile">Profile</a></li>
            <li><i class='bx bx-chat'></i> <a href="index.php?controller=admin&action=report">Report</a></li>
            <li><i class='bx bx-log-out bx-rotate-180' ></i> <a href="index.php?controller=user&action=logout">Logout</a></li>
        </ul>
        <div> 
        <hr>
        <img src="../public/assets/images/LOGO.png">
        </div>
    </aside>
    <script src="http://localhost/shop_mvc/public/assets/js/admin.js"></script> 
</body>
</html>