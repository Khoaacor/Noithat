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
    <div class="categories">
        <div class="adds">
        <h2>Categories</h2>
        <a href="index.php?controller=admin&action=add&name=cate">Add</a>
        </div>
        <table>
            <tr>
                <th></th>
                <th>NAME</th>
                <th>DESCRIPTION</th>
                <th>ITEMS</th>
                <th></th>
            </tr>
            <?php foreach($categories as $categoris):?>
            <tr>
                <td><a onclick="return confirm('Bạn muốn xóa đúng không ?')" href="index.php?controller=admin&action=delete&id_cate=<?php echo $categoris['category_id'] ?>">Delete</a></td>
                <td><?php echo $categoris['category_name'] ?></td>
                <td style="width:410px;"><?php $desc = $categoris['category_description']; echo (strlen($desc) > 100)
                ? substr($desc, 0, 100) . '... <a href="#">Xem thêm</a>' : $desc;?></td>
                <td style="text-align:left;"><?php echo $categoris['product_count']; ?></td>
                <td><a href="index.php?controller=admin&action=edit&id_cate=<?php echo $categoris['category_id']; ?>">Edit</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    </div>
    <?php include('../app/views/admin/layout/footer.php'); ?>
</body>
</html>