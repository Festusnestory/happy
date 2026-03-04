<?php
if (isset($_GET['id'])) {
    include("connect_fl.php");

    $designer_id = intval($_GET['id']);

    try {
        // Optionally: delete associated files (profile picture) if stored
        $stmt = $conn->prepare("SELECT profile_picture FROM designers WHERE id = :id");
        $stmt->bindParam(':id', $designer_id);
        $stmt->execute();
        $designer = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($designer && !empty($designer['profile_picture']) && file_exists($designer['profile_picture'])) {
            unlink($designer['profile_picture']);
        }

        // Delete designer
        $stmt = $conn->prepare("DELETE FROM designers WHERE id = :id");
        $stmt->bindParam(':id', $designer_id);
        $stmt->execute();

        header("Location: designer_list.php?deleted=true");
        exit();
    } catch (PDOException $e) {
        echo "Error deleting designer: " . $e->getMessage();
    }
} else {
    echo "Invalid request.";
}
?>
