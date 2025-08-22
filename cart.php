<?php
session_start();
include("db.php");

// Kiểm tra login
if (!isset($_SESSION['custid'])) {
    header("Location: login.php");
    exit();
}

$custid = $_SESSION['custid'];

// Hủy đơn hàng (chỉ xóa đơn thuộc về chính khách hàng đó)
if (isset($_GET['cancel_orderid'])) {
    $orderid = (int) $_GET['cancel_orderid'];
    $sql = "DELETE FROM orders WHERE orderid = :orderid AND custid = :custid";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':orderid' => $orderid,
        ':custid' => $custid
    ]);
    header("Location: cart.php");
    exit();
}

// Lấy danh sách đơn hàng của khách hiện tại
$sql = "SELECT 
            o.orderid,
            o.itemid,
            i.name AS item_name,
            o.quantity,
            o.total
        FROM orders o
        JOIN item i ON o.itemid = i.itemid
        WHERE o.custid = :custid";
$stmt = $conn->prepare($sql);
$stmt->execute([':custid' => $custid]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Cart</title>
</head>
<body>
    <h1>My Cart</h1>
    <table border="1" cellpadding="8">
        <tr>
            <th>Order ID</th>
            <th>Item ID</th>
            <th>Item Name</th>
            <th>Quantity</th>
            <th>Total</th>
            <th>Action</th>
        </tr>
        <?php if (!empty($orders)): ?>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= htmlspecialchars($order['orderid']) ?></td>
                    <td><?= htmlspecialchars($order['itemid']) ?></td>
                    <td><?= htmlspecialchars($order['item_name']) ?></td>
                    <td><?= htmlspecialchars($order['quantity']) ?></td>
                    <td><?= htmlspecialchars(number_format((float)$order['total'], 2)) ?></td>
                    <td>
                        <a href="cart.php?cancel_orderid=<?= urlencode($order['orderid']) ?>"
                           onclick="return confirm('Cancel this order?');">
                           Cancel
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6">No orders found.</td></tr>
        <?php endif; ?>
    </table>
    <br>
    <a href="customer_dashboard.php">Back to Dashboard</a> |
    <a href="logout.php">Logout</a>
</body>
</html>
