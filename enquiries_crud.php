<?php
session_start();
include 'db.php';

// Fetch all enquiries along with customer details (name and email)
function getAllEnquiries() {
    global $conn;
    // SQL query to join enquiries with customer details
    $stmt = $conn->prepare("SELECT enquiries.*, cus.name, cus.email FROM enquiries JOIN cus ON enquiries.customer_id = cus.id");
    $stmt->execute();
    $result = $stmt->get_result();
    $enquiries = [];
    
    // Fetch each enquiry and customer data
    while ($row = $result->fetch_assoc()) {
        $enquiries[] = $row;
    }
    $stmt->close();
    
    return $enquiries;
}

// Get all enquiries from the database
$enquiries = getAllEnquiries();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enquiries</title>
    
    <!-- Bootstrap CSS for styling -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Boxicons CSS for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.1/css/boxicons.min.css">
    <link rel="stylesheet" href="CSS/Nav.css">
</head>
<body>

<!-- Sidebar Navigation -->
<div class="sidebar">
    <h3>My Dashboard</h3>
    <ul>
        <li><a href="dashboard.php"><i class='bx bx-home'></i> Home</a></li>
        <li><a href="Profile.php"><i class='bx bx-user'></i> Profile</a></li>
        <li><a href="Gallery_crud.php"><i class='bx bx-photo-album'></i> Galleries Manage</a></li>
        <li><a href="Gallery_photos.php"><i class='bx bx-photo-album'></i> Add Galleries Pictures</a></li>
        <li><a href="photographs.php"><i class='bx bx-image'></i> Photographs</a></li>
        <li><a href="enquiries_crud.php"><i class='bx bx-envelope'></i> Enquiries</a></li>
        <li><a href="logout_code.php"><i class='bx bx-log-out'></i> Logout</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">
    <h2>Enquiry List</h2>
    
    <!-- Table to display enquiries -->
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Enquiry ID</th>
                <th>Event Type</th>
                <th>Event Date</th>
                <th>Location</th>
                <th>Message</th>
                <th>Status</th>
                <th>Customer Name</th> <!-- New column for Customer Name -->
                <th>Customer Email</th> <!-- New column for Customer Email -->
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <!-- Loop through each enquiry and display in a table row -->
            <?php foreach ($enquiries as $enquiry): ?>
                <tr id="enquiry_<?php echo isset($enquiry['id']) ? $enquiry['id'] : ''; ?>">
                    <td><?php echo isset($enquiry['id']) ? $enquiry['id'] : 'N/A'; ?></td>
                    <td><?php echo isset($enquiry['event_type']) ? $enquiry['event_type'] : 'N/A'; ?></td>
                    <td><?php echo isset($enquiry['event_date']) ? $enquiry['event_date'] : 'N/A'; ?></td>
                    <td><?php echo isset($enquiry['location']) ? $enquiry['location'] : 'N/A'; ?></td>
                    <td><?php echo isset($enquiry['message']) ? $enquiry['message'] : 'N/A'; ?></td>
                    <td id="status_<?php echo isset($enquiry['id']) ? $enquiry['id'] : ''; ?>">
                        <?php echo isset($enquiry['status']) ? $enquiry['status'] : 'N/A'; ?>
                    </td>
                    <td><?php echo isset($enquiry['name']) ? $enquiry['name'] : 'N/A'; ?></td> <!-- Display Customer's Name -->
                    <td><?php echo isset($enquiry['email']) ? $enquiry['email'] : 'N/A'; ?></td> <!-- Display Customer's Email -->
                    <td>
                        <!-- Status select dropdown -->
                        <select id="statusSelect_<?php echo isset($enquiry['id']) ? $enquiry['id'] : ''; ?>" 
                                class="form-select" onchange="updateStatus(<?php echo isset($enquiry['id']) ? $enquiry['id'] : '0'; ?>)">
                            <option value="pending" <?php echo isset($enquiry['status']) && $enquiry['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="accepted" <?php echo isset($enquiry['status']) && $enquiry['status'] == 'accepted' ? 'selected' : ''; ?>>Accepted</option>
                            <option value="rejected" <?php echo isset($enquiry['status']) && $enquiry['status'] == 'rejected' ? 'selected' : ''; ?>>Rejected</option>
                        </select>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- AJAX script to update enquiry status dynamically -->
<script>
function updateStatus(enquiry_id) {
    var status = document.getElementById('statusSelect_' + enquiry_id).value;

    $.ajax({
        url: 'update_status.php',  // PHP file to handle the status update
        type: 'POST',
        data: { enquiry_id: enquiry_id, status: status },
        success: function(response) {
            // If the update is successful, dynamically update the status text on the page
            if (response == 'success') {
                document.getElementById('status_' + enquiry_id).innerText = status;
            } else {
                alert('Error updating status');
            }
        },
        error: function() {
            alert('AJAX request failed');
        }
    });
}

</script>

<!-- Bootstrap JS for handling dropdowns and modals -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
