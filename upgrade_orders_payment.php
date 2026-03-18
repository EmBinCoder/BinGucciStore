<?php
require_once 'app/config/database.php';
$db = new Database();
$conn = $db->getConnection();

try {
    $sql = "ALTER TABLE orders ADD COLUMN payment_method VARCHAR(50) DEFAULT 'cod'";
    $conn->exec($sql);
    echo "Orders table updated with payment_method column!";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), "Duplicate column name") !== false) {
        echo "Column already exists.";
    } else {
        echo "Error: " . $e->getMessage();
    }
}
?>
