<?php

session_start();
// Database connection setup
$servername = "localhost";
$username = "root";
$password = "";
$database = "malcolm_photography";

$connection = new mysqli($servername, $username, $password, $database);

// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// Query for the number of enquiries by status (pending, accepted, rejected)
$enquiries_query = "SELECT status, COUNT(*) as count FROM enquiries GROUP BY status";
$enquiries_result = $connection->query($enquiries_query);

// Initialize counts for each status
$pending = 0;
$accepted = 0;
$rejected = 0;

// Process the result and get counts
while ($row = $enquiries_result->fetch_assoc()) {
    if ($row['status'] == 'pending') {
        $pending = $row['count'];
    } elseif ($row['status'] == 'accepted') {
        $accepted = $row['count'];
    } elseif ($row['status'] == 'rejected') {
        $rejected = $row['count'];
    }
}

// Query for the number of photographs
$photos_query = "SELECT COUNT(*) as count FROM photographs";
$photos_result = $connection->query($photos_query);
$photo_count = $photos_result->fetch_assoc()['count'];

// Query for the number of galleries
$galleries_query = "SELECT COUNT(*) as count FROM galleries";
$galleries_result = $connection->query($galleries_query);
$gallery_count = $galleries_result->fetch_assoc()['count'];
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Photographs</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="layout.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.1/css/boxicons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="CSS/Nav.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>

    <!-- Sidebar -->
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
        <h2>Dashboard</h2>
        <div class="row">
            <div class="col-md-3">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <h5 class="card-title">Accepted Enquiries</h5>
                        <p class="card-text"><?php echo $accepted; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <h5 class="card-title">Pending Enquiries</h5>
                        <p class="card-text"><?php echo $pending; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-danger">
                    <div class="card-body">
                        <h5 class="card-title">Rejected Enquiries</h5>
                        <p class="card-text"><?php echo $rejected; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5 class="card-title">Photographs</h5>
                        <p class="card-text"><?php echo $photo_count; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mt-3">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <h5 class="card-title">Galleries</h5>
                        <p class="card-text"><?php echo $gallery_count; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
