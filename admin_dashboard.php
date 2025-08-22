<?php
session_start();
if (!isset($_SESSION['adminID'])) {
    header("Location: admin_login.php");
    exit;
}


// chặn cache
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>
    <h1>Welcome, Admin #<?= $_SESSION['adminID'] ?></h1>
    <p>You are logged in.</p>
        <a href="item_manage.php">Manage Items</a><br><br>
    <a href="category_list.php">Manage Categories</a><br><br>
    <a href="order_list.php">Manage orders</a><br><br>
    <a href="logout.php">Logout</a>
</body>
</html>
