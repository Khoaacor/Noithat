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
    <form method="POST" action="index.php?controller=admin&action=edit" id="ImageForm" enctype="multipart/form-data" class="add_product">
        <div class="adde">
        <h2>Edit Products</h2>
        <input type="text" readonly name="id_pro" value="<?php echo $id ?>">
        <input value="<?php echo $products['name'] ?>" type="text" name="name" required><br>
        <input value="<?php echo $products['price'] ?>" type="text" name="price" required><br>
        <textarea rows="10"  name="description" required><?php echo $products['description'] ?></textarea><br><br>
        <select name="category_id" required>
        <option value="1" <?= ($products['category_id'] == 1) ? 'selected' : '' ?>>1 - Chair</option>
        <option value="2" <?= ($products['category_id'] == 2) ? 'selected' : '' ?>>2 - Table</option>
        <option value="3" <?= ($products['category_id'] == 3) ? 'selected' : '' ?>>3 - Light</option>
        <option value="4" <?= ($products['category_id'] == 4) ? 'selected' : '' ?>>4 - Sofa</option>
        </select><br>
        </div>
        <div class="images">
            <h2>Edit Images</h2>
            <div>
    <label for="imageInput">Select Image </label>
    <input type="file" name="image" id="imageInput">
    <img id="preview" src="../public/assets/images/<?= $products['image'] ?? '' ?>" 
         style="max-width: 150px; <?= empty($products['image']) ? 'display:none;' : '' ?>">
    <input type="hidden" name="old_image" value="<?= $products['image'] ?? '' ?>">
</div>

<div>
    <label for="imageInput1">Select Image 1</label>
    <input type="file" name="image_1" id="imageInput1">
    <img id="preview1" src="../public/assets/images/<?= $products['image_1'] ?? '' ?>" 
         style="max-width: 150px; <?= empty($products['image_1']) ? 'display:none;' : '' ?>">
    <input type="hidden" name="old_image_1" value="<?= $products['image_1'] ?? '' ?>">
</div>

<div>
    <label for="imageInput2">Select Image 2</label>
    <input type="file" name="image_2" id="imageInput2">
    <img id="preview2" src="../public/assets/images/<?= $products['image_2'] ?? '' ?>" 
         style="max-width: 150px; <?= empty($products['image_2']) ? 'display:none;' : '' ?>">
    <input type="hidden" name="old_image_2" value="<?= $products['image_2'] ?? '' ?>">
</div>

<div>
    <label for="imageInput3">Select Image 3</label>
    <input type="file" name="image_3" id="imageInput3">
    <img id="preview3" src="../public/assets/images/<?= $products['image_3'] ?? '' ?>" 
         style="max-width: 150px; <?= empty($products['image_3']) ? 'display:none;' : '' ?>">
    <input type="hidden" name="old_image_3" value="<?= $products['image_3'] ?? '' ?>">
</div>

            <button type="submit" name="edit_product">Edit</button>
            <a href="index.php?controller=admin&action=products">Back</a>
        </div>
    </form> 
    </div>
    <?php include('../app/views/admin/layout/footer.php'); ?>
    <script>
document.querySelectorAll('input[type="file"]').forEach(input => {
    input.addEventListener('change', function () {
        let file = this.files[0];
        let preview = document.getElementById('preview' + this.id.replace('imageInput', ''));
        
        if (file) {
            let reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
});

    </script>
</body>
</html>