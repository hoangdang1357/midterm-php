<?php
include("db.php");

// Lấy dữ liệu từ bảng category
$sql = "SELECT * FROM category";
try {
    $stmt = $conn->query($sql);
    ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Categories</title>
</head>
<body>
    <h2>Category List</h2>
    <a href="category_add.php">+ Add Category</a>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Action</th>
        </tr>
        <?php
            // Kiểm tra xem có hàng dữ liệu nào được trả về không
            $rowCount = $stmt->rowCount();
    if ($rowCount > 0) {
        // Lặp qua từng hàng dữ liệu và hiển thị
        while ($row = $stmt->fetch()) { // fetch() uses PDO::FETCH_ASSOC by default due to db.php setting
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['catid']); ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td>
                        <a href="category_edit.php?id=<?php echo urlencode($row['catid']); ?>">Edit</a> | 
                        <a href="category_delete.php?id=<?php echo urlencode($row['catid']); ?>" onclick="return confirm('Delete this category?')">Delete</a>
                    </td>
                </tr>
                <?php
        }
    } else {
        // Hiển thị thông báo nếu không có danh mục nào
        echo "<tr><td colspan='4'>No categories found.</td></tr>";
    }
    ?>
    </table>
</body>
    <a href="admin_dashboard.php">Back to Dashboard</a>

</html>
<?php
} catch (PDOException $e) {
    echo "<tr><td colspan='4'>Error executing query: " . htmlspecialchars($e->getMessage()) . "</td></tr>";
}

// Close the connection
$conn = null;
?>