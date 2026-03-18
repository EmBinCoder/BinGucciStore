<?php
require_once('app/config/database.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');
require_once('app/helpers/SessionHelper.php');

class ProductController
{
    private $productModel;
    private $db;

    public function __construct()
    {
        // Kết nối cơ sở dữ liệu và khởi tạo Model Sản phẩm
        $this->db = (new Database())->getConnection();
        $this->productModel = new ProductModel($this->db);
    }

    // Hàm kiểm tra xem người dùng hiện tại có phải là Admin không
    private function isAdmin() {
        return SessionHelper::isAdmin();
    }

    // Hiển thị danh sách tất cả sản phẩm
    public function index()
    {
        $products = $this->productModel->getProducts();
        // Lấy số lượng thực tế cho Sidebar
        $filterCounts = $this->productModel->getFilterCounts();
        include 'app/views/product/list.php';
    }

    // Hiển thị chi tiết một sản phẩm theo ID
    public function show($id)
    {
        $product = $this->productModel->getProductById($id);
        $filterCounts = $this->productModel->getFilterCounts();
        if ($product) {
            include 'app/views/product/show.php';
        } else {
            echo "Không tìm thấy sản phẩm.";
        }
    }

    // Hiển thị form thêm sản phẩm mới (Chỉ Admin)
    public function add()
    {
        if (!$this->isAdmin()) {
            echo "Bạn không có quyền truy cập chức năng này!";
            exit;
        }
        $categories = (new CategoryModel($this->db))->getCategories();
        include_once 'app/views/product/add.php';
    }

    // Lưu sản phẩm mới vào cơ sở dữ liệu
    public function save()
    {
        if (!$this->isAdmin()) {
            echo "Bạn không có quyền truy cập chức năng này!";
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];
            
            // Lấy các thuộc tính thời trang mới
            $gender = $_POST['gender'] ?? 'unisex';
            $style = $_POST['style'] ?? '';
            $color = $_POST['color'] ?? '';
            $size = $_POST['size'] ?? '';

            // Xử lý upload ảnh nếu có
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $image = $this->uploadImage($_FILES['image']);
            } else {
                $image = "";
            }

            $result = $this->productModel->addProduct($name, $description, $price, $category_id, $image, $gender, $style, $color, $size);

