<?php
include("connect_fl.php");

if (isset($_GET['id'])) {
    $category_id = intval($_GET['id']);

    try {
        // First, delete all related subcategories
        $stmt = $conn->prepare("DELETE FROM subcategories WHERE category_id = ?");
        $stmt->execute([$category_id]);

        // Then, delete the category
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$category_id]);

        // Redirect with success message
        header("Location: categories_list.php?deleted=true");
        exit;
    } catch (PDOException $e) {
        echo "Error deleting category: " . $e->getMessage();
    }
} else {
    echo "No category ID provided.";
}
?>
