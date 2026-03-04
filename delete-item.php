<?php
include("connect_fl.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = $_POST['id'];

    // Get file path (optional)
    $stmt = $conn->prepare("SELECT file_path FROM media WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($item) {
        $file_path = $item['file_path'];

        // Delete DB record
        $stmt = $conn->prepare("DELETE FROM media WHERE id = ?");
        if ($stmt->execute([$id])) {
            // Delete the file
            if (file_exists($file_path)) {
                unlink($file_path);
            }

            header("Location: index.php?msg=deleted");
            exit;
        } else {
            echo "Failed to delete from database.";
        }
    } else {
        echo "Item not found.";
    }
} else {
    echo "Invalid request.";
}
?>
