<?php
require_once "../core/Database.php";

class Product extends Database {
    // Lấy tất cả sản phẩm
    public function getAllProducts() {
        $stmt = $this->conn->prepare("SELECT * FROM products ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy thông tin sản phẩm theo ID
    public function getProductById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Lấy sản phẩm liên quan cùng danh mục (trừ sản phẩm hiện tại)
    public function getRelatedProducts($category_id, $current_product_id, $limit = 4) {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE category_id = :category_id AND id != :id LIMIT :limit");
        $stmt->bindValue(':category_id', $category_id, PDO::PARAM_INT);
        $stmt->bindValue(':id', $current_product_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getwishlist($product_id,$user_id){
        $stmt = $this->conn->prepare("INSERT INTO wishlist (product_id, user_id) VALUES(:product_id, :user_id)");
        $stmt->bindValue(':product_id', $product_id, PDO::PARAM_INT);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        if ($stmt->execute()) {
            return true; // Thành công
        } else {
            return false; // Lỗi
        }
    }
    public function isInWishlist($product_id, $user_id) {
        $stmt = $this->conn->prepare("SELECT * FROM wishlist WHERE product_id = :product_id AND user_id = :user_id");
        $stmt->execute([
            'product_id' => $product_id,
            'user_id' => $user_id
        ]);
        return $stmt->rowCount() > 0; // Nếu có sản phẩm, trả về true
    }
    public function getUserWishlist($user_id) {
        $stmt = $this->conn->prepare("SELECT products.* FROM wishlist 
            JOIN products ON wishlist.product_id = products.id
            WHERE wishlist.user_id = :user_id");
        $stmt->execute(['user_id' => $user_id]);
        $wishlist = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $wishlist ?: []; // Trả về mảng rỗng nếu không có dữ liệu
    }
    public function searchPrice($min_price, $max_price){
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE price between :min_price AND :max_price ORDER BY price ASC");
        $stmt->execute(['min_price'=>$min_price,'max_price'=>$max_price]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function searchName($name) {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE name LIKE :name ORDER BY name ASC");
        $stmt->execute(['name' => "%$name%"]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
