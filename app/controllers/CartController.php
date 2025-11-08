<?php
require_once "../app/models/Product.php";
require_once "../app/models/Cart.php";
class CartController {
    // Hiển thị giỏ hàng
    public function index() {
        $cartModel = new Cart();
        if(isset($_SESSION['user'])){
            $carts = $cartModel->getCartByUserId($_SESSION['user']['id']); // Lấy giỏ hàng từ database
        }
        require_once "../app/views/user/cart.php";
    }
    public function checkout(){
        $cartModel = new Cart();
        if(isset($_SESSION['user'])){
            $carts = $cartModel->getCartByUserId($_SESSION['user']['id']); // Lấy giỏ hàng từ database
        }
        require_once "../app/views/user/checkout.php";
    }
    // Thêm sản phẩm vào giỏ hàng
    public function add() {
    
        $productModel = new Product();
        $product = $productModel->getProductById($_GET['product_id']);
    
        if ($product) {
            $product_id = $product['product_id'];
            if(isset($_POST['quantity'])){
                $quantity = $_POST['quantity'];
                if (isset($_SESSION['user'])) { 
                    // Nếu đã đăng nhập, lưu vào database
                    $cartModel = new Cart();
                    $cartModel->addtoCart(
                        $_SESSION['user']['id'],
                        $product['id'],
                        $product['name'],
                        $product['price'],
                        $product['image'],
                        $quantity
                    );
                } else {
                    if(isset($_GET['product_id']) && is_numeric($_GET['product_id'])) {
                        $product_id = $_GET['product_id'];
                    
                    
                        $_SESSION['cart'][$product_id] = [
                            'id' => $product_id,
                            'name' => $product['name'],
                            'price' => $product['price'],
                            'image' => $product['image'],
                            'quantity' => $quantity
                        ];
                    }                
            };
            } else {
                if (isset($_SESSION['user'])) { 
                    // Nếu đã đăng nhập, lưu vào database
                    $cartModel = new Cart();
                    $cartModel->addtoCart(
                        $_SESSION['user']['id'],
                        $product['id'],
                        $product['name'],
                        $product['price'],
                        $product['image'],
                        1
                    );
                } else {
                    if(isset($_GET['product_id']) && is_numeric($_GET['product_id'])) {
                        $product_id = $_GET['product_id'];
                    
                    
                        $_SESSION['cart'][$product_id] = [
                            'id' => $product_id,
                            'name' => $product['name'],
                            'price' => $product['price'],
                            'image' => $product['image'],
                            'quantity' => 1
                        ];
                    }                
            }
            }
    }
    
        header("Location: index.php?controller=cart&action=index");
        exit();
    }
    

    // Cập nhật số lượng sản phẩm trong giỏ hàng
    public function update() {
        if (isset($_POST['product_id']) && isset($_POST['quantity']) && is_numeric($_POST['quantity'])) {
            $product_id = $_POST['product_id'];
            $quantity = $_POST['quantity'];

            $cartModel = new Cart();

            if ($quantity > 0) {
                $cartModel->updatetoCart($product_id, $quantity);
            } else {
                $cartModel->removeFromCart($_SESSION['user']['id'], $product_id);
            }
        }

        header("Location: index.php?controller=cart&action=index");
    }

    // Tăng số lượng sản phẩm
    public function plus() {
        if (isset($_GET['product_id']) && is_numeric($_GET['product_id'])) {
            $product_id = $_GET['product_id'];

            $cartModel = new Cart();
            if(isset($_SESSION['user'])){
            $cartModel->increaseQuantity($_SESSION['user']['id'], $product_id);
            }
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity'] += 1;
            }   
        }

        header("Location: index.php?controller=cart&action=index");
    }

    // Giảm số lượng sản phẩm
    public function mintus() {
        if (isset($_GET['product_id']) && is_numeric($_GET['product_id'])) {
            $product_id = $_GET['product_id'];

            $cartModel = new Cart();
            if(isset($_SESSION['user'])){
                $cartModel->decreaseQuantity($_SESSION['user']['id'], $product_id);
                }
                if (isset($_SESSION['cart'][$product_id])) {
                    $_SESSION['cart'][$product_id]['quantity'] -= 1;
                    if($_SESSION['cart'][$product_id]['quantity'] <= 0){
                        unset($_SESSION['cart'][$product_id]);
                    }
                }   
        }

        header("Location: index.php?controller=cart&action=index");
    }

    // Xóa sản phẩm khỏi giỏ hàng
    public function remove() {
        if (isset($_GET['product_id']) && is_numeric($_GET['product_id'])) {
            $product_id = $_GET['product_id'] ;
            $cartModel = new Cart();
            if(isset($_SESSION['user'])){
            $cartModel->removeFromCart($_SESSION['user']['id'], $_GET['product_id']);
            } else {
                unset($_SESSION['cart'][$product_id]);
            }
        }
        header("Location: index.php?controller=cart&action=index");
        exit();
    }

    // Xóa toàn bộ giỏ hàng
    public function clear() {
        $cartModel = new Cart();
        if(isset($_SESSION['user'])){
        $cartModel->clearCart($_SESSION['user']['id']);
        }
        else {
            unset($_SESSION['cart']);
        }

        header("Location: index.php?controller=cart&action=index");
    }
}
?>
