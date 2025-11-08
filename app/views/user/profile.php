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
    <title>PROFILE - SHOP KHOAACOR</title>
</head>
<body>
    <?php include('../app/views/layout/header.php'); ?>
    <div class="profile">
    <div class="avatar">
        <div class="image1">
            <div>
                <img src="../public/assets/images/<?php echo $_SESSION['user']['image'] ?>">
            </div>
            <h2><?php echo $_SESSION['user']['firstname'] . ' ' . $_SESSION['user']['lastname'];  ?></h2> 
            <h3><?php echo $_SESSION['user']['email'] ?></h3>
            <a href="https://www.facebook.com/nnhkhoaa280423" target="_blank"><i style= " vertical-align:middle;  margin-top:-5px;" class='bx bxs-user-plus'></i> Connect</a>
            <a href="https://www.messenger.com/e2ee/t/7534212780009372/?locale=vi_VN" target="_blank"><i style="vertical-align:middle;  margin-top:0px;" class='bx bxs-message-rounded'></i> Send Message</a><br>
            <button><?php echo $_SESSION['user']['role'] ?></button>
        </div>
    </div>
        <form action="index.php?controller=user&action=save" method="POST" class="infors">
            <input type="hidden" name="id" value=<?php echo $_SESSION['user']['id']; ?>>
            <h2 style="margin:20px 0 -35px 20px; font-size:20px;">General information</h2>
            <h3 style="float:right; margin:0 20px; font-size:15px;"> <?php echo date("H:i:m d/m/Y", strtotime($_SESSION['user']['created'])); ?></h3>
            <div class="inputs">
                <div><label for="">First Name</label><br><input name="firstname"  value="<?php echo isset($_SESSION['user']['firstname']) ? $_SESSION['user']['firstname'] : ''; ?>" placeholder="Enter your first name" type="text"></div>
                <div><label for="">Last Name</label><br><input  name="lastname" value="<?php echo isset($_SESSION['user']['lastname']) ? $_SESSION['user']['lastname'] : ''; ?>" placeholder="Enter your last name" type="text"></div>
                <div><label for="">Birthday</label><br><input   name="birthday" type="date" value="<?php echo isset($_SESSION['user']['birthday']) ? $_SESSION['user']['birthday'] : ''; ?>" ></div>
                <div><label for="">Gerder</label><br>
                <select name="gender">
                <option value="male" <?php echo (isset($_SESSION['user']['gender']) && $_SESSION['user']['gender'] == 'male') ? 'selected' : ''; ?>>Male</option>
                <option value="female" <?php echo (isset($_SESSION['user']['gender']) && $_SESSION['user']['gender'] == 'female') ? 'selected' : ''; ?>>Female</option>
                <option value="other" <?php echo (isset($_SESSION['user']['gender']) && $_SESSION['user']['gender'] == 'other') ? 'selected' : ''; ?>>Other</option>
                </select>
                </div>
                <div><label for="">Email</label><br><input name="email" type="email" value="<?php echo isset( $_SESSION['user']['email']) ? $_SESSION['user']['email'] : ''; ?>" placeholder="name@gmail.com"></div>
                <div><label for="">Phone</label><br><input name="phone" type="phone" value="<?php echo isset( $_SESSION['user']['phone']) ? $_SESSION['user']['phone'] : ''; ?>" placeholder="+12-345 678 910"></div>
            </div>
            <h2 style="margin:-20px 0 -20px 20px; font-size:20px;">Address</h2>
            <div class="address">
                    <div><label for="">Number</label><br><input type="text"  name="number" value="<?php echo isset($_SESSION['user']['number']) ? $_SESSION['user']['number'] : ''; ?>" placeholder="No."></div>
                    <div><label for="">Street</label><br><input type="text"  name="street" value="<?php echo isset($_SESSION['user']['street']) ? $_SESSION['user']['street'] : ''; ?>" placeholder="Enter your Street"></div>
                    <div><label for="">State</label><br><input type="text"   name="state" value="<?php echo isset($_SESSION['user']['state']) ? $_SESSION['user']['state'] : ''; ?>" placeholder="State"></div>
                    <div><label for="">City</label><br><input type="text"    name="city" value="<?php echo isset($_SESSION['user']['city']) ? $_SESSION['user']['city'] : ''; ?>" placeholder="City"></div>
                    <div><label for="">Country</label><br><input type="text" name="country" value="<?php echo isset($_SESSION['user']['country']) ? $_SESSION['user']['country'] : 'Việt Nam'; ?>"  placeholder="Country" value="Việt Nam"></div>
                    <div><label for="">ZIP</label><br><input type="text"      value="<?php echo isset($_SESSION['user']['ZIP']) ? $_SESSION['user']['ZIP'] : ''; ?>" placeholder="ZIP"></div>
            </div>
            <button type="submit" name="save">Save</button>
        </form>
    </div>
</body>
</html>