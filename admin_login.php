<?php
include "db.php";
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $adminID = $_POST['adminID'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admin WHERE adminID = ? AND password = ?");
    $stmt->execute([$adminID, $password]);
    $admin = $stmt->fetch();

    if ($admin) {
        $_SESSION['adminID'] = $admin['adminID'];
        header("Location: admin_dashboard.php");
        exit;
    } else {
        $message = "Invalid adminID or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
</head>
<body>
    <h1>Admin Login</h1>
    <?php if ($message): ?>
        <p style="color:red;"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Admin ID:</label><br>
        <input type="text" name="adminID" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>

    <br>
    <a href="customer_login.php">Go to Customer Login</a>
</body>
</html>
