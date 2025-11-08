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
    <h3><b>Pages</b> <a href="">/ Comments</a></h3>
    <h2>Comments</h2>
    </div>
    <div class="search">
        <input type="text" placeholder="Type here...">
    </div>
    </nav>
    <div class="comments">
    <h2>Comments</h2>
        <table>
            <tr>
                <th></th>
                <th>PRODUCTS</th>
                <th>USER</th>
                <th>RATING</th>
                <th>COMMENTS</th>
                <th>CREATED</th>
            </tr>
            <?php foreach($comments as $comment):?>
            <tr>
                <td><a href="index.php?controller=admin&action=delete&id_cmt=<?php echo $comment['id'] ?>">Delete</a></td>
                <td><img src="../public/assets/images/<?php echo $comment['image'] ?>"></td>
                <td><?php echo $comment['firstname'] . ' ' .$comment['lastname'] ?></td>
                <td><?php if($comment['rating'] == '5'){ ?>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <?php } elseif($comment['rating'] == '4'){ ?>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bx-star'></i>
                    <?php } elseif($comment['rating'] == '3'){ ?>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bx-star'></i>
                    <i class='bx bx-star'></i>
                    <?php } elseif($comment['rating'] == '2'){ ?>
                    <i class='bx bxs-star'></i>
                    <i class='bx bxs-star'></i>
                    <i class='bx bx-star'></i>
                    <i class='bx bx-star'></i>
                    <i class='bx bx-star'></i>
                    <?php } else { ?>
                        <i class='bx bxs-star'></i>
                        <i class='bx bx-star'></i>
                        <i class='bx bx-star'></i>
                        <i class='bx bx-star'></i>
                        <i class='bx bx-star'></i>
                    <?php } ?>

                </td>
                <td><?php echo $comment['comment'] ?></td>
                <td><?php echo date('H:m:s d/m/Y', strtotime($comment['created_at'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    </div>
    <?php include('../app/views/admin/layout/footer.php'); ?>
</body>
</html>