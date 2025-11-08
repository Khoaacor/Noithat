<?php
require_once "../app/models/User.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
class UserController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }
    public function profile(){
        require_once('../app/views/user/profile.php');
    }
    public function love(){
        require_once('../app/views/user/love.php');
    }
    // Hiển thị form đăng ký
    public function registerForm() {
        require_once "../app/views/user/register.php";
    }

    // Xử lý đăng ký
    public function register() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $firstname = $_POST['firstname'];
            $lastname = $_POST['lastname'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            if (empty($firstname) || empty($lastname) || empty($email) || empty($password)) {
                echo "<script>alert('Please enter complete information !'); history.back();</script>";
                exit();
            }
            if ($this->userModel->checkEmailExists($email)) {
                echo "<script>alert('Email already exists !'); history.back();</script>";
                return;
            }
            if(strlen($password) < 6){
                echo "<script>alert('Password must be over 6 characters !'); history.back();</script>";
                exit();

            } else {
            if ($this->userModel->register($firstname,$lastname,  $email, $password)) {
                header("Location: index.php?controller=user&action=loginForm");
            } else {
                echo "Đăng ký thất bại!";
            }
        }
        }
    }

    // Hiển thị form đăng nhập
    public function loginForm() {
        require_once "../app/views/user/login.php";
    }

    // Xử lý đăng nhập
    public function login() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $email = $_POST['email'];
            $password = $_POST['password'];
            if (empty($email) || empty($password)) {
                echo "<script>alert('Please enter complete information !'); history.back();</script>";
                exit();
            }
            $user = $this->userModel->login($email, $password);
            if ($user) {
                $_SESSION['user'] = $user;
                if($_SESSION['user']['role'] == 'admin'){
                header("Location: index.php?controller=admin&action=home");
                } else {
                header("Location: index.php?controller=home&action=home");
                }
             } else {
                echo "<script>alert('Wrong email or password !'); history.back();</script>";
            }
    }
    }
    // Đăng xuất
    public function logout() {
        session_destroy();
        header("Location: index.php?controller=home&action=home");
    }
    public function save(){
        if(isset($_POST['save']) && isset($_POST['id']) && is_numeric($_POST['id'])){
            $id = intval($_POST['id']); // Chuyển id về số nguyên để tránh lỗi SQL

            // Kiểm tra và lọc dữ liệu đầu vào
            $firstname = isset($_POST['firstname']) ? trim($_POST['firstname']) : '';
            $lastname = isset($_POST['lastname']) ? trim($_POST['lastname']) : '';
            $birthday = isset($_POST['birthday']) ? $_POST['birthday'] : null;
            $gender = isset($_POST['gender']) ? $_POST['gender'] : null;
            $email = isset($_POST['email']) ? filter_var($_POST['email'], FILTER_SANITIZE_EMAIL) : '';
            $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
            $number = isset($_POST['number']) ? trim($_POST['number']) : '';
            $street = isset($_POST['street']) ? trim($_POST['street']) : '';
            $state = isset($_POST['state']) ? trim($_POST['state']) : '';
            $city = isset($_POST['city']) ? trim($_POST['city']) : '';
            $country = isset($_POST['country']) ? trim($_POST['country']) : '';
            
            $_SESSION['user']['firstname'] = $firstname;
            $_SESSION['user']['lastname'] = $lastname;
            $_SESSION['user']['birthday'] = $birthday;
            $_SESSION['user']['gender'] = $gender;
            $_SESSION['user']['email'] = $email;
            $_SESSION['user']['phone'] = $phone;
            $_SESSION['user']['number'] = $number;
            $_SESSION['user']['street'] = $street;
            $_SESSION['user']['state'] = $state;
            $_SESSION['user']['city'] = $city;
            $_SESSION['user']['country'] = $country;
            $this->userModel->saveUser($firstname, $lastname, $birthday, $gender, $email, $phone, $number, $street, $state, $city, $country, $id);
            header("Location:index.php?controller=user&action=profile");
            exit();
        }
    }
}
?>
