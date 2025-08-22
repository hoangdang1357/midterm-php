<?php

include("db.php");

$id = $_GET['id'] ?? null;
if (!$id) {
    die("Invalid order ID.");
}

try {
    $sql = "DELETE FROM orders WHERE orderid = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $id]);

    header("Location: order_list.php");
    exit;
} catch (PDOException $e) {
    die("Error: " . htmlspecialchars($e->getMessage()));
}
