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
    <h3><b>Pages</b> <a href="">/ Bills</a></h3>
    <h2>Bilss</h2>
    </div>
    <div class="search">
        <input type="text" placeholder="Type here...">
    </div>
    </nav>
    <div class="bill">
    <h2>Bills</h2>
        <table>
            <tr>
                <th></th>
                <th>ID</th>
                <th>NAME</th>
                <th>TOTAL</th>
                <th>PAY</th>
                <th>STATUS</th>
                <th>CREATED</th>
                <th></th>
            </tr>
            <?php  foreach($bills as $bill): $fullname = $bill['firstname'] .' '.$bill['lastname']; ?>
            <tr>
                <td><a style="margin-left:10px;" href="index.php?controller=admin&action=ed-user&id=<?php echo $bill['ID_hd'] ?>">Edit</a> <?php if($bill['status'] === 'Cancel order !'){ ?><a href="" style="margin-left:10px;">Delete</a> <?php }; ?></td>
                <td><?php echo $bill['ID_hd'] ?></td>
                <td><?php echo $fullname ?></td>
                <td><?php echo number_format($bill['total'], 3, '.' , '.') ?><sup>đ</sup></td>
                <td><?php echo $bill['payment_method'] ?></td>
                <td><em style="background-image: <?php echo ($bill['status'] == 'Processing orders !') ? 'linear-gradient(310deg, #627594, #a8b8d8);' : (in_array($bill['status'], ['Order confirmed', 'The seller is preparing the goods','Cancel order !', 'Arrived in your area and will be delivered within the next 24 hours !']) ? 'linear-gradient(310deg, #d72525, #c28484);' : 'linear-gradient(310deg, #2dce89, #2dcecc);'); ?>"><?php echo $bill['status']; ?></em></td>                
                <td><?php echo date('H:m:s d/m/Y', strtotime($bill['created_at'])); ?></td>
                <td><a href="index.php?controller=admin&action=billdetail&id=<?php echo $bill['ID_hd'] ?>">Views</a></td>
            </tr>
            <?php endforeach;  ?>
        </table>
    </div>
    </div>
    <?php include('../app/views/admin/layout/footer.php'); ?>
</body>
</html>