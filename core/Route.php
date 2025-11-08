<?php
require_once "../app/controllers/HomeController.php";
require_once "../app/controllers/ProductController.php";
require_once "../app/controllers/UserController.php";
require_once "../app/controllers/AdminController.php";
require_once "../app/controllers/WishlistController.php";
require_once "../app/controllers/CartController.php";
require_once "../app/controllers/BillController.php";

$controller = isset($_GET['controller']) ? $_GET['controller'] : 'home';
$action = isset($_GET['action']) ? $_GET['action'] : 'file404';

// Danh sách các controller hợp lệ
$controllers = [
    'home' => new HomeController(),
    'product' => new ProductController(),
    'user' => new UserController(),
    'admin' => new AdminController(),
    'wishlist' => new WishlistController(),
    'cart' => new CartController(),
    'bill' => new BillController(),
];

// Kiểm tra nếu controller tồn tại trong danh sách
if (array_key_exists($controller, $controllers)) {
    $controllerInstance = $controllers[$controller];

    // Kiểm tra nếu phương thức tồn tại trong controller
    if (method_exists($controllerInstance, $action)) {
        $controllerInstance->$action();
    } else {
       require_once "../404.php";
    }
} else {
    require_once "../404.php";
}
?>
