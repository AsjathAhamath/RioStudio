<?php
include 'db.php';

// Check if request data is available
if (isset($_POST['enquiry_id']) && isset($_POST['status'])) {
    $enquiry_id = $_POST['enquiry_id'];
    $status = $_POST['status'];

    // Prepare SQL to update the status of the enquiry
    $stmt = $conn->prepare("UPDATE enquiries SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $enquiry_id);

    // Execute the query
    if ($stmt->execute()) {
        // If the query is successful, return 'success'
        echo 'success';
    } else {
        // If the query fails, return an error
        echo 'error';
    }

    // Close the statement
    $stmt->close();
} else {
    // If there is no enquiry_id or status, return error
    echo 'error';
}
?>
