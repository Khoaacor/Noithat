<?php
require_once "../core/Database.php";

class Home extends Database {
    public function getFour() {
        $stmt = $this->conn->prepare("SELECT * FROM products limit 4");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>