<?php
include 'connect_fl.php';

function getUserIP() {
    return $_SERVER['HTTP_CLIENT_IP'] ?? 
           $_SERVER['HTTP_X_FORWARDED_FOR'] ?? 
           $_SERVER['REMOTE_ADDR'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['designer_id'])) {
    $designer_id = intval($_POST['designer_id']);
    $ip = getUserIP();

    $stmt = $conn->prepare("SELECT COUNT(*) FROM email_clicks WHERE ip_address = :ip AND designer_id = :designer_id");
    $stmt->execute(['ip' => $ip, 'designer_id' => $designer_id]);
    $exists = $stmt->fetchColumn();

    if (!$exists) {
        $stmt = $conn->prepare("INSERT INTO email_clicks (designer_id, ip_address) VALUES (:designer_id, :ip)");
        $stmt->execute(['designer_id' => $designer_id, 'ip' => $ip]);
    }
}
?>
