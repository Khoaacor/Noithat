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
    <h3><b>Pages</b> <a href="">/ Users</a></h3>
    <h2>Users</h2>
    </div>
    <div class="search">
        <input type="text" placeholder="Type here...">
    </div>
    </nav>
    <div class="user">
        <h2>Users</h2>
        <table>
            <tr>
                <th></th>
                <th>USER</th>
                <th>FUNCTION</th>
                <th>STATUS</th>
                <th>CREATED</th>
                <th></th>
            </tr>
            <?php foreach($users as $user): ?>
            <tr>
                <td><a onclick="return confirm('Bạn chắc chắn muốn xóa đúng không ?')" href="index.php?controller=admin&action=delete&id=<?php echo $user['id']; ?>">Delete</a></td>
                <td style="width:450px;"><div><img src="../public/assets/images/<?php echo $user['image']; ?>"><p><b><?php echo $user['firstname'] . ' ' . $user['lastname'] ?></b><br> <?php echo $user['email'] ?></p></div></td>
                <td><b>Role</b><br> <strong><?php echo $user['role'] ?></strong></td>
                <td><em style="background-image: linear-gradient(310deg, #627594, #a8b8d8);">OFFLINE</em></td>
                <td><?php echo date('d/m/Y', strtotime($user['created'])); ?></td>
                <td><a href="index.php?controller=admin&action=edit&id=<?php echo $user['id'] ?>">Edit</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <div class="user">
        <h2>Admins</h2>
        <table>
            <tr>
                <th></th>
                <th>ADMIN</th>
                <th>FUNCTION</th>
                <th>STATUS</th>
                <th>CREATED</th>
                <th></th>
            </tr>
            <?php foreach($admins as $admin): ?>
            <tr>
                <td><?php if($admin['id'] !== $_SESSION['user']['id']){ ?><a onclick="return comfirm('Bạn chắc chắn muốn xóa đúng không ?')" href="index.php?controller=admin&action=delet&id=<?php echo $admin['id']; ?>">Delete</a><?php } ?></td>
                <td style="width:450px;"><div><img src="../public/assets/images/<?php echo $admin['image']; ?>"><p><b><?php echo $admin['firstname'] . ' ' . $admin['lastname'] ?></b><br> <?php echo $admin['email'] ?></p></div></td>
                <td><b>Role</b><br> <strong><?php echo $admin['role'] ?></strong></td>
                <td><em>ONLINE</em></td>
                <td><?php echo date('d/m/Y', strtotime($admin['created'])); ?></td>
                <td><a href="index.php?controller=admin&action=edit&id=<?php echo $admin['id'] ?>">Edit</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    </div>
    <?php include ('../app/views/admin/layout/footer.php'); ?>
</body>
</html>