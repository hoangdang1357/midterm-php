<?php
include("db.php");

$itemid = $_GET['itemid'] ?? null;
$custid = $_GET['custid'] ?? null;

if (!$itemid || !$custid) {
    die("Invalid request.");
}

// Lấy thông tin item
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

    $stmt = $conn->prepare("SELECT price FROM item WHERE itemid = :id");
    $stmt->execute([':id' => $itemid]);
    $it = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($it && $quantity > 0) {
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

        header("Location: order_list.php");
        exit;
    } else {
        echo "Invalid quantity.";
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
    <form method="post" action="customer_dashboard.php">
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

        <label>Quantity:</label><br>
        <input type="number" id="quantity" name="quantity" value="1" min="1" onchange="updateTotal()" required><br><br>

        <label>Total:</label><br>
        <input type="text" id="total" value="<?php echo htmlspecialchars($item['price']); ?>" readonly><br><br>

        <button type="submit">Add to cart</button>
        <a href="list_item.php">Cancel</a>
    </form>
</body>
</html>
