<?php
require_once "../app/models/Product.php";
require_once "../app/models/Review.php";

class ProductController {
    
    public function store(){
        $productModel = new Product();
        $products = $productModel->getAllProducts();
        require_once('../app/views/product/store.php');
    }

    public function detail() {
        if (isset($_GET['id']) && is_numeric($_GET['id'])) {
            $productModel = new Product();
            $reviewModel = new Review();
    
            $product = $productModel->getProductById($_GET['id']);
    
            if ($product) {
                $relatedProducts = $productModel->getRelatedProducts($product['category_id'], $product['id']);

                $reviews = $reviewModel->getReviewsByProductId($_GET['id']); 
    
                require_once "../app/views/product/detail.php";
            } else {
                echo "Sản phẩm không tồn tại!";
            }
        } else {
            echo "ID sản phẩm không hợp lệ!";
        }
    }
    
    public function review() {
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user'])) {
            $user_id = $_SESSION['user']['id'];
            $product_id = $_POST['id'];
            $rating = $_POST['rating'];
            $comment = $_POST['comment'];
            $fullname = $_POST['fullname'];
            $email = $_POST['email'];
    
            $reviewModel = new Review();
    
            if ($reviewModel->addReview($product_id, $user_id, $rating, $comment, $fullname, $email)) {
                $reviews = $reviewModel->getReviewsByProductId($product_id);
                header("Location:index.php?controller=product&action=detail&id=$product_id");
                exit();
            } else {
                echo "Không thể thêm đánh giá!";
            }
        } else {
            echo "Bạn phải đăng nhập để đánh giá sản phẩm!";
        }
    }
    public function search(){
        $productModel = new Product();
        if(isset($_POST['price'])){
        $min_price = isset($_POST['min_price']) ? $_POST['min_price'] : 0;
        $max_price = isset($_POST['max_price']) ? $_POST['max_price'] : 100000000;

        $searchs = $productModel->searchPrice($min_price, $max_price);
        require_once "../app/views/product/search.php";
        }
        if(isset($_POST['search'])){
            $name = $_POST['name'];
            $searches = $productModel->searchName($name);
            require_once "../app/views/product/search.php";
        }
    }
}
?>
