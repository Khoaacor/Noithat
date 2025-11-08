<?php
require_once "../core/Database.php";

class Cart extends Database {
    // Lấy giỏ hàng của user
    public function getCartByUserId($user_id) {
        $stmt = $this->conn->prepare("SELECT * FROM cart WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Thêm sản phẩm vào giỏ hàng (nếu có rồi thì tăng số lượng)
    public function addtoCart($user_id, $product_id, $product_name, $product_price, $product_image, $product_quantity) {
        $stmt = $this->conn->prepare("SELECT * FROM cart WHERE user_id = :user_id AND product_id = :product_id");
        $stmt->execute(['user_id' => $user_id, 'product_id' => $product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($product) {
            // Nếu sản phẩm đã có, tăng số lượng
            return $this->increaseQuantity($user_id, $product_id);
        } else {
            // Nếu chưa có, thêm sản phẩm mới
            $stmt = $this->conn->prepare("INSERT INTO cart (user_id, product_id, product_name, product_price, product_image, product_quantity) 
                                          VALUES (:user_id, :product_id, :product_name, :product_price, :product_image, :product_quantity)");
            return $stmt->execute([
                'user_id' => $user_id,
                'product_id' => $product_id,
                'product_name' => $product_name,
                'product_price' => $product_price,
                'product_image' => $product_image,
                'product_quantity' => $product_quantity
            ]);
        }
    }

    // Cập nhật số lượng sản phẩm
    public function updatetoCart($product_id, $product_quantity) {
        $stmt = $this->conn->prepare("UPDATE cart SET product_quantity = :product_quantity WHERE product_id = :product_id");
        return $stmt->execute([
            'product_id' => $product_id,
            'product_quantity' => $product_quantity
        ]);
    }

    // Tăng số lượng sản phẩm
    public function increaseQuantity($user_id, $product_id) {
        $stmt = $this->conn->prepare("UPDATE cart SET product_quantity = product_quantity + 1 WHERE user_id = :user_id AND product_id = :product_id");
        return $stmt->execute(['user_id' => $user_id, 'product_id' => $product_id]);
    }

    // Giảm số lượng sản phẩm (nếu = 1 thì xóa luôn)
    public function decreaseQuantity($user_id, $product_id) {
        $stmt = $this->conn->prepare("SELECT product_quantity FROM cart WHERE user_id = :user_id AND product_id = :product_id");
        $stmt->execute(['user_id' => $user_id, 'product_id' => $product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($product && $product['product_quantity'] > 1) {
            $stmt = $this->conn->prepare("UPDATE cart SET product_quantity = product_quantity - 1 WHERE user_id = :user_id AND product_id = :product_id");
            return $stmt->execute(['user_id' => $user_id, 'product_id' => $product_id]);
        } else {
            return $this->removeFromCart($user_id, $product_id);
        }
    }

    // Xóa sản phẩm khỏi giỏ hàng
    public function removeFromCart($user_id, $product_id) {
        $stmt = $this->conn->prepare("DELETE FROM cart WHERE user_id = :user_id AND product_id = :product_id");
        return $stmt->execute(['user_id' => $user_id, 'product_id' => $product_id]);
    }

    // Xóa toàn bộ giỏ hàng
    public function clearCart($user_id) {
        $stmt = $this->conn->prepare("DELETE FROM cart WHERE user_id = :user_id");
        return $stmt->execute(['user_id' => $user_id]);
    }
}
?>
