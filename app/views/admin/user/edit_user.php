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
    <form method="post" class="edit" action="index.php?controller=admin&action=edit">
        <h2>Edit User</h2>
        <input type="hidden" name="id" value="<?php echo $id; ?>" >
        <input disabled type="text" value="<?php echo $edits['firstname'] . ' ' . $edits['lastname']; ?>"><br>
        <input disabled type="email" value="<?php echo $edits['email'] ?>"><br>
        <select name="role">
        <option value="admin" <?= (isset($edits['role']) && $edits['role'] == 'admin') ? 'selected' : '' ?>>Admin</option>
        <option value="customer" <?= (isset($edits['role']) && $edits['role'] == 'customer') ? 'selected' : '' ?>>Customer</option>
        </select><br>
        <button name="edit_user" type="submit">EDIT</button>
    </form>
    </div>
    <?php include('../app/views/admin/layout/footer.php'); ?>
</body>
</html>