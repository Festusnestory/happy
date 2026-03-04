<?php
require 'connect_fl.php'; // Your DB connection

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'] ?? null;
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'] ?? null;
    $location = $_POST['location'] ?? null;
    $organizer = $_POST['organizer'] ?? null;

    try {
        // Insert event
        $sql = "INSERT INTO events (name, description, event_date, event_time, location, organizer) 
                VALUES (:name, :description, :event_date, :event_time, :location, :organizer)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':event_date' => $event_date,
            ':event_time' => $event_time,
            ':location' => $location,
            ':organizer' => $organizer
        ]);

        // Fetch all subscriber emails
        $subStmt = $conn->query("SELECT email FROM subscribers");
        $subscribers = $subStmt->fetchAll(PDO::FETCH_ASSOC);

        // Email details
        $subject = "New Event: $name";
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: info@happymedia.com.na" . "\r\n";

        // Email body
        $message = "
            <h2>New Event Announcement</h2>
            <p><strong>$name</strong></p>
            <p>" . nl2br($description) . "</p>
            <p><strong>Date:</strong> $event_date<br>
            <strong>Time:</strong> " . ($event_time ?: 'To be announced') . "<br>
            <strong>Location:</strong> $location<br>
            <strong>Organizer:</strong> $organizer</p>
        ";

        // Send to each subscriber
        foreach ($subscribers as $subscriber) {
            $email = $subscriber['email'];
            mail($email, $subject, $message, $headers);
        }

        header("location: events.php");
        exit;

    } catch (PDOException $e) {
        echo "error: " . $e->getMessage();
    }
}
?>
