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
    <form method="post" class="edit" action="index.php?controller=admin&action=edit">
        <h2>Edit Categories</h2>
        <input readonly type="text" name="category_id" value="<?php echo $id_cate; ?>" ><br>
        <input type="text" name="category_name" value="<?php echo $editcates['category_name']; ?>"><br>
        <textarea name="category_description" rows="10"><?php echo $editcates['category_description'] ?></textarea><br>
        <button name="edit_cate" type="submit">EDIT</button>
    </form>
    </div>
    <?php include('../app/views/admin/layout/footer.php'); ?>
</body>
</html>