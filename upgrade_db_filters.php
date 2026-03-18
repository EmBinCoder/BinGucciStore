<?php
require_once 'app/config/database.php';
$db = new Database();
$conn = $db->getConnection();

try {
    // Thêm các cột mới vào bảng product nếu chưa tồn tại
    $sql = "ALTER TABLE product 
            ADD COLUMN gender VARCHAR(50) DEFAULT 'unisex',
            ADD COLUMN style VARCHAR(100) DEFAULT '',
            ADD COLUMN color VARCHAR(50) DEFAULT '',
            ADD COLUMN size VARCHAR(20) DEFAULT ''";
    
    $conn->exec($sql);
    echo "Database schema updated successfully! Added gender, style, color, size columns.";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "Columns already exist.";
    } else {
        echo "Error: " . $e->getMessage();
    }
}
?>
