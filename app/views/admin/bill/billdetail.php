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
    <h2>Bills</h2>
    </div>
    <div class="search">
        <input type="text" placeholder="Type here...">
    </div>
    <?php
    $firstRow = $billdetails[0];
    $fullname = $firstRow['firstname'] . ' ' . $firstRow['lastname'];
    $address = $firstRow['address'] . ', ' . $firstRow['state'] . ', ' . $firstRow['city'] . ', '. $firstRow['country'];  
    ?>
    </nav>
    <div class="billdetails">
    <?php if (!empty($billdetails)): ?>
    <h2 >Bill Detail</h2>
    <div class="infosid">
        <div class="idhd">
            <h3>Bill: <b><?php echo $ID_hd; ?></b></h3>
            <em style="background-image: <?php echo ($firstRow['status'] == 'Processing orders !') ? 'linear-gradient(310deg, #627594, #a8b8d8);' : (in_array($firstRow['status'], ['Order confirmed', 'The seller is preparing the goods','Cancel order !', 'Arrived in your area and will be delivered within the next 24 hours !']) ? 'linear-gradient(310deg, #d72525, #c28484);' : 'linear-gradient(310deg, #2dce89, #2dcecc);'); ?>"><?php echo $firstRow['status']; ?></em>
            <h4><?php echo date('H:i  d/m/Y',  strtotime($firstRow['created_at'])) ?> | Consulting Staff: Nguyen Nhat Khoa</h4>
        </div>
        <div class="idhd1">
            <?php foreach($billdetails as $as): ?>
            <h4><em>*</em> <b>Notes: </b> <?php echo $as['notes'] ?></h4>
            <?php endforeach; ?>
        </div>
        <div class="chia2">
        <div class="infouser">
            <h3>Customer</h3>
            <h4><em><?php echo $users['firstname'] . ' ' .$users['lastname']  ?></em></h4>
            <h4><?php echo isset($users['phone']) ? $users['phone'] : '0328571784'; ?></h4>
            <h4><?php echo $users['email'] ?></h4>
        </div>
        <div class="info9">
            <h3>Consignee</h3>
            <h4><em><?php echo $fullname; ?></em></h4>
            <h4><?php echo $firstRow['phone']; ?></h4>
            <h4 style="padding-bottom:5px;"><?php echo $address; ?></h4>
        </div>
        </div>
        <div class="items">
        <table>
            <tr>
                <th>PRODUCT</th>
                <th>QUANTITY</th>
                <th>PRICE</th>
                <th>TOTAL</th>
            </tr>
            <?php $stt = 0; $sale = 11; $vat = 0; $points = 0; $total = 0; $discount = 0; $subtotal = 0; foreach($billdetails as $billdetail): $stt++; $subtotal = $billdetail['product_quantity'] * $billdetail['product_price']; $total = $subtotal - $sale + + $billdetail['shipping']; $discount = $points; $vat = $total * 0.1 ; ?>
            <tr>
                <td><?php echo $billdetail['product_name'] ?></td>
                <td><?php echo $billdetail['product_quantity'] ?></td>
                <td><?php echo $billdetail['product_price'] ?></td>
                <td><?php echo number_format($subtotal, 3, '.' , '.'); ?><sup>đ</sup></td>
            </tr>
            <?php endforeach; $sale = 11; ?>
        </table>
        </div>
    </div>
    <div class="payment">
        <div class="payments">
        <h3>Payment method: <b><?php echo $billdetail['payment_method'] ?></b></h3>
            <p>Bank Name: <b>BIDV</b></p>
            <p>Name: <b>Nguyen Nhat Khoa</b></p>
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/d/d0/QR_code_for_mobile_English_Wikipedia.svg/1200px-QR_code_for_mobile_English_Wikipedia.svg.png">
            <p style="margin-bottom:10px;">Acoount Number: <b>1234567890</b></p>
        </div>
        <div class="total">
            <div style="margin-top:10px;">
            <h3>Subtotal</h3>
            <h4><?php echo number_format($subtotal, 3, '.', '.'); ?> <sup>đ</sup></h4>
            </div>
            <div>
            <h3>Sale</h3>
            <h4>-<?php echo number_format($sale, 3, '.', '.'); ?> <sup>đ</sup></h4>
            </div>
            <div>
            <h3>Shipping Fee</h3>
            <h4><?php echo $billdetail['shipping'] ?> <sup>đ</sup></h4>
            </div>
            <div>
            <h3>Discount Code</h3>
            <h4><?php echo $discount; ?> <sup>đ</sup></h4>
            </div>
            <div>
            <h3>Total</h3>
            <h4><?php echo number_format($total, 3, '.', '.'); ?> <sup>đ</sup></h4>
            </div>
            <div>
            <h3>VAT (10%)</h3>
            <h4><?php echo number_format($vat, 3, '.', '.'); ?> <sup>đ</sup></h4>
            </div>
            <div>
                <h3>Use Points <em>0 MAI</em></h3>
                <h4><?php echo $points; ?> <sup>đ</sup></h4>
            </div>
            <div>
                <h3>Need payment</h3>
                <h4><?php $Total = $vat + $total; echo number_format($Total, 3, '.' ,'.'); ?> <sup>đ</sup></h4>
            </div>
            <div>
                <h3>(<?php echo $stt; ?> items)</h3>
                <h4>(VAT)</h4>
            </div>
        </div>
        <button>Edit</button>
    </div>
    <?php else: ?>
        <h3 class="notfound">Invoice information not found.</h3>
    <?php endif; ?>
    </div>
    </div>
</body>
</html>