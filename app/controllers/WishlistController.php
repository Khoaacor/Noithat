<?php
require_once "../app/models/Wishlist.php";
class WishlistController {
    public function wishlist() {
        $wishlistModel = new Wishlist();

        // ✅ Nếu chưa đăng nhập, lấy danh sách từ SESSION
        if (!isset($_SESSION['user'])) {
            if (!isset($_SESSION['wishlist']) || empty($_SESSION['wishlist'])) {
                header("Location: index.php?controller=user&action=love");
                exit();
            }

            $wishlists = $wishlistModel->getWishlistFromSession();
        } else {
            $user_id = $_SESSION['user']['id'];
            $wishlists = $wishlistModel->getUserWishlist($user_id);
        }

        require '../app/views/user/love.php';
    }

    public function add() {
        $wishlistModel = new Wishlist();
        $product_id = $_GET['id'] ?? null;

        if (!$product_id || !is_numeric($product_id)) {
            echo "ID sản phẩm không hợp lệ!";
            return;
        }

        if (!isset($_SESSION['user'])) {
            if (!isset($_SESSION['wishlist'])) {
                $_SESSION['wishlist'] = [];
            }
            $_SESSION['wishlist'][] = ["Product_id" => $product_id];
            if (!in_array($product_id, $_SESSION['wishlist'])) {
                $_SESSION['wishlist'][] = $product_id;
            }
        } else {
            $user_id = $_SESSION['user']['id'];

            if (!$wishlistModel->isInWishlist($product_id, $user_id)) {
                $wishlistModel->addToWishlist($product_id, $user_id);
            }
        }

        header("Location: index.php?controller=wishlist&action=wishlist");
        exit();
    }
    public function clear(){
        if(!isset($_SESSION['user'])){
            unset($_SESSION['wishlist']);
            header("Location: index.php?controller=wishlist&action=wishlist");
            exit();
        } else{
        $wishlistModel = new Wishlist();
        $wishlistModel->clearwishlist();
        unset($_SESSION['wishlist']);
        header("Location:index.php?controller=wishlist&action=wishlist");
        exit();
        }
    }
    public function remove(){
        if(isset($_GET['product_id']) && is_numeric($_GET['product_id'])){
            $product_id = (int) $_GET['product_id']; // Ép kiểu thành số nguyên
            print_r($product_id);
            if(!isset($_SESSION['user']['id'])){
            if (isset($_SESSION['wishlist']) && isset($_SESSION['wishlist'][$product_id])) {
                foreach ($_SESSION['wishlist'] as $key => $item) {
                    if ($item == $product_id) {
                        unset($_SESSION['wishlist'][$key]); // Xóa tất cả product_id trùng
                    }
                }
                header("location:index.php?controller=wishlist&action=wishlist");
                exit();
            }
            else {
                $user_id = $_SESSION['user']['id'];
                $wishlistModel = new Wishlist();
                $wishlistModel->removeFromWishlist($product_id, $user_id);
                header("location:index.php?controller=wishlist&action=wishlist");
                exit();
            }
            }
        }
    }  
}
?>