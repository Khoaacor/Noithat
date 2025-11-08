<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=0, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="image/png" href="../public/image/LOGO.png">
    <link rel="stylesheet" href="./style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <title>CART - SHOP KHOAACOR</title>
</head>
<body>
<?php include "../app/views/layout/header.php"; ?>
    <div class="about">
        <img src="https://htmldemo.net/urdan/urdan/assets/images/banner/breadcrumb-1.png">
        <div>
            <h1>Cart </h1>
            <h3><a href="index.html" target="_parent">Home</a> > <a href="about.html" target="_parent">Cart</a></h3>
        </div>
        <img src="https://htmldemo.net/urdan/urdan/assets/images/banner/breadcrumb-2.png">
    </div>
    <div class="cart">
        <table>
            <tr>
                <th></th>
                <th>PRODUCT</th>
                <th>PRICE</th>
                <th>QUANTITY</th>
                <th>SUBTOTAL</th>
                <th></th>
            </tr>
            <?php
        $subtotal = 0;
        $carts = !empty($carts) ? $carts : ($_SESSION['cart'] ?? []); // Lấy từ SQL, nếu không có thì lấy từ session

        if (!empty($carts)): ?>
            <?php foreach ($carts as $cart): 
                // Định nghĩa key khác nhau giữa SQL và session
                $id = $cart['product_id'] ?? $cart['id'];
                $image = $cart['product_image'] ?? $cart['image'];
                $name = $cart['product_name'] ?? $cart['name'];
                $price = $cart['product_price'] ?? $cart['price'];
                $quantity = $cart['product_quantity'] ?? $cart['quantity'];
                $id = $cart['product_id'] ?? $cart['id'];
            
                $subtotal = $price * $quantity; 
            ?>
                <tr>
                    <td><img src="../public/assets/images/<?php echo $image; ?>"></td>
                    <td><?php echo $name; ?></td>
                    <td><?php echo $price; ?><sup>đ</sup></td>
                    <td style="text-align: center;">
                        <div style="display:flex; margin:0 auto; align-content: center; gap:10px; width:65px; height:40px; align-items: center; justify-content: center; border:1px solid gray;">
                            <a href="index.php?controller=cart&action=mintus&product_id=<?php echo $id; ?>"><i class='bx bx-minus'></i></a> 
                            <b><?php echo $quantity; ?></b> 
                            <a href="index.php?controller=cart&action=plus&product_id=<?php echo $id; ?>"><i class='bx bx-plus'></i></a>
                        </div>
                    </td>
                    <td><b style="font-weight:500"><?php echo number_format($subtotal, 3, '.', '.'); ?><sup>đ</sup></b></td>
                    <td><a href="index.php?controller=cart&action=remove&product_id=<?php echo $id; ?>"><i class='bx bx-trash'></i></a></td>
                </tr>
            <?php endforeach; ?>
            
            <tr>
                <td><a href="index.php?controller=product&action=store">Continue Shopping</a></td>
                <td></td>
                <td></td>
                <td></td>
                <td><a href="">Update Cart</a></td>
                <td><a onclick="return confirm('Bạn chắc chắn muốn xóa giỏ hàng ?')" href="index.php?controller=cart&action=clear">Clear Cart</a></td>
            </tr>
            
        <?php else: ?>
            <tr>
                <td colspan="6" style="text-align:center; font-size:17px;">Your Cart is empty !</td>
            </tr>
        <?php endif; ?>
        </table>
    </div>
    <div class="two2">
        <form class="coupon" method="POST">
            <h2>Coupon Discount</h2><br>
            <h4>Enter your coupon code if you have one.</h4>
            <input type="text" placeholder="Coupon code">
            <button type="submit">Apply Coupon</button>
        </form>
        <form class="total" method="post" action="index.php?controller=cart&action=checkout">
            <div class="one">
                <h3>Subtotal:</h3>
                <h3><?php if(isset($subtotal)){ echo number_format($subtotal, 3, '.', '.'); } else { echo 0; } ?><sup>đ</sup></h3>
            </div>
            <div class="two">
                <?php $shippingRate = isset($_GET['shipping']) ? (int)$_GET['shipping'] : 0;
                if(isset($subtotal)){
                $total = $subtotal + $shippingRate;}
                else {
                $total = 0;
                }
                ?>
            <h3>Shipping</h3>
            <?php if(isset($_SESSION['user']) || isset($_SESSION['cart'])){ ?>
            <input type="radio" name="shipping" value="0" onclick="updateShipping(0)" <?= ($shippingRate == 0) ? 'checked' : '' ?>>Free shipping (5-7 day)<br>
            <input type="radio" name="shipping" value="30" onclick="updateShipping(30)" <?= ($shippingRate == 30) ? 'checked' : '' ?>>Flat rate: 30.000<sup>đ</sup> (3-5 day)<br>
            <input type="radio" name="shipping" value="70" onclick="updateShipping(70)" <?= ($shippingRate == 70) ? 'checked' : '' ?>>Local pickup: 70.000<sup>đ</sup>(1-3 day)
            <?php } else{ ?>
            <input type="radio" name="shipping">Free shipping (5-7 day)<br>
            <input type="radio" name="shipping" type="pointer-event:none;">Flat rate (3-5 day)<br>
            <input type="radio" name="shipping" type="pointer-event:none;">Local pickup (1-3 day)
            <?php } ?>
            </div>
            <div class="three3">
                <h3>Total:</h3>
                <h3><?php if($total == '0'){ echo '0';} else { ?> <?php echo number_format($total, 3, '.', '.');  }?><sup>đ</sup></h3>
            </div>
            <?php if(isset($_SESSION['user'])): ?>
            <button type="submit" name="checkout">Checkout</button>
            <?php else: ?>
                <a href="index.php?controller=user&action=loginForm" style="margin-top:30px; background-color:black; color:white; text-decoration:none; border-radius:3px; padding:10px 74px;">Please Login to pay !</a>
            <?php endif; ?>
        </form>
    </div>
    <?php include "../app/views/layout/footer.php"; ?>
    <script>
    function updateShipping(rate) {
        window.location.href = "?controller=cart&action=index&shipping=" + rate;
    }
</script>
</body>
</html>