<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = ""; // Use your database password here
$dbname = "malcolm_photography";

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $event_type = htmlspecialchars($_POST['event_type']);
    $event_date = htmlspecialchars($_POST['event_date']);
    $location = htmlspecialchars($_POST['location']);
    $message = htmlspecialchars($_POST['message']);

    // Database connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        echo "Error: Could not connect to the database. Please try again later.";
        exit();
    }

    // Insert query for 'cus' table (customer info)
    $sql2 = "INSERT INTO cus (name, email) VALUES (?, ?)";

    // Prepare and bind statement for the 'cus' table
    if ($stmt = $conn->prepare($sql2)) {
        $stmt->bind_param("ss", $name, $email);

        // Execute the query
        if (!$stmt->execute()) {
            echo "There was an issue submitting your customer data. Please try again later.";
            $stmt->close();
            $conn->close();
            exit();
        }
        $customer_id = $conn->insert_id; // Get the last inserted customer_id
        $stmt->close(); // Close the 'cus' statement after execution
    }

    // Insert query for 'enquiries' table (enquiry info)
    $sql = "INSERT INTO enquiries (customer_id, event_type, event_date, location, message, status) VALUES (?, ?, ?, ?, ?, 'pending')";

    // Prepare and bind statement for the 'enquiries' table
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("issss", $customer_id, $event_type, $event_date, $location, $message);

        // Execute the query
        if ($stmt->execute()) {
            echo "Your enquiry has been submitted successfully. We will get back to you shortly.";
        } else {
            echo "There was an issue submitting your enquiry. Please try again later.";
        }
        $stmt->close(); // Close the 'enquiries' statement after execution
    }

    // Close the database connection
    $conn->close();
}
?>
