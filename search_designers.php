<?php
include("connect_fl.php");

if (isset($_POST['keyword'])) {
    $keyword = $_POST['keyword'];

    $stmt = $conn->prepare("SELECT id, name FROM designers WHERE name LIKE ? LIMIT 10");
    $stmt->execute(["%$keyword%"]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($results as $row) {
        echo '<div class="suggestion-item" data-id="' . $row['id'] . '" style="padding: 5px; cursor:pointer; border-bottom: 1px solid #ddd;">' . htmlspecialchars($row['name']) . '</div>';
    }

    if (count($results) === 0) {
        echo '<div style="padding:5px; color:#999;">No matches found</div>';
    }
}
?>
