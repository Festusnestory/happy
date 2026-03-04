<?php
include 'connect_fl.php';

$categoryId = $_GET['category_id'] ?? null;

if ($categoryId) {
    $stmt = $conn->prepare("SELECT id, name FROM subcategories WHERE category_id = ?");
    $stmt->execute([$categoryId]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
