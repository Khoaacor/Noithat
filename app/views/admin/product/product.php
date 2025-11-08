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
    <h3><b>Pages</b> <a href="">/ Products</a></h3>
    <h2>Products</h2>
    </div>
    <div class="search">
        <input type="text" placeholder="Type here...">
    </div>
    </nav>
    <div class="product">
    <div class="adds">
    <h2>Products</h2>
    <a href="index.php?controller=admin&action=add&name=pro">Add</a>
    </div>
        <table>
            <tr>
                <th></th>
                <th></th>
                <th>NAME</th>
                <th>PRICE</th>
                <th>DESCRIPTION</th>
                <th>STOCK</th>
                <th></th>
            </tr>
            <?php foreach($products as $product): ?>
            <tr>
                <td><a onclick="return confirm('Bạn muốn xóa đúng không ?')" href="index.php?controller=admin&action=delete&id_pro=<?php echo $product['id']; ?>">Delete</a></td>
                <td><img src="../public/assets/images/<?php echo $product['image'] ?>"></td>
                <td style="width:200px;"><?php echo $product['name'] ?></td>
                <td><?php echo number_format($product['price'], 3, '.', '.') ?><sup>đ</sup></td>
                <td style="width:350px;"><?php $desc = $product['description']; echo (strlen($desc) > 100)
                ? substr($desc, 0, 100) . '... <a href="#">Xem thêm</a>' : $desc;?></td>
                <td><?php echo $product['category_name'] ?></td>
                <td><em style="background-image:<?php if($product['stock'] == 'In stock'){ echo 'linear-gradient(310deg, #2dce89, #2dcecc);'; } else { echo 'linear-gradient(310deg, #d72525, #c28484)'; }?>;"><?php echo $product['stock'] ?></em></td>
                <td><a href="index.php?controller=admin&action=edit&id_pro=<?php echo $product['id'] ?>">Edit</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    </div>
    <?php include('../app/views/admin/layout/footer.php'); ?>
</body>
</html>