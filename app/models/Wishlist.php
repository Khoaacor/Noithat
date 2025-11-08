<?php
require_once "../core/Database.php";
class Wishlist extends Database {
    // ✅ Thêm sản phẩm vào wishlist
    public function addToWishlist($product_id, $user_id = null) {
        if ($user_id) {
            // Người dùng đã đăng nhập, lưu vào database
            $stmt = $this->conn->prepare("INSERT INTO wishlist (product_id, user_id) VALUES(:product_id, :user_id)");
            return $stmt->execute([
                'product_id' => $product_id,
                'user_id' => $user_id
            ]);
        } else {
            // Người dùng chưa đăng nhập, lưu vào SESSION
            if (!isset($_SESSION['wishlist'])) {
                $_SESSION['wishlist'] = [];
            }

            if (!in_array($product_id, $_SESSION['wishlist'])) {
                $_SESSION['wishlist'][] = $product_id;
            }

            return true;
        }
    }

    // ✅ Kiểm tra sản phẩm đã có trong wishlist chưa
    public function isInWishlist($product_id, $user_id = null) {
        if ($user_id) {
            $stmt = $this->conn->prepare("SELECT * FROM wishlist WHERE product_id = :product_id AND user_id = :user_id");
            $stmt->execute([
                'product_id' => $product_id,
                'user_id' => $user_id
            ]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            return isset($_SESSION['wishlist']) && in_array($product_id, $_SESSION['wishlist']);
        }
    }

    // ✅ Lấy danh sách wishlist của user
    public function getUserWishlist($user_id = null) {
        if ($user_id) {
            // Nếu đã đăng nhập, lấy từ database
            $stmt = $this->conn->prepare("
                SELECT products.* FROM wishlist
                JOIN products ON wishlist.product_id = products.id 
                WHERE wishlist.user_id = :user_id
            ");
            $stmt->execute(['user_id' => $user_id]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: []; // Trả về mảng rỗng nếu không có dữ liệu
        } else {
            // Nếu chưa đăng nhập, lấy từ SESSION
            if (!isset($_SESSION['wishlist']) || empty($_SESSION['wishlist'])) {
                return [];
            }

            // Lấy thông tin sản phẩm từ database dựa vào danh sách trong session
            $placeholders = implode(',', array_fill(0, count($_SESSION['wishlist']), '?'));
            $stmt = $this->conn->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
            $stmt->execute($_SESSION['wishlist']);

            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        }
    }

    // ✅ Xóa sản phẩm khỏi wishlist
    public function removeFromWishlist($product_id, $user_id = null) {
        if ($user_id) {
            // Nếu đã đăng nhập, xóa khỏi database
            $stmt = $this->conn->prepare("DELETE FROM wishlist WHERE product_id = :product_id AND user_id = :user_id");
            return $stmt->execute([
                'product_id' => $product_id,
                'user_id' => $user_id
            ]);
        } else {
            // Nếu chưa đăng nhập, xóa khỏi SESSION
            if (isset($_SESSION['wishlist'])) {
                $_SESSION['wishlist'] = array_diff($_SESSION['wishlist'], [$product_id]);
            }
            return true;
        }
    }

    // ✅ Đồng bộ wishlist từ SESSION vào database khi người dùng đăng nhập
    public function syncSessionWishlistToDB($user_id) {
        if (!isset($_SESSION['wishlist']) || empty($_SESSION['wishlist'])) {
            return;
        }

        foreach ($_SESSION['wishlist'] as $product_id) {
            // Chỉ thêm nếu sản phẩm chưa có trong wishlist của user
            if (!$this->isInWishlist($product_id, $user_id)) {
                $this->addToWishlist($product_id, $user_id);
            }
        }

        // Xóa session sau khi đồng bộ
        unset($_SESSION['wishlist']);
    }
    public function getWishlistFromSession() {
        if (!isset($_SESSION['wishlist']) || !is_array($_SESSION['wishlist']) || empty($_SESSION['wishlist'])) {
            return [];
        }
    
        // Lọc chỉ lấy các ID hợp lệ
        $wishlistIds = array_filter($_SESSION['wishlist'], 'is_numeric');
    
        if (empty($wishlistIds)) {
            return [];
        }
    
        $placeholders = implode(',', array_fill(0, count($wishlistIds), '?'));
    
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE ID IN ($placeholders)");
        $stmt->execute(array_values($wishlistIds));
    
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function clearwishlist(){
        $stmt = $this->conn->prepare("DELETE FROM wishlist WHERE user_id = ?");
        $stmt->execute([$_SESSION['user']['id']]);
    }
}
?>
