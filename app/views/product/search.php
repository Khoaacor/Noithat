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
    <title>STORE - SHOP KHOAACOR</title>
</head>
<body>
<?php include "../app/views/layout/header.php"; ?>
    <div class="about">
        <img src="https://htmldemo.net/urdan/urdan/assets/images/banner/breadcrumb-1.png">
        <div>
            <h1>Store</h1>
            <h3><a href="index.html" target="_parent" style="text-decoration: underline;">Home</a> > <a href="store.html" target="_parent">Store</a></h3>
        </div>
        <img src="https://htmldemo.net/urdan/urdan/assets/images/banner/breadcrumb-2.png">
    </div>
    <?php if(!empty($searchs)): ?>
    <div class="showing">
        <h4>Showing <?php $stt = 0; foreach ($searchs as $search): $stt++; endforeach; echo $stt ?? 0; ?> on 16 items</h4>
        <div class="search">
            <form action="index.php?controller=product&action=search" method="POST">
            <label for="min_price">Search by Price</label>
            <input type="text" name="min_price" id="min_price" placeholder="Import lowest price" min="0">
            <em>ex: 450.000<sup>đ</sup> => 450<sup>đ</sup></em>
            <input type="text" name="max_price" id="max_price" placeholder="Import highest price" min="0">
            <button type="submit">Search</button>
            </form>
        </div>
    </div>
    <div class="store">
        <?php foreach ($searchs as $search): ?>
        <div class="products" onclick="window.location.href='index.php?controller=product&action=detail&id=<?php echo $search['id']; ?>'">
            <div class="anh">
                <img src="../public//assets//images/<?php echo $search['image'] ?>">
            </div>
            <div class="like">
                <a href=""><i class='bx bx-heart'></i></a>
                <a href=""><i class='bx bx-show' ></i></a>
            </div>
            <a href="index.php?controller=cart&action=add&product_id=<?php echo $search['id'] ?>"><i class='bx bx-cart-alt' ></i> Add to cart</a>
            <h2><?php echo $search['name'] ?></h2>
            <h3><?php echo $search['price'] ?><sup>đ</sup></h3>
        </div>
        <?php endforeach; ?>
    </div>
    <?php elseif(!empty($searches)): ?>
        <div class="showing">
        <h4>Showing <?php $stt = 0; foreach ($searches as $searche): $stt++; endforeach; echo $stt ?? 0; ?> on 16 items</h4>
        <div class="search">
            <form action="index.php?controller=product&action=search" method="POST">
            <label for="min_price">Search by Price</label>
            <input type="text" name="min_price" id="min_price" placeholder="Import lowest price" min="0">
            <em>ex: 450.000<sup>đ</sup> => 450<sup>đ</sup></em>
            <input type="text" name="max_price" id="max_price" placeholder="Import highest price" min="0">
            <button type="submit" name="price">Search</button>
            </form>
        </div>
    </div>
    <div class="store">
        <?php foreach ($searches as $searche): ?>
        <div class="products" onclick="window.location.href='index.php?controller=product&action=detail&id=<?php echo $searche['id']; ?>'">
            <div class="anh">
                <img src="../public//assets//images/<?php echo $searche['image'] ?>">
            </div>
            <div class="like">
                <a href=""><i class='bx bx-heart'></i></a>
                <a href=""><i class='bx bx-show' ></i></a>
            </div>
            <a href="index.php?controller=cart&action=add&product_id=<?php echo $searche['id'] ?>"><i class='bx bx-cart-alt' ></i> Add to cart</a>
            <h2><?php echo $searche['name'] ?></h2>
            <h3><?php echo $searche['price'] ?><sup>đ</sup></h3>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
        <div class="store">
        <h3>Not Found !</h3>
        </div>
        <?php endif; ?>
    <?php include "../app/views/layout/footer.php"; ?>
    <script src="../public/js/js.js"></script>
</body>
</html>