<?php
class ProductModel
{
    private $conn;
    private $table_name = "product";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getProducts()
    {
        $query = "SELECT p.*, c.name as category_name
                  FROM " . $this->table_name . " p
                  LEFT JOIN category c ON p.category_id = c.id";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    public function getProductById($id)
    {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function addProduct($name, $description, $price, $category_id, $image, $gender = 'unisex', $style = '', $color = '', $size = '')
    {
        $errors = [];

        if (empty($name)) {
            $errors[] = "Tên sản phẩm không được để trống";
        }

        if (empty($description)) {
            $errors[] = "Mô tả không được để trống";
        }

        if (!is_numeric($price) || $price < 0) {
            $errors[] = "Giá sản phẩm không hợp lệ";
        }

        if (count($errors) > 0) {
            return $errors;
        }

        $query = "INSERT INTO " . $this->table_name . "
                  (name, description, price, category_id, image, gender, style, color, size)
                  VALUES (:name, :description, :price, :category_id, :image, :gender, :style, :color, :size)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':category_id', $category_id);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':style', $style);
        $stmt->bindParam(':color', $color);
        $stmt->bindParam(':size', $size);

        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    public function updateProduct($id, $name, $description, $price, $category_id, $image, $gender, $style, $color, $size)
    {
        $query = "UPDATE " . $this->table_name . "
                  SET name = :name,
                      description = :description,
                      price = :price,
                      category_id = :category_id,
                      image = :image,
                      gender = :gender,
                      style = :style,
                      color = :color,
                      size = :size
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':category_id', $category_id);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':style', $style);
        $stmt->bindParam(':color', $color);
        $stmt->bindParam(':size', $size);

        return $stmt->execute();
    }

    public function deleteProduct($id)
    {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // Hàm lấy số lượng sản phẩm theo các tiêu chí để hiển thị lên Sidebar
    public function getFilterCounts()
    {
        $counts = [];
        
        // Đếm theo giới tính
        $stmt = $this->conn->prepare("SELECT gender, COUNT(*) as total FROM " . $this->table_name . " GROUP BY gender");
        $stmt->execute();
        $counts['gender'] = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        // Đếm theo kiểu dáng
        $stmt = $this->conn->prepare("SELECT style, COUNT(*) as total FROM " . $this->table_name . " GROUP BY style");
        $stmt->execute();
        $counts['style'] = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        // Đếm theo size
        $stmt = $this->conn->prepare("SELECT size, COUNT(*) as total FROM " . $this->table_name . " GROUP BY size");
        $stmt->execute();
        $counts['size'] = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        return $counts;
    }
}