<?php
require_once "../app/models/Bill.php";
    
if(isset($_SESSION['user'])){
    $user_id = $_SESSION['user']['id'];
}
class BillController {
    public function home(){
        $billModel = new Bill();
        $bills = $billModel->getBill();
        require_once "../app/views/user/bill.php";
    }
    public function billdetail(){
        $billModel = new Bill();
        $ID_hd = $_GET['id'];
        $users = $billModel->getUserIdFromBill($ID_hd); // Lấy `user_id` của hóa đơn
        $billdetails = $billModel->getBilldetail($ID_hd); // Lấy chi tiết hóa đơn
        require_once "../app/views/user/billdetail.php";
    }
    public function order() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['Order'])) {
            $billModel = new Bill();
            $user_id = $_SESSION['user']['id']; // Kiểm tra nếu có user_id

            
            // Lấy dữ liệu từ form
            $data = [
                'ID_hd' => "MAI" . time(),
                'user_id' => $user_id,
                'firstname' => $_POST['firstname'],
                'lastname' => $_POST['lastname'],
                'country' => $_POST['country'],
                'address' => $_POST['address'],
                'city' => $_POST['city'],
                'state' => $_POST['state'],
                'zipcode' => $_POST['zipcode'] ?? '',
                'phone' => $_POST['phone'],
                'email' => $_POST['email'],
                'notes' => $_POST['notes'] ?? '',
                'shipping' => $_POST['shipping'],
                'total' => $_POST['total'],
                'payment_method' => $_POST['Pay']
            ];
    
            // Chuyển chuỗi JSON thành mảng sản phẩm
            $cart = array_map(function($item) {
                return json_decode($item, true);
            }, $_POST['cart']);
            
            // Insert vào bảng hóa đơn
            if ($billModel->insertBill($data)) {
                if (!empty($cart)) {
                    $billModel->insertBillDetail($data['ID_hd'], $cart);
                }
    
                // Xóa giỏ hàng nếu có user_id
                if ($user_id) {
                    $billModel->clearCart($user_id);
                }
    
                echo "<script>alert('Đặt hàng thành công!'); window.location.href='index.php?controller=bill&action=home';</script>";
            } else {
                echo "<script>alert('Lỗi khi đặt hàng!'); window.history.back();</script>";
            }
        }
    }    
}
?>
