<?php if(empty($_SESSION['user'])){
 header("Location:index.php?controller=user&action=loginForm");
 exit();   
}?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=0, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="image/png" href="../public/assets/images/LOGO.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <link href="https://db.onlinewebfonts.com/c/8c0127fd290ecf195c4400c8cf6ea996?family=URW+Abbey+W01+Regular" rel="stylesheet">
    <title>BILLS - SHOP KHOAACOR</title>
</head>
<body>
<?php include "../app/views/layout/header.php"; ?>
    <div class="about">
        <img src="https://htmldemo.net/urdan/urdan/assets/images/banner/breadcrumb-1.png">
        <div>
            <h1>Bills</h1>
            <h3><a href="index.html" target="_parent">Home</a> > <a href="about.html" target="_parent">Bills</a></h3>
        </div>
        <img src="https://htmldemo.net/urdan/urdan/assets/images/banner/breadcrumb-2.png">
    </div>
    <div class="bills">
        <?php if(isset($bills)): ?>
        <h2>BILLS</h2>
        <table>
            <tr>
                <th></th>
                <th>ITEMS</th>
                <th>PAYMENT</th>
                <th>TOTAL</th>
                <th>NOTES</th>
                <th>STATUS</th>
                <th>CREATED</th>
                <th></th>
            </tr>
            <?php if(isset($bills)){ $stt = 0; foreach($bills as $bill): $stt++; ?>
            <tr>
                <td><?php echo $bill['ID_hd']; ?></td>
                <td><?php echo $stt; ?></td>
                <td><?php echo $bill['payment_method']; ?></td>
                <td><?php echo $bill['total']; ?><sup>đ</sup></td>
                <td><?php echo $bill['notes']; ?></td>
                <td style="width:320px;"><em style="background-image: <?php echo ($bill['status'] == 'Processing orders !') ? 'linear-gradient(310deg, #627594, #a8b8d8);' : (in_array($bill['status'], ['Order confirmed', 'The seller is preparing the goods', 'Arrived in your area and will be delivered within the next 24 hours !']) ? 'linear-gradient(310deg, #d72525, #c28484);' : 'linear-gradient(310deg, #2dce89, #2dcecc);'); ?>"><?php echo $bill['status']; ?></em></td>                
                <td><?php echo date('H:m:s d/m/Y', strtotime($bill['created_at'])); ?></td>
                <td><a href="index.php?controller=bill&action=billdetail&id=<?php echo $bill['ID_hd'] ?>">Views</a></td>
            </tr>
            <?php endforeach; } ?>
        </table>
        <?php else: ?>
            <table>
                <tr>
                    <th>Not Found !</th>
                </tr>
            </table>
            <?php endif; ?>
    </div>
    <?php include "../app/views/layout/footer.php"; ?>
</body>
</html>