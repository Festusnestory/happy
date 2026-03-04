<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    include("connect_fl.php");

    // Get form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $years_of_experience = $_POST['years_of_experience'];
    $created_at = date('Y-m-d H:i:s'); // current timestamp
    $designer_id = isset($_POST['designer_id']) ? intval($_POST['designer_id']) : 0;

    // Handle Profile Picture Upload
    $profile_picture = null;
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $profile_picture = 'uploads/' . basename($_FILES['profile_picture']['name']);
        move_uploaded_file($_FILES['profile_picture']['tmp_name'], $profile_picture);
    }

    try {
        if ($designer_id > 0) {
            // UPDATE existing record
            $sql = "UPDATE designers SET name = :name, years_of_experience = :years_of_experience, email = :email, phone_number = :phone";
            
            if ($profile_picture) {
                $sql .= ", profile_picture = :profile_picture";
            }

            $sql .= " WHERE id = :designer_id";

            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':years_of_experience', $years_of_experience);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':phone', $phone);
            $stmt->bindParam(':designer_id', $designer_id);

            if ($profile_picture) {
                $stmt->bindParam(':profile_picture', $profile_picture);
            }

            $stmt->execute();
            header("Location: designer_list.php?updated=true");
        } else {
            // INSERT new record
            $stmt = $conn->prepare("INSERT INTO designers (name, profile_picture, years_of_experience, email, phone_number, created_at) 
                                   VALUES (:name, :profile_picture, :years_of_experience, :email, :phone, :created_at)");
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':profile_picture', $profile_picture);
            $stmt->bindParam(':years_of_experience', $years_of_experience);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':phone', $phone);
            $stmt->bindParam(':created_at', $created_at);
            $stmt->execute();

            header("Location: designer_list.php?registered=true");
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
