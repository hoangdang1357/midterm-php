<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name'] ?? '');
    $description = $_POST['description'] ?? '';

    // Kiểm tra tên danh mục có rỗng không
    if (empty($name)) {
        echo "Tên danh mục không được để trống.";
    } else {
        try {
            // Bước 1: Kiểm tra tên danh mục đã tồn tại chưa
            $check_sql = "SELECT COUNT(*) FROM category WHERE name = :name";
            $check_stmt = $conn->prepare($check_sql);
            $check_stmt->bindParam(':name', $name);
            $check_stmt->execute();
            $count = $check_stmt->fetchColumn();

            // Bước 2: Nếu tên đã tồn tại, hiển thị thông báo lỗi
            if ($count > 0) {
                echo "Lỗi: Tên danh mục '" . htmlspecialchars($name) . "' đã tồn tại.";
            } else {
                // Bước 3: Nếu tên chưa tồn tại, thêm danh mục mới
                $insert_sql = "INSERT INTO category (name, description) VALUES (:name, :description)";
                $insert_stmt = $conn->prepare($insert_sql);
                $insert_stmt->bindParam(':name', $name);
                $insert_stmt->bindParam(':description', $description);
                $insert_stmt->execute();

                header("Location: category_list.php");
                exit;
            }
        } catch (PDOException $e) {
            echo "Lỗi: " . htmlspecialchars($e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Category</title>
</head>
<body>
    <h2>Add Category</h2>
    <form method="post">
        <label>name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>description:</label><br>
        <textarea name="description"></textarea><br><br>

        <button type="submit">Lưu</button>
        <a href="category_list.php">Hủy</a>
    </form>
</body>
</html>