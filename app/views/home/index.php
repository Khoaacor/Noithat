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
    <title>HOME - SHOP KHOAACOR</title>
</head>
<body>
    <?php include "../app/views/layout/header.php";?>
    <main>
        <div class="slide">
            <div class="center">
            <div class="name">
                <hr><h4>NEW ARRIVAL</h4><hr>
            </div>
            <h2>Summer New <br>Collection</h2>
            <a href="index.php?controller=product&action=store">Shop Now <i class='bx bx-right-arrow-alt bx-fade-right'></i></a>
        </div>
        <div class="hidden">
            <div class="image-container">
                <img src="../public/assets/images/category-6.webp" class="default-img"><br>
                <img src="../public/assets/images/category-hover-6.webp" class="hover-img"><br><br><br><br>
                <h4>Wooden Sat</h4>
            </div>
            <div class="image-container">
                <img src="../public/assets/images/category-7.webp" class="default-img"><br>
                <img src="../public/assets/images/category-hover-7.webp" class="hover-img"><br><br><br><br>
                <h4>Office Cabin</h4>
            </div>
            <div class="image-container">
                <img src="../public/assets/images/category-8.webp" class="default-img"><br>
                <img src="../public/assets/images/category-hover-8.webp" class="hover-img"><br><br><br><br>
                <h4>Bedroom Light</h4>
            </div>
            <div class="image-container">
                <img src="../public/assets/images/category-9.webp" class="default-img"><br>
                <img src="../public/assets/images/category-hover-9.webp" class="hover-img"><br><br><br><br>
                <h4>Bathroom Kit</h4>
            </div>
            <div class="image-container">
                <img src="../public/assets/images/category-10.webp" class="default-img"><br>
                <img src="../public/assets/images/category-hover-10.webp" class="hover-img"><br><br><br><br>
                <h4>Kitchen Kit</h4>
            </div>
        </div>
        </div>
    </main>
    <article>
        <div class="double">
            <div>
                <div>
                <hr><h4>UP TO 40% OFF</h4><hr>
                </div>
                <h3>Dining Furniture</h3>
                <a href="index.php?controller=product&action=store">Shop Now</a>
            </div>
            <div>
                <div>
                <hr><h4>UP TO 30% OFF</h4><hr>
                </div>
                <h3>Bed Furniture</h3>
                <a href="index.php?controller=product&action=store">Shop Now</a>
            </div>
        </div>
        <div class="most">
            <ul>
                <li class="active">Hot Products</li>
                <li>New Arrivals</li>
                <li>Best Sellers</li>
                <li>Sale Items</li>
            </ul>
            <div id="hot-products">
            <?php foreach ($Home as $home): ?>
                <div onclick="window.location.href='index.php?controller=product&action=detail&id=<?php echo $home['id']; ?>'">
                    <img src="../public/assets/images/<?php echo htmlspecialchars($home['image']) ?>">
                    <h3><?php echo htmlspecialchars($home['name']) ?></h3><br>
                    <h4><?php echo number_format($home['price'], 3, '.', '.') ?><sup>đ</sup></h4>
                    <div class="view">
                        <a href="index.php?controller=wishlist&action=add&id=<?php echo $home['id'] ?>" onclick="event.stopPropagation();"><i class='bx bx-heart'></i></a>
                        <a id="show" href="javascript:void(0)" onclick="event.stopPropagation();"><i class='bx bx-show-alt'></i></a>
                    </div>
                    <a href="index.php?controller=cart&action=add&product_id=<?php echo $home['id'] ?>" onclick="event.stopPropagation();"><i class='bx bxs-cart-alt'></i> Add to cart</a>
                </div>
                <?php endforeach; ?>
            </div>
            <div id="new-arrivals" style="display:none;">
                <div>
                    <img src="https://htmldemo.net/urdan/urdan/assets/images/product/product-1.png">
                    <h3>New Modern Sofa Set</h3><br>
                    <h4>1.500.000<sup>đ</sup></h4>
                    <div class="view">
                        <a href=""><i class='bx bx-heart'></i></a>
                        <a href=""><i class='bx bx-show-alt'></i></a>
                    </div>
                    <a href=""><i class='bx bxs-cart-alt'></i> Add to cart</a>
                </div>
            </div>
            <div id="best-sellers" style="display:none;">
                <div>
                    <img src="https://htmldemo.net/urdan/urdan/assets/images/product/product-2.png">
                    <h3>Easy Modern Chair</h3><br>
                    <h4>500.000<sup>đ</sup></h4>
                    <div class="view">
                        <a href=""><i class='bx bx-heart'></i></a>
                        <a href=""><i class='bx bx-show-alt'></i></a>
                    </div>
                    <a href=""><i class='bx bxs-cart-alt'></i> Add to cart</a>
                </div>
            </div>
            <div id="sale-items" style="display:none;">
                <div>
                    <img src="https://htmldemo.net/urdan/urdan/assets/images/product/product-3.png">
                    <h3>New Modern Sofa Set</h3><br>
                    <h4>850.000<sup>đ</sup></h4>
                    <div class="view">
                        <a href=""><i class='bx bx-heart'></i></a>
                        <a href=""><i class='bx bx-show-alt'></i></a>
                    </div>
                    <a href=""><i class='bx bxs-cart-alt'></i> Add to cart</a>
                </div>
            </div>
        </div>
        <div class="three">
            <div>
                <img src="https://htmldemo.net/urdan/urdan/assets/images/banner/banner-13.png">
                <h3>Bedroom Sofa</h3>
                <h4>Urdan Collection</h4>
                <a href="index.php?controller=product&action=store">View Now</a>
            </div>
            <div>
                <img src="https://htmldemo.net/urdan/urdan/assets/images/banner/banner-14.png">
                <h3>Modern New Sofa</h3>
                <h4>Urdan Office Collection</h4>
                <a href="index.php?controller=product&action=store">View Now</a>
            </div>
            <div>
                <img src="https://htmldemo.net/urdan/urdan/assets/images/banner/banner-15.png">
                <h3>Office Chair</h3>
                <h4>Urdan Collection</h4>
                <a href="index.php?controller=product&action=store">View Now</a>
            </div>
        </div>
        <div class="five">
            <img src="https://htmldemo.net/urdan/urdan/assets/images/brand-logo/brand-logo-1.png">
            <img src="https://htmldemo.net/urdan/urdan/assets/images/brand-logo/brand-logo-2.png">
            <img src="https://htmldemo.net/urdan/urdan/assets/images/brand-logo/brand-logo-3.png">
            <img src="https://htmldemo.net/urdan/urdan/assets/images/brand-logo/brand-logo-4.png">
            <img src="https://htmldemo.net/urdan/urdan/assets/images/brand-logo/brand-logo-5.png">
        </div>
        <div class="hot">
            <h2>Hot Products</h2>
            <hr>
            <div class="fame">
                <div class="one">
                    <img src="https://htmldemo.net/urdan/urdan/assets/images/banner/banner-23.png">
                    <h2>Exceptional</h2>
                    <h3>OFFICR CHAIR</h3>
                </div>
                <div class="four">
                    <div class="ones">
                        <img src="https://htmldemo.net/urdan/urdan/assets/images/product/product-7.png">
                        <h2>Round Standard Chair</h2>
                        <h3>200.000<sup>đ</sup></h3>
                        <div class="view">
                            <a href=""><i class='bx bx-heart'></i></a>
                            <a href=""><i class='bx bx-show-alt'></i></a>
                        </div>
                        <a href=""><i class='bx bxs-cart-alt'></i> Add to cart</a>
                    </div>
                    <div class="ones">
                        <img src="https://htmldemo.net/urdan/urdan/assets/images/product/product-3.png">
                        <h2>Easy Mordern Chair</h2>
                        <h3>480.000<sup>đ</sup></h3>
                        <div class="view">
                            <a href=""><i class='bx bx-heart'></i></a>
                            <a href=""><i class='bx bx-show-alt'></i></a>
                        </div>
                        <a href=""><i class='bx bxs-cart-alt'></i> Add to cart</a>
                    </div>
                    <div class="ones">
                        <img src="https://htmldemo.net/urdan/urdan/assets/images/product/product-6.png">
                        <h2>Mordern Lounge Chair</h2>
                        <h3>400.000<sup>đ</sup></h3>
                        <div class="view">
                            <a href=""><i class='bx bx-heart'></i></a>
                            <a href=""><i class='bx bx-show-alt'></i></a>
                        </div>
                        <a href=""><i class='bx bxs-cart-alt'></i> Add to cart</a>
                    </div>
                    <div class="ones">
                        <img src="https://htmldemo.net/urdan/urdan/assets/images/product/product-5.png">
                        <h2>Interior moderno render</h2>
                        <h3>330.000<sup>đ</sup></h3>
                        <div class="view">
                            <a href=""><i class='bx bx-heart'></i></a>
                            <a href=""><i class='bx bx-show-alt'></i></a>
                        </div>
                        <a href=""><i class='bx bxs-cart-alt'></i> Add to cart</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="banner">
            <div class="hight">
                <img src="https://htmldemo.net/urdan/urdan/assets/images/banner/banner-24.png">
                <h2>Exceptional Furniture Set</h2>
                <a href="">Buy Now</a>
            </div>
            <div class="low">
                <img src="https://htmldemo.net/urdan/urdan/assets/images/banner/banner-25.png">
                <h2>Modern Sofa</h2>
                <a href="">Buy Now</a>
            </div>
        </div>
        <div class="team">
            <h1>Join With Us!</h1>
            <h4>Lorem ipsum dolor sit amet, consectetur adipisicing elit seddo eiusmod tempor incididunt ut labore</h4>
            <div class="click"><input type="email" placeholder="Email address...">
            <button>Subscribe Now   </button>
            </div>
        </div>
    </article>
    <?php include "../app/views/layout/footer.php"; ?>
</body>
</html>