<?php
include("db.php");

$id = $_GET['id'] ?? null;
if (!$id) {
    die("Invalid category ID.");
}

try {
    // Lấy dữ liệu cũ
    $sql = "SELECT * FROM category WHERE catid = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $category = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$category) {
        die("Category not found.");
    }

    // Nếu form được submit
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';

        $sql = "UPDATE category SET name = :name, description = :description WHERE catid = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        header("Location: category_list.php");
        exit;
    }
} catch (PDOException $e) {
    die("Error: " . htmlspecialchars($e->getMessage()));
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Category</title>
</head>
<body>
    <h2>Edit Category</h2>
    <form method="post">
        <label>Name:</label><br>
        <input type="text" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required><br><br>

        <label>Description:</label><br>
        <textarea name="description"><?php echo htmlspecialchars($category['description']); ?></textarea><br><br>

        <button type="submit">Update</button>
        <a href="category_list.php">Cancel</a>
    </form>
</body>
</html>
