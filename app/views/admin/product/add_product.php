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
    <h3><b>Pages</b> <a href="">/ Products</a></h3>
    <h2>Products</h2>
    </div>
    <div class="search">
        <input type="text" placeholder="Type here...">
    </div>
    </nav>
    <form method="POST" action="index.php?controller=admin&action=add" id="ImageForm" enctype="multipart/form-data" class="add_product">
        <div class="adde">
        <h2>Add Products</h2>
        <input placeholder="Name..." type="text" name="name" required><br>
        <input placeholder="Price..." type="text" name="price" required><br>
        <textarea rows="10" placeholder="Description..." name="description" required></textarea><br><br>
        <select name="category_id" id="" required>
            <option value="1">1 - Chair</option>
            <option value="2">2 - Table</option>
            <option value="3">3 - Light</option>
            <option value="4">4 - Sofa</option>
        </select><br>
        <select name="stock" id="" required>
            <option value="In stock">1 - In Stock</option>
            <option value="Out of stock">2 - Out of Stock</option>
        </select><br>
        </div>
        <div class="images">
            <h2>Add Images</h2>
            <div>
            <label for="imageInput">Select Image </label>
            <input type="file" name="image" id="imageInput">
            <img id="preview">
            <p id="error1" style="color: red; display: none;">Vui lòng chọn ảnh</p>
                        </div>
                        <div>
            <label for="imageInput1">Select Image 1</label>
            <input required type="file" name="image_1" id="imageInput1">
            <img id="preview1">
            <p id="error2" style="color: red; display: none;">Vui lòng chọn ảnh</p>
                        </div>
                        <div>
            <label for="imageInput2">Select Image 2</label>
            <input required type="file" name="image_2" id="imageInput2">
            <img id="preview2">
            <p id="error3" style="color: red; display: none;">Vui lòng chọn ảnh</p>
                        </div>
                        <div>
            <label for="imageInput3">Select Image 3</label>
            <input required type="file" name="image_3" id="imageInput3">
            <img id="preview3">
            <p id="error4" style="color: red; display: none;">Vui lòng chọn ảnh</p>
                        </div>
            <button type="submit" name="add_product">Add</button>
            <a href="index.php?controller=admin&action=products">Back</a>
        </div>
    </form> 
    </div>
    <?php include('../app/views/admin/layout/footer.php'); ?>
    <script>
function previewImage(inputId, previewId, errorId) {
        document.getElementById(inputId).addEventListener('change', function(event) {
            let file = event.target.files[0];
            let errorText = document.getElementById(errorId);

            if (file) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    let preview = document.getElementById(previewId);
                    preview.src = e.target.result;
                    preview.style.display = 'block'; // Hiện ảnh nếu trước đó ẩn
                    errorText.style.display = 'none'; // Ẩn lỗi nếu chọn ảnh
                }
                reader.readAsDataURL(file);
            }
        });
    }

    // Gọi hàm cho từng input file
    previewImage('imageInput', 'preview', 'error1');
    previewImage('imageInput1', 'preview1', 'error2');
    previewImage('imageInput2', 'preview2', 'error3');
    previewImage('imageInput3', 'preview3', 'error4');
    previewImage('imageInput4', 'preview4', 'error5');

    // Kiểm tra khi submit
    document.getElementById('imageForm').addEventListener('submit', function(event) {
        let isValid = true;
        let inputs = ['imageInput', 'imageInput1', 'imageInput2', 'imageInput3', 'imageInput4'];
        let errors = ['error1', 'error2', 'error3', 'error4', 'error5'];

        inputs.forEach((inputId, index) => {
            let input = document.getElementById(inputId);
            let errorText = document.getElementById(errors[index]);

            if (!input.files.length) {
                errorText.style.display = 'block'; // Hiện lỗi nếu chưa chọn ảnh
                isValid = false;
            } else {
                errorText.style.display = 'none';
            }
        });

        if (!isValid) {
            event.preventDefault(); // Ngăn submit nếu có lỗi
        }
    });
    </script>
</body>
</html>