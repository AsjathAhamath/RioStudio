<?php
session_start();

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create'])) {
        // Handle photograph upload
        $title = $_POST['title'];
        $description = $_POST['description'];
        $category = $_POST['category'];
        $upload_date = $_POST['upload_date'];
        $image = $_FILES['image'];

        // Validate and upload image
        if ($image['error'] === UPLOAD_ERR_OK) {
            $imagePath = 'uploads/' . basename($image['name']);
            if (move_uploaded_file($image['tmp_name'], $imagePath)) {
                // Insert photograph details into database
                $stmt = $conn->prepare("INSERT INTO Photographs (title, description, image_url, category, upload_date) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $title, $description, $imagePath, $category, $upload_date);
                if ($stmt->execute()) {
                    echo json_encode(['status' => 'success']);
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Database insertion failed.']);
                }
                $stmt->close();
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Image upload failed.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid image file.']);
        }
    } elseif (isset($_POST['delete'])) {
        // Handle photograph deletion
        $photo_id = $_POST['photo_id'];
        $stmt = $conn->prepare("DELETE FROM Photographs WHERE photo_id = ?");
        $stmt->bind_param("i", $photo_id);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database deletion failed.']);
        }
        $stmt->close();
    }
}

$conn->close();
?>
// Ensure the uploads directory exists
if (!is_dir('uploads')) {
    mkdir('uploads', 0777, true);
}