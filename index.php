<?php
// Bật hiển thị lỗi để dễ dàng debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Thiết lập mã hóa UTF-8 cho toàn bộ trang web
header('Content-Type: text/html; charset=utf-8');

// Khởi chạy Session để quản lý Đăng nhập & Giỏ hàng
session_start();

// Nhúng thư viện hỗ trợ kiểm tra Quyền hạn (Admin/User)
require_once 'app/helpers/SessionHelper.php';

// Phân tích URL: tách chuỗi /Controller/Action/Params thành mảng
$url = isset($_GET['url']) ? explode('/', rtrim($_GET['url'], '/')) : [];

// 1. Xác định Controller (mặc định là ProductController)
$controllerName = isset($url[0]) && $url[0] != '' ? ucfirst($url[0]) . 'Controller' : 'ProductController';

// 2. Xác định Action (hàm bên trong Controller, mặc định là index)
$action = isset($url[1]) && $url[1] != '' ? $url[1] : 'index';

// Kiểm tra xem File Controller có tồn tại trong thư mục app/controllers không
if (file_exists('app/controllers/' . $controllerName . '.php')) {
    require_once 'app/controllers/' . $controllerName . '.php';
    
    // Khởi tạo đối tượng Controller
    $controller = new $controllerName();

    // Kiểm tra xem hàm (Action) có tồn tại trong Controller đó không
    if (method_exists($controller, $action)) {
        // Truyền các tham số còn lại vào hàm
        unset($url[0], $url[1]);
        $params = $url ? array_values($url) : [];
        call_user_func_array([$controller, $action], $params);
    } else {
        echo "Lỗi: Hành động (Action) '$action' không tồn tại.";
    }
} else {
    echo "Lỗi: Controller '$controllerName' không tìm thấy.";
}
?>