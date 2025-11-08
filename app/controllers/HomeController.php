<?php
require_once "../app/models/Home.php";
class HomeController{
    public function home(){
        $homeModel = new Home();
        $Home = $homeModel->getFour();
        require_once('../app/views/home/index.php');
    }
    public function about(){
        require_once('../app/views/home/about.php');
    }
    public function contact(){
        require_once('../app/views/home/contact.php');
    }
    public function file404(){
        require_once('../404.php');
    }
}
?>