<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=0, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="image/png" href="../public/assets/images/LOGO.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="http://localhost/shop_mvc/public/assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
    <title>HOME - SHOP KHOAACOR</title>
</head>
<body>
<?php include "../app/views/layout/header.php";?>
<div class="about">
        <img src="https://htmldemo.net/urdan/urdan/assets/images/banner/breadcrumb-1.png">
        <div>
            <h1>Product Detail</h1>
            <h3><a href="index.html" target="_parent">Home </a> > <a href="about.html" target="_parent">Product</a> > <a href="">Product Detail</a></h3>
        </div>
        <img src="https://htmldemo.net/urdan/urdan/assets/images/banner/breadcrumb-2.png">
    </div>
    <div class="detail">
    <div class="image">
    <i class='bx bx-chevron-up' id="btn-up"></i><br>
    <div class="image-list">
        <img src="../public/assets/images/<?php echo $product['image'] ?>" class="thumbnail active">
        <img src="../public/assets/images/<?php echo $product['image_1'] ?>" class="thumbnail">
        <img src="../public/assets/images/<?php echo $product['image_2'] ?>" class="thumbnail">
        <img src="../public/assets/images/<?php echo $product['image_3'] ?>" class="thumbnail">
    </div>
    <i class='bx bx-chevron-down' id="btn-down"></i>
</div>

<div class="imageto">
    <i class='bx bx-search-alt-2' id="zoom-icon"></i>
    <img src="../public/assets/images/<?php echo $product['image'] ?>" id="main-image">
</div>
        <div class="info">
            <h2><?php echo $product['name'] ?></h2><br>
            <h4><?php echo $product['price'] ?><sup>đ</sup></h4>
            <div class="color">
            <h5>Color: </h5>
            <input readonly style="width:20px; height:20px;">
            <input readonly style="width:20px; height:20px;">
            <input readonly style="width:20px; height:20px;">
            <input readonly style="width:20px; height:20px;">
            </div>
            <form class="many" method="POST" action="index.php?controller=cart&action=add&product_id=<?php echo $product['id'] ?>">
    <div>
        <i class='bx bx-minus' id="decrease"></i>
        <input type="text" name="quantity" value="1" id="quantity" readonly>
        <i class='bx bx-plus' id="increase"></i>
    </div>
    <button type="submit"><i class='bx bx-cart-alt'></i> Add to Cart</button>
    <a href="index.php?controller=wishlist&action=add&id=<?php echo $product['id'] ?>"><i class='bx bx-heart'></i></a>
</form>
            <h3><b>SKU:</b> Ch-256xl</h3>
            <h3><b>Category:</b> Office, Home</h3>
            <h3><b>Tag:</b> Furniture</h3><br><br>
            <div class="icon2">
                <a href=""><i class='bx bxl-facebook' ></i></a>
                <a href=""><i class='bx bxl-dribbble' ></i></a>
                <a href=""><i class='bx bxl-pinterest-alt' ></i></a>
                <a href=""><i class='bx bxl-twitter' ></i></a>
                <a href=""><i class='bx bxl-linkedin' ></i></a>
            </div>
        </div>
    </div>
    <div class="tonghop">
        <ul>
            <li id="Description" class="active3" onclick="showContent('desc', this)">Description</li>
            <li id="Infomation" onclick="showContent('info', this)">Infomation</li>
            <li id="Reviews"  onclick="showContent('reviews', this)">Reviews</li>
        </ul>
        <div id="desc" class="content active3">
            <?php echo $product['description'] ?>
        </div>
        <div id="info" class="content">
            <table>
                <tr>
                    <th>Band</th>
                    <td>America</td>
                </tr>
                <tr>
                    <th>Color</th>
                    <td>Blue, Gray, Pink</td>
                </tr>
                <tr>
                    <th>Size</th>
                    <td>1m2, 1m4, 1m6</td>
                </tr>
            </table>
        </div>
        <div id="reviews" class="content">
            <?php if (!empty($reviews)){ ?>
            <h2><?php echo count($reviews); ?> Reviews</h2>
            <?php } foreach($reviews  as $review):  ?>
            <div class="comment">
                <img src="../public/assets/images/<?php echo $review['image'] ?>">
                <div style="margin-left:-300px;">
                    <div><h3><?php echo $review['fullname'] ?></h3> </div>
                    <?php if($review['rating'] === 5): ?>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <?php elseif($review['rating'] === 4): ?>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bx-star'></i>
                    <?php elseif($review['rating'] === 3): ?>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bx-star'></i>
                    <i class='bx bx-star'></i>
                    <?php elseif($review['rating'] === 2): ?>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bx-star'></i>
                    <i class='bx bx-star'></i>
                    <i class='bx bx-star'></i>
                    <?php else: ?>
                    <i class='bx bxs-star'></i>
                    <i class='bx bx-star'></i>
                    <i class='bx bx-star'></i>
                    <i class='bx bx-star'></i>
                    <i class='bx bx-star'></i>
                    <?php endif; ?>
                    <h4><?php echo $review['comment'] ?></h4>
                </div>
                <h3 style="margin-right:600px;"><?php echo $review['created_at'] ?></h3>
            </div>
            <?php endforeach; ?>
            <h3>Add a Review<br>
            <b>Your email address will not be published. Required fields are marked *</b>
            </h3>
            <form method="post" action="index.php?controller=product&action=review&id=<?php echo $product['id'] ?>">
            <input type="text" name="id" hidden value="<?php echo $product['id'] ?>">
            <input type="text" name="user_id" hidden value="<?php if(isset($_SESSION['user'])) $user = $_SESSION['user']; echo $user['id'] ?>">
                <section style="display:flex; gap:10px;  margin-bottom:30px;">
                <h4>Your rating *</h4>
                <div class="star-container">
                <i class='bx bx-star' data-index="1"></i>
                <i class='bx bx-star' data-index="2"></i>
                <i class='bx bx-star' data-index="3"></i>
                <i class='bx bx-star' data-index="4"></i>
                <i class='bx bx-star' data-index="5"></i>
                </div>
                <input type="hidden" name="rating" id="rating-value">
                </section>
                <div class="gop">
                <div>
                    <input name="fullname" type="text" placeholder=" ">
                    <label for="">Name *</label>
                </div>
                <div>
                    <input name="email" type="email" placeholder=" ">
                    <label for="">Email *</label>
                </div>
                </div>
                <div class="oke">
                    <textarea rows="20" placeholder=" " name="comment"></textarea>
                    <label for="">Review *</label>
                </div>
                <button type="submit">Submit</button>
            </form>
        </div>
    </div>
    <h2 style="color:black; font-size:35px;font-weight:600; text-align:center; margin: 100px 0 10px 0;">Related Products</h2>
    <hr style="width:10%; margin:0 44% 60px 44%; height:2px; background-color:#e97730; border:none;">
    <div class="store">
        <!-- 1  1  1  -->
        <?php foreach ($relatedProducts as $products): ?>
        <div class="products" onclick="window.location.href='index.php?controller=product&action=detail&id=<?php echo $product['id']; ?>'">
            <div class="anh">
                <img src="../public//assets//images/<?php echo $products['image'] ?>">
            </div>
            <div class="like">
                <a href=""><i class='bx bx-heart'></i></a>
                <a href=""><i class='bx bx-show' ></i></a>
            </div>
            <a href=""><i class='bx bx-cart-alt' ></i> Add to cart</a>
            <h2><?php echo $products['name'] ?></h2>
            <h3>200.000<sup>đ</sup></h3>
        </div>
        <?php endforeach; ?>
    </div>
