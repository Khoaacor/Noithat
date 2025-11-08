<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="image/png" href="../public/assets/images/LOGO.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <title>HOME - SHOP KHOAACOR</title>
</head>
<body>
    <?php include "../app/views/layout/header.php"; ?>
    <div class="about">
        <img src="https://htmldemo.net/urdan/urdan/assets/images/banner/breadcrumb-1.png">
        <div>
            <h1>Checkout</h1>
            <h3><a href="index.html" target="_parent">Home</a> > <a href="about.html" target="_parent">Cart</a> > <a href="about.html" target="_parent">Checkout</a></h3>
        </div>
        <img src="https://htmldemo.net/urdan/urdan/assets/images/banner/breadcrumb-2.png">
    </div>
        <?php
        if(isset($_SESSION['user'])){  $user = $_SESSION['user'];
            $fullname = $user['fullname'];
            $nameParts = explode(' ', $fullname);
            $firstName = array_shift($nameParts); // Lấy phần đầu làm First Name
            $lastName = implode(' ', $nameParts); // Phần còn lại làm Last Name ?>
        <form class="checkout" action="index.php?controller=bill&action=order" method="POST">
            <div class="checkon">
            <div class="couple">
            <div>
                <input type="text" placeholder="" name="firstname" value="<?php echo $firstName ?>">
                <label for="">First Name <b style="color:red;">*</b></label>
            </div>
            <div>
                <input type="text" placeholder="" name="lastname" required value="<?php echo $lastName ?>">
                <label for="">Last Name <b style="color:red;">*</b></label>
            </div>
            </div>
            <div>
                <input type="text" placeholder="" name="country" required value="Việt Nam">
                <label for="">Country <b style="color:red;">*</b></label>
            </div>
            <div>
                <input type="text" placeholder="" name="address" required value="">
                <label for="">Street Address <b style="color:red;">*</b></label>
            </div>
            <div>
                <input type="text" placeholder="" name="city" required>
                <label for="">Town / City <b style="color:red;">*</b></label>
            </div>
            <div>
                <input type="text" placeholder="" name="state" required>
                <label for="">State / Country <b style="color:red;">*</b></label>
            </div>
            <div>
                <input type="text" placeholder="">
                <label for="">PostCode / ZIP</label>
            </div>
            <div>
                <input type="text" placeholder="" name="phone" required value="">
                <label for="">Phone <b style="color:red;">*</b></label>
            </div>
            <div>
                <input type="text" placeholder="" name="email" required value="<?php echo $user['email'] ?>">
                <label for="">Email Address <b style="color:red;">*</b></label>
            </div>
            <div>
                <textarea placeholder="" name="notes" rows="30" cols="10"></textarea>
                <label for="">Order Notes <b style="color:red;">*</b></label>
            </div>
            </div>
        <?php } else { ?>
            <div class="checkon">
            <div class="couple">
            <div>
                <input type="text" placeholder="">
                <label for="">First Name <b style="color:red;">*</b></label>
            </div>
            <div>
                <input type="text" placeholder="">
                <label for="">Last Name <b style="color:red;">*</b></label>
            </div>
            </div>
            <div>
                <input type="text" placeholder="" name="Country" value="Việt Nam">
                <label for="">Country <b style="color:red;">*</b></label>
            </div>
            <div>
                <input type="text" placeholder="" name="address">
                <label for="">Street Address <b style="color:red;">*</b></label>
            </div>
            <div>
                <input type="text" placeholder="" name="city">
                <label for="">Town / City <b style="color:red;">*</b></label>
            </div>
            <div>
                <input type="text" placeholder="" name="country">
                <label for="">State / Country <b style="color:red;">*</b></label>
            </div>
            <div>
                <input type="text" placeholder="">
                <label for="">PostCode / ZIP <b style="color:red;">*</b></label>
            </div>
            <div>
                <input type="text" placeholder="" name="phone">
                <label for="">Phone <b style="color:red;">*</b></label>
            </div>
            <div>
                <input type="text" placeholder="" name="email">
                <label for="">Email Address <b style="color:red;">*</b></label>
            </div>
            <input type="checkbox" style="margin-bottom:40px;">Create An Account ?
            <div>
                <input type="text" placeholder="">
                <label for="">Password <b style="color:red;">*</b></label>
            </div>
            <input type="checkbox" id="toggleCheckbox" style="margin-bottom:40px;">
            <b for="toggleCheckbox">Ship to Different Address?</b>
            <div class="content">
            Xin cảm ơn
            </div>
            <div>
                <textarea placeholder="" rows="30" cols="10"></textarea>
                <label for="">Order Notes</label>
            </div>
        </div>
        <?php } ?>
        <div class="checkoff">
            <h2>Your Order</h2>
            <hr>
            <div style="margin:20px 0 5px  0; padding: 0 0 10px 0;">
                <h3 style="font-weight:500;font-size:16px;">Product</h3>
                <p>Total</p>
            </div>
            <?php $ship = $_POST['shipping'] ; $subtotal = 0; foreach($carts as $checkout): ?>
            <div class="product2">
            <input type="hidden" name="cart[]" value="<?php echo htmlspecialchars(json_encode($checkout)); ?>">
                <h4><?php echo $checkout['product_name']; ?> x<?php echo $checkout['product_quantity']; ?></h4>
                <span><?php echo number_format($checkout['product_price'], 3, '.', '.') ?><sup>đ</sup></span>
            </div>
            <?php  $subtotal += $checkout['product_price'] * $checkout['product_quantity']; endforeach; ?>
            <div style="border-top: 1px solid rgb(230, 229, 229); padding:10px 0;">
                <h3>Subtotal</h3>
                <p><?php echo number_format($subtotal, 3, '.', '.'); ?><sup>đ</sup></p>
            </div>
            <div style=" padding:15px 0;">
                <h4>Shipping</h4>
                <span><?php if($ship === '0'){ echo 0; } elseif($ship === '3'){ echo 30 . '.' . '000'; } else { echo 70 . '.' . '000'; } ?><sup>đ</sup></span>
            </div>
            <div style=" padding:10px 0;">
                <h3>Total</h3>
                <p><?php $total = $subtotal + $ship + $vat - 11; $vat = $total * 0.1; $Total = $vat + $total; echo number_format($total, 3, '.', '.'); ?><sup>đ</sup></p>
            </div>
    <section>
    <label>
        <input type="radio" name="Pay" value="casg" checked>
        <b>CASH ON DELIVERY</b>
    </label><br>
    <div class="content">Make your payment directly into our bank account.<br> Please use your Order ID as the payment reference.</div>

    <label>
        <input type="radio" name="Pay" value="bank">
        <b>DIRECT BANK TRANSFER</b>
    </label><br>
    <div class="content">Make your payment directly into our bank account.<br> Please use your Order ID as the payment reference.</div>

    <label>
        <input type="radio" name="Pay" value="check">
        <b>CHECK PAYMENTS</b>
    </label><br>
    <div class="content">Make your payment directly into our bank account.<br> Please use your Order ID as the payment reference.</div>

    <label>
        <input type="radio" name="Pay" value="pay">
        <b>PAYPAL</b>
    </label><br>
    <div class="content">Make your payment directly into our bank account.<br> Please use your Order ID as the payment reference.</div>
