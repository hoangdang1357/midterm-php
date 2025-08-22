<?php
include("db.php");

// Lấy danh sách customer & item
$customers = $conn->query("SELECT custid FROM customer")->fetchAll(PDO::FETCH_ASSOC);
$items = $conn->query("SELECT itemid, name, price FROM item")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $custid = $_POST['custid'] ?? '';
    $itemid = $_POST['itemid'] ?? '';
    $quantity = (int)($_POST['quantity'] ?? 1);

    if ($custid && $itemid && $quantity > 0) {
        // Lấy giá item
        $stmt = $conn->prepare("SELECT price FROM item WHERE itemid = :id");
        $stmt->execute([':id' => $itemid]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($item) {
            $total = $item['price'] * $quantity;

            $sql = "INSERT INTO orders (itemid, custid, quantity, total) 
                    VALUES (:itemid, :custid, :quantity, :total)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':itemid' => $itemid,
                ':custid' => $custid,
                ':quantity' => $quantity,
                ':total' => $total
            ]);

            header("Location: order_list.php");
            exit;
        }
    } else {
        echo "Invalid input.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"><title>Add Order</title></head>
<body>
    <h2>Add Order</h2>
    <form method="post">
        <label>Customer:</label><br>
        <select name="custid" required>
            <option value="">--Select--</option>
            <?php foreach ($customers as $c) { ?>
                <option value="<?php echo $c['custid']; ?>">Customer #<?php echo $c['custid']; ?></option>
            <?php } ?>
        </select><br><br>

        <label>Item:</label><br>
        <select name="itemid" required>
            <option value="">--Select--</option>
            <?php foreach ($items as $i) { ?>
                <option value="<?php echo $i['itemid']; ?>"><?php echo htmlspecialchars($i['name']); ?> ($<?php echo $i['price']; ?>)</option>
            <?php } ?>
        </select><br><br>

        <label>Quantity:</label><br>
        <input type="number" name="quantity" value="1" min="1" required><br><br>

        <button type="submit">Save</button>
        <a href="order_list.php">Cancel</a>
    </form>
</body>
</html>
