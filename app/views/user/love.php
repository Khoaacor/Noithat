<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=0, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="image/png" href="../public/image/LOGO.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <title>WISHLIST - SHOP KHOAACOR</title>
</head>
<body>
<?php include "../app/views/layout/header.php";?>
    <div class="about">
        <img src="https://htmldemo.net/urdan/urdan/assets/images/banner/breadcrumb-1.png">
        <div>
            <h1>Wishlist</h1>
            <h3><a href="index.html" target="_parent">Home</a> > <a href="about.html" target="_parent">Wishlist</a></h3>
        </div>
        <img src="https://htmldemo.net/urdan/urdan/assets/images/banner/breadcrumb-2.png">
    </div>
    <div class="wishlist">
        <table>
            <tr>
                <th></th>
                <th></th>
                <th>PRODUCT</th>
                <th>PRICE</th>
                <th>STOCK STATUS</th>
                <th></th>
            </tr>
            <?php if(!empty($wishlists)): ?>
            <?php foreach ($wishlists as $wishlist): ?>
            <tr>
                <td><a class="xoa" href="index.php?controller=wishlist&action=remove&product_id=<?php echo $wishlist['id'] ?>"><i class='bx bx-x'></i></a></td>
                <td><img src="../public/assets/images/<?php echo $wishlist['image'] ?>"></td>
                <td><?php echo $wishlist['name'] ?></td>
                <td><?php echo $wishlist['price'] ?><sup>đ</sup></td>
                <td style=" font-weight:500 ;color: <?php echo ($wishlist['stock'] == 'In stock') ? 'green' : 'red'; ?>"><?php echo $wishlist['stock']; ?></td>
                <td>
                <?php if ($wishlist['stock'] == 'Out of stock') { ?>
                        <a style="background-color: gray; pointer-events: none; color: white; padding: 12px 20px; text-decoration: none;">
                            Add to Cart
                        </a>
                    <?php } else { ?>
                        <a href="index.php?controller=cart&action=add&product_id=<?php echo $wishlist['id'] ?>">Add to Cart</a>
                    <?php } ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <tr style="border-bottom:none;">
                <td colspan="4" style="text-align:left;"><a href="index.php?controller=product&action=store">Continue Shopping</a></td>
                <td><a href="">Update Cart</a></td>
                <td><a onclick="return confirm('Bạn chắc chắn muốn xóa giỏ hàng ?')" href="index.php?controller=wishlist&action=clear">Clear Cart</a></td>
            </tr>
            <?php else: ?>
                <tr>
                    <td colspan="6">Wishlist is empty !</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
    <?php include "../app/views/layout/footer.php"; ?>
    <script src="../public/js/js.js"></script>
</body>
</html>