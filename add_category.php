<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    include("connect_fl.php");

    // Get main category form data
    $name = $_POST['name'];
    $description = $_POST['description'];
    $created_at = date('Y-m-d H:i:s');
    $updated_at = date('Y-m-d H:i:s');

    // Insert category
    $sql = "INSERT INTO categories (name, description, created_at, updated_at) 
            VALUES (:name, :description, :created_at, :updated_at)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':created_at', $created_at);
    $stmt->bindParam(':updated_at', $updated_at);

    if ($stmt->execute()) {
        // Get the ID of the newly inserted category
        $category_id = $conn->lastInsertId();

        // Handle subcategories if they exist
        if (!empty($_POST['subcategories']) && is_array($_POST['subcategories'])) {
            $subcategories = $_POST['subcategories'];
            $sub_descriptions = $_POST['sub_descriptions'] ?? [];

            $sql_sub = "INSERT INTO subcategories (category_id, name, description, created_at, updated_at) 
                        VALUES (:category_id, :name, :description, :created_at, :updated_at)";
            $stmt_sub = $conn->prepare($sql_sub);

            foreach ($subcategories as $index => $sub_name) {
                if (!empty(trim($sub_name))) {
                    $sub_description = $sub_descriptions[$index] ?? null;

                    $stmt_sub->bindParam(':category_id', $category_id);
                    $stmt_sub->bindParam(':name', $sub_name);
                    $stmt_sub->bindParam(':description', $sub_description);
                    $stmt_sub->bindParam(':created_at', $created_at);
                    $stmt_sub->bindParam(':updated_at', $updated_at);
                    $stmt_sub->execute();
                }
            }
        }

        // Redirect on success
        header("Location: categories_list.php");
        exit;
    } else {
        echo "There was an error adding the category.";
    }
}
?>
