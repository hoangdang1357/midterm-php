<?php
include("db.php");

$itemid = $_GET['itemid'] ?? null;
$custid = $_GET['custid'] ?? null;

if (!$itemid || !$custid) {
    die("Invalid request.");
}

// Lấy thông tin item (có quantity)
$stmt = $conn->prepare("SELECT * FROM item WHERE itemid = :id");
$stmt->execute([':id' => $itemid]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    die("Item not found.");
}

// Nếu submit form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $quantity = (int)$_POST['quantity'];
    $custid = $_POST['custid'];
    $itemid = $_POST['itemid'];

    // Lấy lại thông tin item để so sánh tồn kho
    $stmt = $conn->prepare("SELECT price, quantity FROM item WHERE itemid = :id");
    $stmt->execute([':id' => $itemid]);
    $it = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($it) {
        if ($quantity <= 0) {
            echo "<script>alert('Quantity must be greater than 0'); window.history.back();</script>";
            exit;
        }

        if ($quantity > $it['quantity']) {
            echo "<script>alert('Quantity exceeds stock! Only {$it['quantity']} left.'); window.history.back();</script>";
            exit;
        }

        // Nếu hợp lệ thì insert order
        $total = $it['price'] * $quantity;

        $sql = "INSERT INTO orders (itemid, custid, quantity, total)
                VALUES (:itemid, :custid, :quantity, :total)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':itemid' => $itemid,
            ':custid' => $custid,
            ':quantity' => $quantity,
            ':total' => $total
        ]);

        // Trừ số lượng tồn kho
        $updateStock = $conn->prepare("UPDATE item SET quantity = quantity - :qty WHERE itemid = :id");
        $updateStock->execute([':qty' => $quantity, ':id' => $itemid]);

        header("Location: order_list.php");
        exit;
    } else {
        echo "<script>alert('Invalid item.'); window.history.back();</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Create Order</title>
    <script>
        function updateTotal() {
            let price = parseFloat(document.getElementById("price").value);
            let qty = parseInt(document.getElementById("quantity").value);
            if (!isNaN(price) && !isNaN(qty)) {
                document.getElementById("total").value = (price * qty).toFixed(2);
            }
        }
    </script>
</head>
<body>
    <h2>Create Order</h2>
    <form method="post">
        <input type="hidden" name="itemid" value="<?php echo htmlspecialchars($item['itemid']); ?>">
        <input type="hidden" name="custid" value="<?php echo htmlspecialchars($custid); ?>">

        <label>Item ID:</label><br>
        <input type="text" value="<?php echo htmlspecialchars($item['itemid']); ?>" readonly><br><br>

        <label>Item Name:</label><br>
        <input type="text" value="<?php echo htmlspecialchars($item['name']); ?>" readonly><br><br>

        <label>Customer ID:</label><br>
        <input type="text" value="<?php echo htmlspecialchars($custid); ?>" readonly><br><br>

        <label>Price:</label><br>
        <input type="text" id="price" value="<?php echo htmlspecialchars($item['price']); ?>" readonly><br><br>

        <label>Stock Available:</label><br>
        <input type="text" value="<?php echo htmlspecialchars($item['quantity']); ?>" readonly><br><br>

        <label>Quantity:</label><br>
        <input type="number" id="quantity" name="quantity" value="1" min="1" onchange="updateTotal()" required><br><br>

        <label>Total:</label><br>
        <input type="text" id="total" value="<?php echo htmlspecialchars($item['price']); ?>" readonly><br><br>

        <button type="submit">Add to cart</button>
        <a href="list_item.php">Cancel</a>
    </form>
</body>
</html>
