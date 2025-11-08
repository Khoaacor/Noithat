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
<div class="top"></div>
    <?php include('../app/views/admin/layout/header.php'); ?>
    <div class="dashboard">
    <nav>
    <div class="info">
    <h3><b>Pages</b> <a href="">/ Categories</a></h3>
    <h2>Categories</h2>
    </div>
    <div class="search">
        <input type="text" placeholder="Type here...">
    </div>
    </nav>
    <form class="add" method="POST" action="index.php?controller=admin&action=add">
        <h2>Add Categories</h2>
        <input type="text"  name="category_id" readonly  placeholder=""><br>
        <input type="text" required name="category_name" placeholder="Name..."><br>
        <textarea rows="10" required name="category_description" placeholder="Description..."></textarea><br>
        <button name="add_cate" type="submit">Add</button>
    </form>
    </div>
    <?php include('../app/views/admin/layout/footer.php'); ?>

</body>
</html>