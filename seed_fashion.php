<?php
require_once 'app/config/database.php';
$db = new Database();
$conn = $db->getConnection();

// Làm sạch sản phẩm cũ nếu muốn (tùy chọn)
// $conn->exec("DELETE FROM product");

$products = [
    ['Áo Polo Gucci Interlocking G', 'Chất liệu cotton cao cấp, form tôn dáng, logo thêu tinh tế.', 12500000, 7, 'uploads/polo_gucci.jpg'],
    ['Túi Xách Gucci Horsebit 1955', 'Da Canvas monogram kinh điển, phụ kiện mạ vàng sang trọng.', 68000000, 3, 'uploads/bag_gucci.jpg'],
    ['Nước Hoa Gucci Bloom EDP', 'Hương thơm nồng nàn từ hoa huệ và hoa nhài trắng.', 3500000, 4, 'uploads/perfume_gucci.jpg'],
    ['Giày Sneaker Gucci Ace Embroidery', 'Thiết kế trẻ trung với họa tiết thêu ong đặc trưng.', 18500000, 6, 'uploads/shoes_gucci.jpg']
];

foreach ($products as $p) {
    $stmt = $conn->prepare("INSERT INTO product (name, description, price, category_id, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute($p);
}

echo "Sample fashion products added!";
?>
