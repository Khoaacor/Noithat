<?php
require_once "../core/Database.php";

class Review extends Database {
    // Lấy danh sách đánh giá của sản phẩm
    public function getReviewsByProductId($product_id) {
        $stmt = $this->conn->prepare("SELECT reviews.*, users.id, users.image FROM reviews 
        JOIN users ON reviews.user_id = users.id 
        WHERE reviews.product_id = :product_id ORDER BY created_at DESC");
        $stmt->execute(['product_id' => $product_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }    

    // Thêm đánh giá mới
    public function addReview($product_id, $user_id, $rating, $comment, $fullname, $email) {
        $stmt = $this->conn->prepare("INSERT INTO reviews (product_id, user_id, rating, comment, fullname, email) 
        VALUES (:product_id, :user_id, :rating, :comment , :fullname, :email)");
        return $stmt->execute([
            'product_id' => $product_id,
            'user_id' => $user_id,
            'rating' => $rating,
            'comment' => $comment,
            'fullname' =>$fullname,
            'email' => $email
        ]);
    }
}
?>
