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
    <title>CONTACT US - SHOP KHOAACOR</title>
</head>
<body>
<?php include "../app/views/layout/header.php"; ?>
    <div class="about">
        <img src="https://htmldemo.net/urdan/urdan/assets/images/banner/breadcrumb-1.png">
        <div>
            <h1>Contact Us</h1>
            <h3><a href="index.html" target="_parent" style="text-decoration: underline;">Home</a> > <a href="store.html" target="_parent">Contact</a></h3>
        </div>
        <img src="https://htmldemo.net/urdan/urdan/assets/images/banner/breadcrumb-2.png">
    </div>
    <div class="contact">
        <h2>
            Our Outlet Address! Please Visit Us.
        </h2>
        <div class="location">
            <ul>
                <li>Khoaacor Shop 1</li>
                <li><b>Location:</b> 10 Trần Cao Vân, Quảng Nam</li>
                <li><b>Call:</b> +843287175902</li><br>
                <li><b>Open :</b> 8:00 AM - From Moday to Friday</li>
                <li><b>Close :</b> 18:00 PM - Saturday, Sunday, holidays</li>
            </ul>
            <ul>
                <li>Khoaacor Shop 2</li>
                <li><b>Location:</b> 82 Quảng Tế, TP. Huế</li>
                <li><b>Call:</b> +8402858194</li><br>
                <li><b>Open :</b> 8:00 AM - From Moday to Friday</li>
                <li><b>Close :</b> 18:00 PM - Saturday, Sunday, holidays</li>
            </ul>
            <ul>
                <li>Khoaccor Shop 3</li>
                <li><b>Location:</b> 96/2 Điện Biên Phủ, TP. Đà Nẵng</li>
                <li><b>Call:</b> +8402858194</li><br>
                <li><b>Open :</b> 8:00 AM - From Moday to Friday</li>
                <li><b>Close :</b> 18:00 PM - Saturday, Sunday, holidays</li>
            </ul>
        </div>
    </div>
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3837.5361472914215!2d108.11354258021507!3d15.880958345506164!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x314203a2ad5f9463%3A0x2bf7a9af8f280b84!2zMTAgVHLhuqduIENhbyBWw6JuLCBUVC4gw6FpIE5naMSpYSwgxJDhuqFpIEzhu5ljLCBRdeG6o25nIE5hbSwgVmnhu4d0IE5hbQ!5e0!3m2!1svi!2s!4v1739282687880!5m2!1svi!2s" style="width:80%; height:500px; margin:50px 10%;" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    <form class="contact-form">
        <h2>Contact Us</h2>
        <div class="formday">
            <div class="inputs">
                <input type="text" placeholder="<?php echo isset($_SESSION['user']['name']) ? $_SESSION['user']['name'] : 'Name'; ?>" required>
                <input type="text" placeholder="<?php echo isset($_SESSION['user']['phone']) ? $_SESSION['user']['phone'] : 'Phone'; ?>" required>
                <input type="email" placeholder="<?php echo isset($_SESSION['user']['email']) ? $_SESSION['user']['email'] : 'Email'; ?>" required>
                <input type="text" placeholder="<?php echo isset($_SESSION['user']['address']) ? $_SESSION['user']['address'] : 'Address'; ?>" required>
            </div>
            <div class="text">
                <textarea rows="20" placeholder="Message" required></textarea>
            </div>
        </div>
        <button type="submit"> Send Message</button>
    </form>
    <?php include "../app/views/layout/footer.php"; ?>
    <script src="../public/js/js.js"></script>
</body>
</html>