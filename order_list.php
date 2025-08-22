<?php
include("db.php");

$sql = "SELECT o.orderid, o.quantity, o.total,
               c.custid,
               i.name AS item_name
        FROM orders o
        JOIN customer c ON o.custid = c.custid
        JOIN item i ON o.itemid = i.itemid";

try {
    $stmt = $conn->query($sql);
    ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manage Orders</title>
</head>
<body>
    <h2>Order List</h2>
    <a href="order_add.php">+ Add Order</a>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Item</th>
            <th>Quantity</th>
            <th>Total</th>
            <th>Action</th>
        </tr>
        <?php
        if ($stmt->rowCount() > 0) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['orderid']); ?></td>
                    <td><?php echo "Customer #" . htmlspecialchars($row['custid']); ?></td>
                    <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                    <td><?php echo htmlspecialchars($row['total']); ?></td>
                    <td>
                        <a href="order_edit.php?id=<?php echo urlencode($row['orderid']); ?>">Edit</a> |
                        <a href="order_delete.php?id=<?php echo urlencode($row['orderid']); ?>" onclick="return confirm('Delete this order?')">Delete</a>
                    </td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='6'>No orders found.</td></tr>";
        }
    ?>
    </table>
        <a href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>
<?php
} catch (PDOException $e) {
    echo "Error: " . htmlspecialchars($e->getMessage());
}
$conn = null;
?>
