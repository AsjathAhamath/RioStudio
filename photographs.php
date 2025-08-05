<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$username = $_SESSION['username'];

// Fetch all photographs
$photographs = [];
if ($conn) {
    $result = $conn->query("SELECT * FROM Photographs");
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $photographs[] = $row;
        }
    }
} else {
    echo "Database connection failed.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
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
    <style>
        .loader {
            display: none;
            border: 16px solid #f3f3f3;
            border-radius: 50%;
            border-top: 16px solid #3498db;
            width: 120px;
            height: 120px;
            animation: spin 2s linear infinite;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 9999;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    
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

<div class="main-content">
    <div class="topbar">
        <div class="user-info">
            <span>Welcome, <?php echo htmlspecialchars($username); ?></span>
        </div>
        <a href="logout_code.php" class="btn btn-danger btn-sm d-flex align-items-center">
    <i class='bx bx-log-out me-2'></i> Logout
</a>
    </div>
    <div class="content">
        <h1>Photographs</h1>
        <div class="photographs-section">
            <!-- Upload Form -->
            <form id="uploadForm" action="photograph_crud.php" method="POST" enctype="multipart/form-data" class="mb-4">
                <input type="hidden" name="create" value="1">
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" name="title" id="title" class="form-control" placeholder="Title" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" class="form-control" placeholder="Description" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="formFile" class="form-label">Image</label>
                    <input class="form-control" type="file" name="image" id="formFile" accept="image/*" required>
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <input type="text" name="category" id="category" class="form-control" placeholder="Category" required>
                </div>
                <div class="form-group">
                    <label for="upload_date">Upload Date</label>
                    <input type="date" name="upload_date" id="upload_date" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Upload</button>
            </form>

            <!-- Display Photographs -->
            <div class="row">
                <?php if (!empty($photographs)): ?>
                    <?php foreach ($photographs as $photo): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card">
                                <img src="<?php echo htmlspecialchars($photo['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($photo['title']); ?>">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($photo['title']); ?></h5>
                                    <p class="card-text"><?php echo htmlspecialchars($photo['description']); ?></p>
                                    <button class="btn btn-danger delete-btn" data-id="<?php echo $photo['photo_id']; ?>">Delete</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No photographs found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="loader"></div>

<script>
    $(document).ready(function() {
        // Handle form submission
        $('#uploadForm').on('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            $('.loader').show();
            $.ajax({
                url: 'photograph_crud.php',
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    $('.loader').hide();
                    Swal.fire('Success', 'Photograph uploaded successfully!', 'success').then(() => {
                        location.reload();
                    });
                },
                error: function() {
                    $('.loader').hide();
                    Swal.fire('Error', 'There was an error uploading the photograph.', 'error');
                }
            });
        });

        // Handle delete button click
        $('.delete-btn').on('click', function() {
            var photoId = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('.loader').show();
                    $.ajax({
                        url: 'photograph_crud.php',
                        type: 'POST',
                        data: { delete: true, photo_id: photoId },
                        success: function(response) {
                            $('.loader').hide();
                            Swal.fire('Deleted!', 'Your photograph has been deleted.', 'success').then(() => {
                                location.reload();
                            });
                        },
                        error: function() {
                            $('.loader').hide();
                            Swal.fire('Error', 'There was an error deleting the photograph.', 'error');
                        }
                    });
                }
            });
        });
    });
</script>
</body>
</html>