<?php
include("connect_fl.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['category_id'])) {
    $id = intval($_POST['category_id']);
    $name = $_POST['name'];
    $desc = $_POST['description'];

    // Update category
    $stmt = $conn->prepare("UPDATE categories SET name = ?, description = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$name, $desc, $id]);

    // Handle subcategories
    $sub_ids = $_POST['sub_ids'] ?? [];
    $sub_names = $_POST['subcategories'];
    $sub_descs = $_POST['sub_descriptions'];

    foreach ($sub_names as $i => $sub_name) {
        $sub_desc = $sub_descs[$i];
        if (!empty($sub_ids[$i])) {
            // Update existing
            $sub_id = intval($sub_ids[$i]);
            $stmt = $conn->prepare("UPDATE subcategories SET name = ?, description = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$sub_name, $sub_desc, $sub_id]);
        } else {
            // Insert new
            $stmt = $conn->prepare("INSERT INTO subcategories (category_id, name, description) VALUES (?, ?, ?)");
            $stmt->execute([$id, $sub_name, $sub_desc]);
        }
    }

    header("Location: categories_list.php?updated=true");
    exit;
}
?>
