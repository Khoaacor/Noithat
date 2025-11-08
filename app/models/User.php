<?php
require_once "../core/Database.php";

class User extends Database {
    // Đăng ký người dùng
    public function register($firstname,$lastname, $email, $password) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO users (firstname,lastname, email, password) VALUES (:firstname,:lastname, :email, :password)");
        return $stmt->execute(['firstname' => $firstname,'lastname' => $lastname, 'email' => $email, 'password' => $hashedPassword]);
    }

    // Kiểm tra email tồn tại
    public function checkEmailExists($email) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Đăng nhập
    public function login($email, $password) {
        $user = $this->checkEmailExists($email);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
    public function saveUser($firstname, $lastname, $birthday, $gender, $email, $phone, $number, $street, $state, $city, $country, $id){
        $stmt = $this->conn->prepare("UPDATE users SET firstname = ?, lastname = ?, birthday = ?, gender = ?, email = ?, phone = ?, number = ?, street = ?, state = ?, city = ?, country = ? WHERE id = ?");
        $stmt->execute([$firstname, $lastname, $birthday, $gender, $email, $phone, $number, $street, $state, $city, $country, $id]);
    }
}
?>
