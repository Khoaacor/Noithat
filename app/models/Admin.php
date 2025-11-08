<?php
require_once "../core/Database.php";

    class Admin extends Database{
        public function getUser(){
            $stmt = $this->conn->prepare("SELECT * FROM users WHERE role = 'customer'");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        public function getAdmin(){
            $stmt = $this->conn->prepare("SELECT * FROM users WHERE role = 'admin'");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        public function getProduct(){
            $stmt = $this->conn->prepare("SELECT * FROM products limit 3");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        public function getCategories() {
            $sql = "SELECT c.category_id, c.category_name, c.category_description, COUNT(p.id) AS product_count 
                    FROM categories c
                    LEFT JOIN products p ON c.category_id = p.category_id
                    GROUP BY c.category_id, c.category_name, c.category_description";
            return $this->conn->query($sql)->fetchAll();
        }
        public function getProducts(){
            $stmt = $this->conn->prepare("SELECT products.*, categories.category_name FROM products JOIN categories ON products.category_id = categories.category_id");            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        public function getComments() {
            $stmt = $this->conn->prepare("
                SELECT reviews.*, products.image, users.firstname, users.lastname
                FROM reviews
                JOIN products ON reviews.product_id = products.id
                JOIN users ON reviews.user_id = users.id
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }         
        public function getBills() {
            $stmt = $this->conn->prepare("
                SELECT 
                    bill.ID_hd, 
                    bill.user_id, 
                    bill.firstname, 
                    bill.lastname, 
                    bill.country, 
                    bill.address, 
                    bill.city, 
                    bill.state, 
                    bill.zipcode, 
                    bill.phone, 
                    bill.email, 
                    bill.notes, 
                    bill.shipping, 
                    bill.total, 
                    bill.payment_method, 
                    bill.created_at, 
                    bill.status,
                    GROUP_CONCAT(billdetail.product_name SEPARATOR ', ') AS products,
                    GROUP_CONCAT(billdetail.product_quantity SEPARATOR ', ') AS quantities,
                    GROUP_CONCAT(billdetail.product_price SEPARATOR ', ') AS prices,
                    SUM(billdetail.product_quantity) AS total_quantity
                FROM bill
                JOIN billdetail ON bill.ID_hd = billdetail.ID_hd
                GROUP BY bill.ID_hd, bill.user_id, bill.firstname, bill.lastname, bill.country, 
                         bill.address, bill.city, bill.state, bill.zipcode, bill.phone, bill.email, 
                         bill.notes, bill.shipping, bill.total, bill.payment_method, bill.created_at, bill.status
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }                     
        public function getUserIdFromBill($ID_hd) {
            $stmt = $this->conn->prepare("
                SELECT users.* FROM bill 
                JOIN users ON bill.user_id = users.id
                WHERE bill.ID_hd = ?
            ");
            $stmt->execute([$ID_hd]);
            return $stmt->fetch(PDO::FETCH_ASSOC); // Lấy thông tin của user
        }
        
        public function getBilldetail($ID_hd) {
            $stmt = $this->conn->prepare("
                SELECT * 
                FROM bill 
                INNER JOIN billdetail ON bill.ID_hd = billdetail.ID_hd
                WHERE bill.ID_hd = ?
            ");
            $stmt->execute([$ID_hd]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC); // Sử dụng fetchAll để lấy tất cả các dòng liên quan
        }
        // users
        public function getUserid($id){
            $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        public function editUserid($role , $id){
            $stmt = $this->conn->prepare("UPDATE users SET role = ? WHERE id = ?");
            $stmt->execute([$role, $id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        public function delUserid($id){
            $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
            return $stmt->execute([$id]);
        }
        // categories
        public function getCategoriesid($id_cate){
            $stmt = $this->conn->prepare("SELECT * FROM categories WHERE category_id = ?");
            $stmt->execute([$id_cate]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        public function editCategoriesid($category_id, $category_name, $category_description) {
            $stmt = $this->conn->prepare("UPDATE categories SET category_name = ?, category_description = ? WHERE category_id = ?");
            return $stmt->execute([$category_name, $category_description, $category_id]);
        }        
        public function delCategoriesid($id) {
            // Xóa tất cả sản phẩm thuộc danh mục trước
            $stmt1 = $this->conn->prepare("DELETE FROM products WHERE category_id = ?");
            $stmt1->execute([$id]);
        
            // Sau đó xóa danh mục
            $stmt2 = $this->conn->prepare("DELETE FROM categories WHERE category_id = ?");
            return $stmt2->execute([$id]);
        }        
        public function addCategoriesid( $category_name, $category_description){
            $stmt = $this->conn->prepare("INSERT INTO categories ( category_name, category_description) VALUES ( ?, ?, ?)");
            return $stmt->execute([ $category_name, $category_description]);
        }
        public function addProductid( $name, $price, $description, $category_id, $stock, $image, $image_1, $image_2, $image_3){
            $stmt = $this->conn->prepare("INSERT INTO products ( name, price, description, category_id, stock, image, image_1, image_2, image_3) VALUES ( ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            return $stmt->execute([ $name, $price, $description, $category_id, $stock, $image, $image_1, $image_2, $image_3]);
        }
        public function getProductById($id) {
            $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC); // Lấy dữ liệu dưới dạng mảng kết hợp
        }        
        public function editProductid($name, $price, $description, $category_id, $stock, $image,$image_1,$image_2,$image_3, $id){
            $stmt = $this->conn->prepare("UPDATE products SET name = ?, price = ?, description = ?, category_id = ?, stock = ?, image = ?, image_1 = ?, image_2 = ?, image_3 = ? WHERE id = ?");
            return $stmt->execute([$name, $price , $description, $category_id, $stock, $image,$image_1,$image_2,$image_3, $id]);
        }
        public function delProductid($id){
            $stmt = $this->conn->prepare("DELETE FROM products WHERE id = ?");
            return $stmt->execute([$id]);
        }
        public function delCommentid($id){
            $stmt = $this->conn->prepare("DELETE FROM reviews where id = ?");
            return $stmt->execute([$id]);
        }
    }

?>