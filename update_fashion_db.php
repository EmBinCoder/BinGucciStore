<?php
require_once 'app/config/database.php';
$db = new Database();
$conn = $db->getConnection();

// Xóa các danh mục cũ (nếu muốn làm sạch hoàn toàn)
// $conn->exec("DELETE FROM category");

// Cập nhật hoặc Thêm mới 12 danh mục hàng hiệu
$categories = [
    'Thương Hiệu', 'Đồng Hồ', 'Túi Xách', 'Nước Hoa', 
    'Mỹ Phẩm', 'Giày', 'Thời Trang', 'Mũ Nón', 
    'Kính Mắt', 'Son Môi', 'Trang Sức', 'Trang Điểm'
];

foreach ($categories as $index => $cat) {
    $id = $index + 1;
    // Kiểm tra xem ID có tồn tại chưa để UPDATE hoặc INSERT
    $stmt = $conn->prepare("SELECT id FROM category WHERE id = ?");
    $stmt->execute([$id]);
    if ($stmt->fetch()) {
        $upd = $conn->prepare("UPDATE category SET name = ? WHERE id = ?");
        $upd->execute([$cat, $id]);
    } else {
        $ins = $conn->prepare("INSERT INTO category (id, name) VALUES (?, ?)");
        $ins->execute([$id, $cat]);
    }
}

echo "Database categories updated to Fashion Store!";
?>