<?php include "../app/views/layout/footer.php"; ?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    // ⭐ Xử lý Rating (Đánh giá sao)
    const stars = document.querySelectorAll(".star-container i");
    const ratingInput = document.getElementById("rating-value");

    stars.forEach((star, index) => {
        star.addEventListener("click", function () {
            let rating = index + 1; // Giá trị rating từ 1 đến 5
            ratingInput.value = rating;

            // Reset tất cả sao trước khi cập nhật lại
            stars.forEach((s, i) => {
                if (i < rating) {
                    s.classList.add("bxs-star");
                    s.classList.remove("bx-star");
                } else {
                    s.classList.add("bx-star");
                    s.classList.remove("bxs-star");
                }
            });
        });
    });
    // 📝 Xử lý chuyển đổi nội dung tab
    function showContent(id, element) {
        document.querySelectorAll('.content').forEach(div => div.classList.remove('active3'));
        document.querySelectorAll('.tonghop ul li').forEach(li => li.classList.remove('active3'));

        document.getElementById(id).classList.add('active3');
        element.classList.add('active3');
    }

    // Gán hàm cho `window` để đảm bảo có thể gọi từ HTML
    window.showContent = showContent;

    // Hiển thị mặc định tab "Reviews"
    showContent('Description', document.getElementById('desc'));
});
document.addEventListener("DOMContentLoaded", function () {
    let thumbnails = document.querySelectorAll(".thumbnail");
    let mainImage = document.getElementById("main-image");
    let btnUp = document.getElementById("btn-up");
    let btnDown = document.getElementById("btn-down");

    function changeImage(next = true) {
        let activeImg = document.querySelector(".thumbnail.active");
        let currentIndex = Array.from(thumbnails).indexOf(activeImg);
        
        // Xác định ảnh tiếp theo hoặc quay lại ảnh đầu
        let newIndex = next ? (currentIndex + 1) % thumbnails.length : (currentIndex - 1 + thumbnails.length) % thumbnails.length;

        // Cập nhật ảnh chính và active thumbnail
        mainImage.src = thumbnails[newIndex].src;
        activeImg.classList.remove("active");
        thumbnails[newIndex].classList.add("active");
    }

    // Click vào ảnh nhỏ để đổi ảnh chính
    thumbnails.forEach(img => {
        img.addEventListener("click", function () {
            document.querySelector(".thumbnail.active").classList.remove("active");
            this.classList.add("active");
            mainImage.src = this.src;
        });
    });

    // Nút lên: Chuyển sang ảnh trước đó
    btnUp.addEventListener("click", function () {
        changeImage(false);
    });

    // Nút xuống: Chuyển sang ảnh kế tiếp
    btnDown.addEventListener("click", function () {
        changeImage(true);
    });
});
document.addEventListener("DOMContentLoaded", function () {
        let quantityInput = document.getElementById("quantity");
        let increaseBtn = document.getElementById("increase");
        let decreaseBtn = document.getElementById("decrease");

        increaseBtn.addEventListener("click", function () {
            let currentValue = parseInt(quantityInput.value);
            quantityInput.value = currentValue + 1;
        });

        decreaseBtn.addEventListener("click", function () {
            let currentValue = parseInt(quantityInput.value);
            if (currentValue > 1) { // Giữ giá trị tối thiểu là 1
                quantityInput.value = currentValue - 1;
            }
        });
    });
</script>
</body>
</html>