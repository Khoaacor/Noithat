<?php
require_once "../app/models/Home.php";
require_once "../app/models/Admin.php";
class AdminController{
    public $adminModel;

    public function __construct()
    {
        $this->adminModel = new Admin();
    }
    public function report(){
        header('Content-Type: application/json');
    
        $adminModel = new Admin();
        $bills = $adminModel->getBills(); // Lấy dữ liệu từ database
    
        echo json_encode($bills);
        exit;
    }    
    public function home(){
        $adminModel = new Admin();
        $product1 = $adminModel->getProduct();
        $users =$adminModel->getUser();
        $admins =$adminModel->getAdmin();
        $products = $adminModel->getProducts();
        $categories = $adminModel->getCategories();
        $bills = $adminModel->getBills();
        require_once('../app/views/admin/home/home.php');
    }
    public function user(){
        $adminModel = new Admin();
        $users =$adminModel->getUser();
        $admins =$adminModel->getAdmin();
        require_once('../app/views/admin/user/user.php');
    }
    public function categories(){
        $adminModel = new Admin();
        $categories = $adminModel->getCategories();
        require_once('../app/views/admin/product/categories.php');
    }
    public function products(){
        $adminModel = new Admin();
        $products = $adminModel->getProducts();
        require_once('../app/views/admin/product/product.php');
    }
    public function comments(){
        $adminModel = new Admin();
        $comments = $adminModel->getComments();
        require_once('../app/views/admin/product/comments.php');
    }
    public function bills(){
        $adminModel = new Admin();
        $bills = $adminModel->getBills();
        require_once('../app/views/admin/bill/bill.php');
    }
    public function billdetail(){
        $adminModel = new Admin();
        $ID_hd = $_GET['id'];
        $users = $adminModel->getUserIdFromBill($ID_hd); // Lấy `user_id` của hóa đơn
        $billdetails = $adminModel->getBilldetail($ID_hd); // Lấy chi tiết hóa đơn
        require_once "../app/views/admin/bill/billdetail.php";
    }
    public function edit() {
        $adminModel = new Admin();
        // Hiển thị user
        if (isset($_GET['id']) && is_numeric($_GET['id'])) {
            $id = $_GET['id'];
            $edits = $adminModel->getUserid($id);
            require_once "../app/views/admin/user/edit_user.php";
        }
    
        // Sửa user
        if (isset($_POST['edit_user']) && is_numeric($_POST['id'])) {
            $id = $_POST['id'];
            $role = $_POST['role'];
            $adminModel->editUserid($role, $id);
            if($id === $_SESSION['id']){
            $_SESSION['user']['id'] = $id;
            $_SESSION['user']['role'] = $role;
            }
            header('Location: index.php?controller=admin&action=user');
            exit();
        }
    
        // Hiển thị categories
        if (isset($_GET['id_cate']) && is_numeric($_GET['id_cate'])) {
            $id_cate = $_GET['id_cate'];
            $editcates = $adminModel->getCategoriesid($id_cate);
            require_once "../app/views/admin/product/edit_categories.php";
        }
    
        // Sửa categories
        if (isset($_POST['edit_cate']) && is_numeric($_POST['category_id'])) {
            $category_id = $_POST['category_id'];
            $category_name = $_POST['category_name'];
            $category_description = $_POST['category_description'];
            $adminModel->editCategoriesid($category_id, $category_name, $category_description);
            header('Location: index.php?controller=admin&action=categories');
            exit();
        }
    
        // Hiển thị sản phẩm
        if (isset($_GET['id_pro']) && is_numeric($_GET['id_pro'])) {
            $id = $_GET['id_pro'];
            $products = $adminModel->getProductById($id);
            require_once "../app/views/admin/product/edit_product.php";
        }
        // Sửa sản phẩm
        if (isset($_POST['edit_product']) && isset($_POST['id_pro']) && is_numeric($_POST['id_pro'])) {
            $id = $_POST['id_pro'];
            $name = $_POST['name'];
            $price = $_POST['price'];
            $description = $_POST['description'];
            $category_id = $_POST['category_id'];
            $stock = $_POST['stock'];
            
            // Xử lý ảnh chính
            if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] == 0) {
                $image = $_FILES['image']['name'];
                $target_path = "../public/assets/images/" . basename($image);
            
                if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                    $image = $_POST['old_image'];
                }
            } else {
                $image = $_POST['old_image'];
            }
            
            // Xử lý ảnh 1, 2, 3 (nếu có ảnh mới thì cập nhật, nếu không giữ nguyên ảnh cũ)
            $image_1 = !empty($_FILES['image_1']['name']) ? $_FILES['image_1']['name'] : $_POST['old_image_1'];
            $image_2 = !empty($_FILES['image_2']['name']) ? $_FILES['image_2']['name'] : $_POST['old_image_2'];
            $image_3 = !empty($_FILES['image_3']['name']) ? $_FILES['image_3']['name'] : $_POST['old_image_3'];
            
            // Upload ảnh 1, 2, 3 nếu có file mới
            if (!empty($_FILES['image_1']['name']) && $_FILES['image_1']['error'] == 0) {
                move_uploaded_file($_FILES['image_1']['tmp_name'], "../public/assets/images/" . basename($image_1));
            }
            if (!empty($_FILES['image_2']['name']) && $_FILES['image_2']['error'] == 0) {
                move_uploaded_file($_FILES['image_2']['tmp_name'], "../public/assets/images/" . basename($image_2));
            }
            if (!empty($_FILES['image_3']['name']) && $_FILES['image_3']['error'] == 0) {
                move_uploaded_file($_FILES['image_3']['tmp_name'], "../public/assets/images/" . basename($image_3));
            }
            
            // Cập nhật sản phẩm
            $adminModel->editProductid($name, $price, $description, $category_id, $stock, $image, $image_1, $image_2, $image_3, $id);
            
            // Chuyển hướng sau khi cập nhật
            header("Location: index.php?controller=admin&action=products");
            exit();            
        }        
    }           
    public function delete(){
        // xóa user
        if(isset($_GET['id']) && is_numeric($_GET['id'])){
            $id = $_GET['id'];
            $this->adminModel->delUserid($id);
            header('Location: index.php?controller=admin&action=user');
            exit();
            }

        if(isset($_GET['id_cate']) && is_numeric($_GET['id_cate'])){
        $id = $_GET['id_cate'];
        $this->adminModel->delCategoriesid($id);
        header('Location: index.php?controller=admin&action=categories');
        exit();
        }
        if(isset($_GET['id_pro']) && is_numeric($_GET['id_pro'])){
            $id = $_GET['id_pro'];
            $this->adminModel->delProductid($id);
            header('Location: index.php?controller=admin&action=products');
            exit();
        }
        if(isset($_GET['id_cmt']) && is_numeric($_GET['id_cmt'])){
            $id = $_GET['id_cmt'];
            $this->adminModel->delCommentid($id);
            header("Location: index.php?controller=admin&action=comments");
            exit();
        }
    }

    //thêm categories
    public function add(){
        // trỏ tới form add categories
        if(isset($_GET['name']) && $_GET['name'] === 'cate'){
            require_once ("../app/views/admin/product/add_categories.php");
        }
        // trỏ tới form add của products        
        if(isset($_GET['name']) && $_GET['name'] === 'pro'){
            require_once ("../app/views/admin/product/add_product.php");
        }
        // trỏ tới model thêm categories
        if(isset($_POST['add_cate'])){
            $category_name = $_POST['category_name'];
            $category_description = $_POST['category_description'];
            $this->adminModel->addCategoriesid( $category_name, $category_description);
            header('Location: index.php?controller=admin&action=categories');
        }
        if (isset($_POST['add_product'])) {   
            $name = $_POST['name'];
            $price = $_POST['price'];
            $description = $_POST['description'];
            $category_id = $_POST['category_id'];
            $stock = $_POST['stock'];
        
            $target_dir = "../public/assets/images/";

            $image = $image_1 = $image_2 = $image_3 = null;
                    
            $images = ['image', 'image_1', 'image_2', 'image_3'];
            foreach ($images as $img) {
                if (isset($_FILES[$img]) && $_FILES[$img]['error'] === 0) {
                    $target_file = $target_dir . basename($_FILES[$img]['name']);
                    if (move_uploaded_file($_FILES[$img]['tmp_name'], $target_file)) {
                        $$img = $_FILES[$img]['name']; // Lưu tên file vào biến tương ứng
                    }
                }
            }
            // Thêm sản phẩm vào database và lấy product_id mới
            $this->adminModel->addProductid($name, $price, $description, $category_id, $stock, $image, $image_1, $image_2, $image_3);    
            header('Location: index.php?controller=admin&action=products');
        }        
    }
}
?>