</section>
<input type="hidden" name="shipping" value="<?php echo $ship; ?>">
<input type="hidden" name="total" value="<?php echo $Total; ?>">
            <button type="submit" name="Order">Place Order</button>
        </div>
        </form>
<script>
function showDiv(index) {
    let divs = document.querySelectorAll(".content");

    divs.forEach((div, i) => {
        if (i === index) {
            div.style.display = "block"; // Hiện ngay lập tức
            setTimeout(() => div.classList.add("show"), 10); // Thêm hiệu ứng
        } else {
            div.classList.remove("show"); // Ẩn ngay lập tức
            div.style.display = "none"; 
        }
    });
}
document.addEventListener("DOMContentLoaded", () => {
    let checkbox = document.querySelector('input[type="checkbox"]');
    let content = document.querySelector(".content");

    // Mặc định ẩn div
    content.style.display = "none";

    checkbox.addEventListener("change", () => {
        content.style.display = checkbox.checked ? "block" : "none";
    });
});

// Đặt mặc định là CASH ON DELIVERY
document.addEventListener("DOMContentLoaded", () => {
    showDiv(0);

    document.querySelectorAll('input[name="Pay"]').forEach((input, index) => {
        input.addEventListener("change", () => showDiv(index));
    });
});
</script>
    <?php include "../app/views/layout/footer.php"; ?>
</body>
</html>