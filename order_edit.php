<?php
include("db.php");

$id = $_GET['id'] ?? null;
if (!$id) {
    die("Invalid order ID.");
}

// Lấy danh sách customer & item
$customers = $conn->query("SELECT custid FROM customer")->fetchAll(PDO::FETCH_ASSOC);
$items = $conn->query("SELECT itemid, name, price FROM item")->fetchAll(PDO::FETCH_ASSOC);

// Lấy thông tin order
$stmt = $conn->prepare("SELECT * FROM orders WHERE orderid = :id");
$stmt->execute([':id' => $id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$order) {
    die("Order not found.");
}

// Cập nhật
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $custid = $_POST['custid'] ?? '';
    $itemid = $_POST['itemid'] ?? '';
    $quantity = (int)($_POST['quantity'] ?? 1);

    $stmt = $conn->prepare("SELECT price FROM item WHERE itemid = :id");
    $stmt->execute([':id' => $itemid]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($item) {
        $total = $item['price'] * $quantity;

        $sql = "UPDATE orders SET custid = :custid, itemid = :itemid, quantity = :quantity, total = :total
                WHERE orderid = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':custid' => $custid,
            ':itemid' => $itemid,
            ':quantity' => $quantity,
            ':total' => $total,
            ':id' => $id
        ]);

        header("Location: order_list.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Edit Order</title></head>
<body>
    <h2>Edit Order</h2>
    <form method="post">
        <label>Customer:</label><br>
        <select name="custid" required>
            <?php foreach ($customers as $c) { ?>
                <option value="<?php echo $c['custid']; ?>" 
                    <?php if ($c['custid'] == $order['custid']) {
                        echo "selected";
                    } ?>>
                    Customer #<?php echo $c['custid']; ?>
                </option>
            <?php } ?>
        </select><br><br>

        <label>Item:</label><br>
        <select name="itemid" required>
            <?php foreach ($items as $i) { ?>
                <option value="<?php echo $i['itemid']; ?>"
                    <?php if ($i['itemid'] == $order['itemid']) {
                        echo "selected";
                    } ?>>
                    <?php echo htmlspecialchars($i['name']); ?> ($<?php echo $i['price']; ?>)
                </option>
            <?php } ?>
        </select><br><br>

        <label>Quantity:</label><br>
        <input type="number" name="quantity" value="<?php echo $order['quantity']; ?>" min="1" required><br><br>

        <button type="submit">Update</button>
        <a href="order_list.php">Cancel</a>
    </form>
</body>
</html>
