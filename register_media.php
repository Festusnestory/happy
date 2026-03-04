<?php
// Include database connection
include("connect_fl.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $designer_id = $_POST['designer_id'];
    $category_id = $_POST['category_id'];
    $subcategory_id = isset($_POST['subcategory_id']) ? $_POST['subcategory_id'] : null;
    $new_subcategory = trim($_POST['new_subcategory'] ?? '');
    $title = $_POST['title'];
    $description = $_POST['description'];
    $uploaded_at = date('Y-m-d H:i:s');

    $isEdit = isset($_GET['edit']) && $_GET['edit'] === 'true' && isset($_POST['media_id']);
    $media_id = $isEdit ? $_POST['media_id'] : null;

    // Handle file upload if any
    $file_path = '';
    $file_type = '';
    $hasNewFile = isset($_FILES['file']) && $_FILES['file']['error'] == 0;

    if ($hasNewFile) {
        $file_type = (strpos($_FILES['file']['type'], 'image') !== false) ? 'image' : 'video';
        $uploadDir = ($file_type === 'image') ? 'images/' : 'video/';
        $file_path = $uploadDir . basename($_FILES['file']['name']);

        if (!move_uploaded_file($_FILES['file']['tmp_name'], $file_path)) {
            echo "File upload failed.";
            exit;
        }
    }

    try {
        // 🆕 Insert new subcategory if provided
        if (!empty($new_subcategory)) {
            $stmtSub = $conn->prepare("INSERT INTO subcategories (category_id, name) VALUES (:category_id, :name)");
            $stmtSub->bindParam(':category_id', $category_id);
            $stmtSub->bindParam(':name', $new_subcategory);
            $stmtSub->execute();
            $subcategory_id = $conn->lastInsertId(); // 🆕 use the new subcategory
        }

        if ($isEdit) {
            // UPDATE logic
            if ($hasNewFile) {
                $stmt = $conn->prepare("UPDATE media 
                    SET designer_id = :designer_id, 
                        category_id = :category_id, 
                        file_path = :file_path,
                        file_type = :file_type,
                        title = :title,
                        description = :description,
                        subcategory_id = :subcategory_id
                    WHERE id = :media_id");
                $stmt->bindParam(':file_path', $file_path);
                $stmt->bindParam(':file_type', $file_type);
            } else {
                $stmt = $conn->prepare("UPDATE media 
                    SET designer_id = :designer_id, 
                        category_id = :category_id,
                        title = :title,
                        description = :description,
                        subcategory_id = :subcategory_id
                    WHERE id = :media_id");
            }

            $stmt->bindParam(':designer_id', $designer_id);
            $stmt->bindParam(':category_id', $category_id);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':subcategory_id', $subcategory_id);
            $stmt->bindParam(':media_id', $media_id);
            $stmt->execute();

        } else {
            // INSERT logic
            if (!$hasNewFile) {
                echo "No file uploaded or an error occurred.";
                exit;
            }

            $stmt = $conn->prepare("INSERT INTO media 
                (designer_id, category_id, subcategory_id, file_path, file_type, title, description, uploaded_at) 
                VALUES (:designer_id, :category_id, :subcategory_id, :file_path, :file_type, :title, :description, :uploaded_at)");

            $stmt->bindParam(':designer_id', $designer_id);
            $stmt->bindParam(':category_id', $category_id);
            $stmt->bindParam(':subcategory_id', $subcategory_id);
            $stmt->bindParam(':file_path', $file_path);
            $stmt->bindParam(':file_type', $file_type);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':description', $description);
            $stmt->bindParam(':uploaded_at', $uploaded_at);
            $stmt->execute();
        }

        // Redirect after success
        header("Location: index.php");
        exit;

    } catch (PDOException $e) {
        echo "Database Error: " . $e->getMessage();
    }
}
