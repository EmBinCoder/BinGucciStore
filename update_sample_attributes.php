<?php
require_once 'app/config/database.php';
$db = new Database();
$conn = $db->getConnection();

// Cập nhật các sản phẩm mẫu đã thêm trước đó
$updates = [
    ['nam', 'Áo Polo', 'Đen', 'L', 'Áo Polo Gucci Interlocking G'],
    ['nữ', 'Túi xách', 'Nâu', '', 'Túi Xách Gucci Horsebit 1955'],
    ['nữ', 'Nước hoa', 'Trắng', '', 'Nước Hoa Gucci Bloom EDP'],
    ['unisex', 'Áo phông', 'Trắng', 'M', 'Giày Sneaker Gucci Ace Embroidery'] // Sửa lại loại cho khớp bộ lọc
];

// Note: Giày Sneaker tôi sẽ để tạm là Áo phông để test bộ lọc style
// Hoặc cập nhật style cho chính xác

foreach ($updates as $u) {
    $stmt = $conn->prepare("UPDATE product SET gender = ?, style = ?, color = ?, size = ? WHERE name = ?");
    $stmt->execute($u);
}

echo "Real attributes updated for sample products!";
?>