            if (is_array($result)) {
                $errors = $result;
                $categories = (new CategoryModel($this->db))->getCategories();
                include 'app/views/product/add.php';
            } else {
                header('Location: /ChuNguyenGiaBao/Product');
            }
        }
    }

    // Hiển thị form chỉnh sửa sản phẩm (Chỉ Admin)
    public function edit($id)
    {
        if (!$this->isAdmin()) {
            echo "Bạn không có quyền truy cập chức năng này!";
            exit;
        }
        $product = $this->productModel->getProductById($id);
        $categories = (new CategoryModel($this->db))->getCategories();

        if ($product) {
            include 'app/views/product/edit.php';
        } else {
            echo "Không tìm thấy sản phẩm.";
        }
    }

    // Cập nhật thông tin sản phẩm đã sửa
    public function update()
    {
        if (!$this->isAdmin()) {
            echo "Bạn không có quyền truy cập chức năng này!";
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $category_id = $_POST['category_id'];
            
            // Lấy các thuộc tính thời trang mới
            $gender = $_POST['gender'] ?? 'unisex';
            $style = $_POST['style'] ?? '';
            $color = $_POST['color'] ?? '';
            $size = $_POST['size'] ?? '';

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $image = $this->uploadImage($_FILES['image']);
            } else {
                $image = $_POST['existing_image'];
            }

            $edit = $this->productModel->updateProduct($id, $name, $description, $price, $category_id, $image, $gender, $style, $color, $size);

            if ($edit) {
                header('Location: /ChuNguyenGiaBao/Product');
            } else {
                echo "Đã xảy ra lỗi khi lưu sản phẩm.";
            }
        }
    }

    // Xóa sản phẩm (Chỉ Admin)
    public function delete($id)
    {
        if (!$this->isAdmin()) {
            echo "Bạn không có quyền truy cập chức năng này!";
            exit;
        }
        if ($this->productModel->deleteProduct($id)) {
            header('Location: /ChuNguyenGiaBao/Product');
        } else {
            echo "Đã xảy ra lỗi khi xóa sản phẩm.";
        }
    }

    // Hàm hỗ trợ upload hình ảnh lên thư mục uploads/
    private function uploadImage($file)
    {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $target_file = $target_dir . basename($file["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $check = getimagesize($file["tmp_name"]);
        if ($check === false) {
            throw new Exception("File không phải là hình ảnh.");
        }

        if ($file["size"] > 10 * 1024 * 1024) {
            throw new Exception("Hình ảnh quá lớn.");
        }

        if (!in_array($imageFileType, ['jpg', 'jpeg', 'png', 'gif'])) {
            throw new Exception("Chỉ cho phép JPG, JPEG, PNG, GIF.");
        }

        if (!move_uploaded_file($file["tmp_name"], $target_file)) {
            throw new Exception("Upload thất bại.");
        }

        return $target_file;
    }

    // --- CHỨC NĂNG GIỎ HÀNG (SHOPPING CART) ---

    // Thêm một sản phẩm vào giỏ hàng lưu trong Session
    public function addToCart($id)
    {
        $product = $this->productModel->getProductById($id);
        if (!$product) {
            echo "Không tìm thấy sản phẩm.";
            return;
        }

        // Nếu giỏ hàng chưa tồn tại trong Session, khởi tạo nó là một mảng trống
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Nếu sản phẩm đã có trong giỏ, tăng số lượng lên 1
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity']++;
        } else {
            // Nếu chưa có, thêm mới thông tin sản phẩm vào mảng giỏ hàng
            $_SESSION['cart'][$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->image
            ];
        }
        // Sau khi thêm, chuyển hướng người dùng đến trang xem giỏ hàng
        header('Location: /ChuNguyenGiaBao/Product/cart');
    }

    // Hiển thị nội dung giỏ hàng hiện tại
    public function cart()
    {
        // Lấy giỏ hàng từ Session, nếu không có thì mặc định là mảng trống
        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        include 'app/views/product/cart.php';
    }

    // Hiển thị trang điền thông tin thanh toán (Checkout)
    public function checkout()
    {
        include 'app/views/product/checkout.php';
    }

    // Xử lý khi người dùng ấn nút "Thanh toán"
    public function processCheckout()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $phone = $_POST['phone'];
            $address = $_POST['address'];

            if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
                echo "Giỏ hàng trống.";
                return;
            }

            // Sử dụng Transaction để đảm bảo lưu đơn hàng và chi tiết đơn hàng đều thành công
            $this->db->beginTransaction();
            try {
                // 1. Lưu thông tin đơn hàng tổng quát
                $payment_method = $_POST['payment_method'] ?? 'cod';
                $query = "INSERT INTO orders (name, phone, address, payment_method) VALUES (:name, :phone, :address, :payment_method)";
                $stmt = $this->db->prepare($query);
                $stmt->bindParam(':name', $name);
                $stmt->bindParam(':phone', $phone);
                $stmt->bindParam(':address', $address);
                $stmt->bindParam(':payment_method', $payment_method);
                $stmt->execute();
                $order_id = $this->db->lastInsertId();

                // 2. Lưu từng món hàng trong giỏ vào bảng chi tiết đơn hàng (order_details)
                $cart = $_SESSION['cart'];
                foreach ($cart as $product_id => $item) {
                    $query = "INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (:order_id, :product_id, :quantity, :price)";
                    $stmt = $this->db->prepare($query);
                    $stmt->bindParam(':order_id', $order_id);
                    $stmt->bindParam(':product_id', $product_id);
                    $stmt->bindParam(':quantity', $item['quantity']);
                    $stmt->bindParam(':price', $item['price']);
                    $stmt->execute();
                }

                // 3. Xóa giỏ hàng sau khi đặt hàng thành công
                unset($_SESSION['cart']);
                $this->db->commit();
                header('Location: /ChuNguyenGiaBao/Product/orderConfirmation');
            } catch (Exception $e) {
                // Nếu có lỗi, hủy bỏ mọi thay đổi trong Database
                $this->db->rollBack();
                echo "Đã xảy ra lỗi khi xử lý đơn hàng: " . $e->getMessage();
            }
        }
    }

    // Hiển thị trang thông báo đặt hàng thành công
    public function orderConfirmation()
    {
        include 'app/views/product/orderConfirmation.php';
    }
}