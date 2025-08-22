<?php
include "db.php";
session_start();
if (!isset($_SESSION['adminID'])) {
    header("Location: admin_login.php");
    exit;
}

// CREATE (Add new item)
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $catid = $_POST['catid'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];

    // Kiểm tra nếu quantity và price không âm
    if ($quantity >= 0 && $price >= 0) {
        $stmt = $conn->prepare("INSERT INTO item (name, catid, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $catid, $quantity, $price]);
        echo "Sản phẩm đã được thêm thành công!"; // Thông báo thành công
    } else {
        echo "Lỗi: Số lượng và giá không được là số âm!"; // Thông báo lỗi
    }

}

// DELETE
if (isset($_GET['delete'])) {
    $itemid = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM item WHERE itemid = ?");
    $stmt->execute([$itemid]);
}

// UPDATE (Save changes)
if (isset($_POST['update'])) {
    $itemid = $_POST['itemid'];
    $name = $_POST['name'];
    $catid = $_POST['catid'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];


    // Kiểm tra nếu quantity và price không âm
    if ($quantity >= 0 && $price >= 0) {
        $stmt = $conn->prepare("UPDATE item SET name=?, catid=?, quantity=?, price=? WHERE itemid=?");
        $stmt->execute([$name, $catid, $quantity, $price, $itemid]);
        echo "Sản phẩm đã được cập nhật thành công!"; // Thông báo thành công
    } else {
        echo "Lỗi: Số lượng và giá không được là số âm!"; // Thông báo lỗi
    }
}

// Fetch all items
$stmt = $conn->query("SELECT * FROM item");
$items = $stmt->fetchAll();

// Fetch all categories
$catStmt = $conn->query("SELECT * FROM category");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Items</title>
</head>
<body>
    <h1>Item Management</h1>

    <!-- Add new item -->
    <h2>Add New Item</h2>
    <form method="POST">
        Name: <input type="text" name="name" required><br>
        Category:
        <select name="catid" required>
            <option value="">-- Select Category --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['catid'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
            <?php endforeach; ?>
        </select><br>
        Quantity: <input type="number" name="quantity" required><br>
        Price: <input type="text" name="price" required><br>
        <button type="submit" name="add">Add Item</button>
    </form>

    <hr>

    <!-- Show all items -->
    <h2>All Items</h2>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($items as $item): ?>
        <tr>
            <form method="POST">
                <td><?= $item['itemid'] ?></td>
                <td><input type="text" name="name" value="<?= htmlspecialchars($item['name']) ?>"></td>
                <td>
                    <select name="catid" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['catid'] ?>" <?= ($cat['catid'] == $item['catid']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td><input type="number" name="quantity" value="<?= $item['quantity'] ?>"></td>
                <td><input type="text" name="price" value="<?= $item['price'] ?>"></td>
                <td>
                    <input type="hidden" name="itemid" value="<?= $item['itemid'] ?>">
                    <button type="submit" name="update">Update</button>
                    <a href="item_manage.php?delete=<?= $item['itemid'] ?>" onclick="return confirm('Delete this item?')">Delete</a>
                </td>
            </form>
        </tr>
        <?php endforeach; ?>
    </table>

    <br>
    <a href="admin_dashboard.php">Back to Dashboard</a>
</body>
</html>
