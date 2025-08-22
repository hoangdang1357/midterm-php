<?php

include("db.php");

$id = $_GET['id'] ?? null;
if (!$id) {
    die("Invalid category ID.");
}

try {
    $sql = "DELETE FROM category WHERE catid = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    header("Location: category_list.php");
    exit;
} catch (PDOException $e) {
    die("Error: " . htmlspecialchars($e->getMessage()));
}
