<?php
include "db.php";
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $custid = $_POST['custid'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM customer WHERE custid = ? AND password = ?");
    $stmt->execute([$custid, $password]);
    $customer = $stmt->fetch();

    if ($customer) {
        $_SESSION['custid'] = $customer['custid'];
        header("Location: customer_dashboard.php");
        exit;
    } else {
        $message = "Invalid Customer ID or password.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Login</title>
</head>
<body>
    <h1>Customer Login</h1>
    <?php if ($message): ?>
        <p style="color:red;"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Customer ID:</label><br>
        <input type="text" name="custid" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>
    </form>

    <br>
    <a href="admin_login.php">Go to Admin Login</a><br>
    <a href="customer_register.php">Go to customer register</a>

</body>
</html>
