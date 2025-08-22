<?php
include "db.php";
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    if ($password !== $confirm) {
        $message = "Passwords do not match!";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO customer (password) VALUES (?)");
            $stmt->execute([$password]);

            $newID = $conn->lastInsertId();
            $message = "Register successful! Your Customer ID is: " . $newID;
        } catch (Exception $e) {
            $message = "Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Register</title>
</head>
<body>
    <h1>Customer Register</h1>

    <?php if ($message): ?>
        <p style="color:blue;"><?= $message ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <label>Confirm Password:</label><br>
        <input type="password" name="confirm" required><br><br>

        <button type="submit">Register</button>
    </form>

    <br>
    <a href="customer_login.php">Go to Customer Login</a>
</body>
</html>
