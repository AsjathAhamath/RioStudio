<?php
session_start();
require 'db.php'; // Include database connection file

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Retrieve user details
$user_id = $_SESSION['user_id'];
$sql = "SELECT name, email, phone, address FROM Users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $update_sql = "UPDATE Users SET name = ?, phone = ?, address = ? WHERE user_id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("sssi", $name, $phone, $address, $user_id);
    if ($update_stmt->execute()) {
        echo "<script>Swal.fire('Success!', 'Profile updated successfully.', 'success');</script>";
        // Refresh the page to show updated details
        header("Refresh:0");
    } else {
        echo "<script>Swal.fire('Error!', 'Failed to update profile.', 'error');</script>";
    }
}
?>