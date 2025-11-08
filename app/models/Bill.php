<?php
require_once "../core/Database.php";

class Bill extends Database {
    public function getBill(){
        if(isset($_SESSION['user']['id'])){
        $stmt = $this->conn->prepare("SELECT * FROM bill WHERE user_id = ?");
        $stmt->execute([$_SESSION['user']['id']]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
    public function insertBill($data) {
        $stmt = $this->conn->prepare("INSERT INTO bill (ID_hd,user_id, firstname, lastname, country, address, city, state, zipcode, phone, email, notes, shipping, total, payment_method) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['ID_hd'],$data['user_id'], $data['firstname'], $data['lastname'], $data['country'], 
            $data['address'], $data['city'], $data['state'], $data['zipcode'], 
            $data['phone'], $data['email'], $data['notes'], $data['shipping'], 
            $data['total'], $data['payment_method']
        ]);
    }

    public function insertBillDetail($ID_hd, $products) {
        $sql = "INSERT INTO billdetail (ID_hd, product_name, product_price, product_quantity) 
                VALUES (:ID_hd, :product_name, :product_price, :product_quantity)";
        
        $stmt = $this->conn->prepare($sql);
    
        foreach ($products as $checkout) {
            $checkout = (array) $checkout;
    
            if (!isset($checkout['product_name'], $checkout['product_price'], $checkout['product_quantity'])) {
                continue; // Bỏ qua sản phẩm bị thiếu dữ liệu
            }
    
            $stmt->execute([
                ':ID_hd' => $ID_hd,
                ':product_name' => $checkout['product_name'],
                ':product_price' => $checkout['product_price'],
                ':product_quantity' => $checkout['product_quantity']
            ]);
        }
    }    
    public function clearCart() {
        $stmt = $this->conn->prepare("DELETE FROM cart WHERE user_id = ?");
        return $stmt->execute([$_SESSION['user']['id']]);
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
}
?>
