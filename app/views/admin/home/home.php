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
        <h3><b>Pages</b> <a href="">/ Dashboard</a></h3>
        <h2>Dashboard</h2>
        </div>
        <div class="search">
            <input type="text" placeholder="Type here...">
        </div>
        </nav>
        <?php
        $stt = 0;foreach($admins as $admin){if($admin['role'] == 'admin'){$stt++;};}
        ?>
        <?php
        $stt1 = 0;foreach($users as $user){if($user['role'] == 'customer'){$stt1++;};}
        ?>
        <?php
        $stt2 = 0;foreach($products as $product){ $stt2++;}
        ?>
        <?php
        $stt3 = 0;foreach($bills as $bill){$stt3 += $bill['total'];        }
        ?>
        <?php $stt4 = 0; foreach($bills as $bill){$stt4++; } ?>
        <div class="infos">
            <div class="total">
                <h4>ADMINS / USERS</h4>
                <h2><?php echo $stt; ?> / <?php echo $stt1; ?></h2>

                <h5><b>+55%</b> since yesterday</h5>
                <i class='bx bxs-user-account'></i>
            </div>
            <div class="total">
                <h4>ITEMS</h4>
                <h2><?php echo $stt2; ?></h2>

                <h5><b>+3%</b> since last week</h5>
                <i class='bx bx-hotel'></i>
            </div>
            <div class="total">
                <h4>BILLS</h4>
                <h2><?php echo $stt4; ?></h2>

                <h5><strong>-3%</strong> since last quarter</h5>
                <i class='bx bx-cart-alt' ></i>
            </div>
            <div class="total">
                <h4>TOTAL PAYMENTS</h4>
                <h2><?php echo number_format($stt3 , 3, '.', '.'); ?><sup>đ</sup></h2>
                <h5><b>+5%</b> than last month</h5>
                <i class='bx bx-credit-card'></i>
            </div>
        </div>
        <div class="maps">
            <div class="rong">
            <h2>Bills</h2>
                <table>
                    <tr>
                    <th></th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
                <?php foreach(array_slice($bills, 0, 6) as $bill): ?>
                <tr>
                    <td><?php echo $bill['ID_hd'] ?></td>
                    <td><?php echo $bill['total_quantity'] ?></td>
                    <td style="text-align:right; width:30px;"><?php echo number_format($bill['total'], 3, '.', '.') ?><sup>đ</sup></td>
                    <td><em style="background-image: <?php echo ($bill['status'] == 'Processing orders !') ? 'linear-gradient(310deg, #627594, #a8b8d8);' : (in_array($bill['status'], ['Order confirmed', 'The seller is preparing the goods', 'Arrived in your area and will be delivered within the next 24 hours !']) ? 'linear-gradient(310deg, #d72525, #c28484);' : 'linear-gradient(310deg, #2dce89, #2dcecc);'); ?>"><?php echo $bill['status']; ?></em></td>                
                    <td><a href="index.php?controller=admin&action=billdetail&id=<?php echo $bill['ID_hd'] ?>">View</a></td>
                </tr>
                <?php endforeach; ?>
                </table>
            </div>
            <div class="hep">
            <b class="prev"><i class='bx bx-chevron-left' ></i></b> <b class="next"><i class='bx bx-chevron-right'></i></b>
            <div class="slider">
            <img src="https://demos.creative-tim.com/argon-dashboard/assets/img/carousel-1.jpg" alt="">
            <img src="https://demos.creative-tim.com/argon-dashboard/assets/img/carousel-2.jpg" alt="">
            <img src="https://demos.creative-tim.com/argon-dashboard/assets/img/carousel-3.jpg" alt="">
            <img src="https://demos.creative-tim.com/argon-dashboard/assets/img/carousel-1.jpg" alt="">
            </div>
            </div>
            <div class="rong">
                <h2>Product</h2>
                <table>
                <tr>
                    <th></th>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th></th>
                </tr>
                <?php foreach($product1 as $items): ?>
                    <tr>
                    <td></td>
                    <td><img src="../public/assets/images/<?php echo $items['image'] ?>"></td>
                    <td><?php echo $items['name'] ?></td>
                    <td><?php echo $items['price'] ?><sup>đ</sup></td>
                    <td><em style="background-image:<?php if($items['stock'] == 'In stock'){ echo 'linear-gradient(310deg, #2dce89, #2dcecc);'; } else { echo 'linear-gradient(310deg, #d72525, #c28484)'; }?>;"><?php echo $items['stock'] ?></em></td>
                    <td><a href="index.php?controller=admin&action=product">View</a></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
            <div class="hep">
                <h2>Category</h2>
                <table>
                    <tr>
                        <th></th>
                        <th>Name</th>
                        <th>Description</th>
                        <th></th>
                    </tr>
                    <?php foreach($categories as $categoris): ?>
                    <tr>
                        <td><?php echo $categoris['category_id'] ?></td>
                        <td><?php echo $categoris['category_name'] ?></td>
                        <td style="width:250px;"><?php echo substr($categoris['category_description'], 0, 50) . '...'; ?></td>
                        <td><a href="index.php?controller=admin&action=categories">View</a></td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        </div>
    </div>
    <?php include ('../app/views/admin/layout/footer.php'); ?>
    <script>              
// Dashboard
let index = 0;
const slides = document.querySelector(".slider");
const totalSlides = document.querySelectorAll(".slider img").length;
const prevBtn = document.querySelector(".prev");
const nextBtn = document.querySelector(".next");

function updateSlide() {
    slides.style.transition = "transform 0.5s ease-in-out";
    slides.style.transform = `translateX(-${index * 100}%)`;
}

function nextSlide() {
    index++;
    updateSlide();
    if (index === totalSlides - 1) {
        setTimeout(() => {
            slides.style.transition = "none";
            index = 0;
            updateSlide();
        }, 500);
    }
}

function prevSlide() {
    if (index === 0) {
        slides.style.transition = "none";
        index = totalSlides - 2; // Nhảy về ảnh cuối thật
        updateSlide();
        setTimeout(() => {
            slides.style.transition = "transform 0.5s ease-in-out";
            index--;
            updateSlide();
        }, 50);
    } else {
        index--;
        updateSlide();
    }
}

nextBtn.addEventListener("click", nextSlide);
prevBtn.addEventListener("click", prevSlide);

let autoSlide = setInterval(nextSlide, 3000);

// Dừng tự động khi bấm vào nút
prevBtn.addEventListener("mouseover", () => clearInterval(autoSlide));
nextBtn.addEventListener("mouseover", () => clearInterval(autoSlide));

// Tiếp tục tự động khi không hover
prevBtn.addEventListener("mouseleave", () => autoSlide = setInterval(nextSlide, 3000));
nextBtn.addEventListener("mouseleave", () => autoSlide = setInterval(nextSlide, 3000));

    </script>
</body>
</html>