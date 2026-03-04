<?php
include 'connect_fl.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['media_id'], $_POST['designer_id'])) {
    $mediaId = (int) $_POST['media_id'];
    $designer_id = (int) $_POST['designer_id'];
    $ipAddress = $_SERVER['REMOTE_ADDR'];

    // Check if user already liked this media
    $checkStmt = $conn->prepare("SELECT id FROM likes WHERE media_id = ? AND ip_address = ?");
    $checkStmt->execute([$mediaId, $ipAddress]);

    if ($checkStmt->rowCount() > 0) {
        echo json_encode(['success' => false, 'message' => 'You already liked this.']);
        exit;
    }

    // Insert like
    $insertStmt = $conn->prepare("INSERT INTO likes (media_id, designer_id, ip_address) VALUES (?, ?, ?)");
    $insertStmt->execute([$mediaId, $designer_id, $ipAddress]);

    // Get updated like count
    $countStmt = $conn->prepare("SELECT COUNT(*) FROM likes WHERE media_id = ?");
    $countStmt->execute([$mediaId]);
    $likeCount = $countStmt->fetchColumn();

    echo json_encode(['success' => true, 'like_count' => $likeCount]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request.']);
