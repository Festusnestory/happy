<?php
session_start();
include 'connect_fl.php'; // this must set up $conn using PDO

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['txt_subscribe'])) {
    $email = trim($_POST['txt_subscribe']);

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        try {
            // Save email if it's not already in the database
            $stmt = $conn->prepare("INSERT IGNORE INTO subscriptions (email) VALUES (:email)");
            $stmt->bindParam(':email', $email);
            $stmt->execute();

            $_SESSION['subscribe_msg'] = "✅ Thank you for subscribing!";
        } catch (PDOException $e) {
            $_SESSION['subscribe_msg'] = "❌ Database error: " . $e->getMessage();
        }
    } else {
        $_SESSION['subscribe_msg'] = "❌ Invalid email address.";
    }
}

// Redirect back to previous page
$redirectURL = $_SERVER['HTTP_REFERER'] ?? 'index.php';
header("Location: $redirectURL");
exit();
?>
