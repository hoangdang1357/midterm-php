<?php
include("db.php");

// Lấy dữ liệu item kèm category
$sql = "SELECT i.itemid, i.name AS item_name, i.quantity, i.price, 
               c.name AS category_name
        FROM item i
        LEFT JOIN category c ON i.catid = c.catid";

try {
    $stmt = $conn->query($sql);
    ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Item List</title>
</head>
<body>
    <h2>Item List</h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Quantity</th>
            <th>Price</th>
        </tr>
        <?php
        if ($stmt->rowCount() > 0) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['itemid']); ?></td>
                    <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['category_name'] ?? "No Category"); ?></td>
                    <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                    <td><?php echo htmlspecialchars($row['price']); ?></td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='5'>No items found.</td></tr>";
        }
    ?>
    </table>
</body>
</html>
<?php
} catch (PDOException $e) {
    echo "Error: " . htmlspecialchars($e->getMessage());
}

$conn = null;
?>
