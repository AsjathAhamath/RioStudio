<?php
session_start();
include 'db.php';

// Function to handle image upload
function uploadImage($file) {
    $target_dir = "uploads/";
    $target_file = $target_dir . basename($file["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if image file is a actual image or fake image
    $check = getimagesize($file["tmp_name"]);
    if ($check === false) {
        return ['status' => false, 'message' => 'File is not an image.'];
    }

    // Check file size
    if ($file["size"] > 500000) {
        return ['status' => false, 'message' => 'Sorry, your file is too large.'];
    }

    // Allow certain file formats
    if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        return ['status' => false, 'message' => 'Sorry, only JPG, JPEG, PNG & GIF files are allowed.'];
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        return ['status' => false, 'message' => 'Sorry, your file was not uploaded.'];
    } else {
        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            return ['status' => true, 'file_path' => $target_file];
        } else {
            return ['status' => false, 'message' => 'Sorry, there was an error uploading your file.'];
        }
    }
}

// Create Gallery
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    
    $stmt = $conn->prepare("INSERT INTO Galleries (name, description) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $description);
    if ($stmt->execute()) {
        $_SESSION['message'] = ['type' => 'success', 'text' => 'Gallery created successfully.'];
    } else {
        $_SESSION['message'] = ['type' => 'danger', 'text' => 'Failed to create gallery.'];
    }
    $stmt->close();
}

// Update Gallery
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $gallery_id = $_POST['gallery_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    
    $stmt = $conn->prepare("UPDATE Galleries SET name = ?, description = ? WHERE gallery_id = ?");
    $stmt->bind_param("ssi", $name, $description, $gallery_id);
    if ($stmt->execute()) {
        $_SESSION['message'] = ['type' => 'success', 'text' => 'Gallery updated successfully.'];
    } else {
        $_SESSION['message'] = ['type' => 'danger', 'text' => 'Failed to update gallery.'];
    }
    $stmt->close();
}

// Delete Gallery
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete'])) {
    $gallery_id = $_POST['gallery_id'];
    
    $stmt = $conn->prepare("DELETE FROM Galleries WHERE gallery_id = ?");
    $stmt->bind_param("i", $gallery_id);
    if ($stmt->execute()) {
        $_SESSION['message'] = ['type' => 'success', 'text' => 'Gallery deleted successfully.'];
    } else {
        $_SESSION['message'] = ['type' => 'danger', 'text' => 'Failed to delete gallery.'];
    }
    $stmt->close();
}

// Upload Image to Gallery
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['upload_image'])) {
    $gallery_id = $_POST['gallery_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $imageUpload = uploadImage($_FILES['image']);

    if ($imageUpload['status']) {
        $image_url = $imageUpload['file_path'];
        $stmt = $conn->prepare("INSERT INTO Photographs (title, description, image_url) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $description, $image_url);
        if ($stmt->execute()) {
            $photo_id = $stmt->insert_id;
            $stmt->close();

            $stmt = $conn->prepare("INSERT INTO Gallery_Photos (gallery_id, photo_id) VALUES (?, ?)");
            $stmt->bind_param("ii", $gallery_id, $photo_id);
            if ($stmt->execute()) {
                $_SESSION['message'] = ['type' => 'success', 'text' => 'Image uploaded successfully.'];
            } else {
                $_SESSION['message'] = ['type' => 'danger', 'text' => 'Failed to link image to gallery.'];
            }
        } else {
            $_SESSION['message'] = ['type' => 'danger', 'text' => 'Failed to upload image.'];
        }
        $stmt->close();
    } else {
        $_SESSION['message'] = ['type' => 'danger', 'text' => $imageUpload['message']];
    }
}
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Management</title>
    <link rel="stylesheet" href="CSS/Galleries.css">
    <link rel="stylesheet" href="CSS/Nav.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Boxicons CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.1/css/boxicons.min.css">

    <!-- Include Bootstrap CSS for alert styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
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
        <h2>Gallery Management</h2>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message']['type']; ?> alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['message']['text']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <!-- Create Gallery Form -->
        <div class="card mb-4">
            <div class="card-header">
            <h3>Create Gallery</h3>
            </div>
            <div class="card-body">
            <form method="POST" action="">
            <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary" name="create">Create</button>
            </form>
            </div>
        </div>

        <!-- List of Galleries -->
        <div class="card">
            <div class="card-header">
            <h3>Galleries</h3>
            </div>
            <div class="card-body">
            <table class="table table-striped">
            <thead>
            <tr>
                <th scope="col">Gallery ID</th>
                <th scope="col">Name</th>
                <th scope="col">Description</th>
                <th scope="col">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $result = $conn->query("SELECT * FROM Galleries");
            while ($row = $result->fetch_assoc()):
            ?>
            <tr>
                <th scope="row"><?php echo $row['gallery_id']; ?></th>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['description']; ?></td>
                <td>
                <form method="POST" action="" style="display:inline;">
                <button class="btn btn-warning btn-sm edit-btn" data-id="<?php echo $row['gallery_id']; ?>" data-name="<?php echo $row['name']; ?>" data-description="<?php echo $row['description']; ?>">Edit</button>

                
                    <input type="hidden" name="gallery_id" value="<?php echo $row['gallery_id']; ?>">
                    <button type="submit" class="btn btn-danger btn-sm" name="delete">Delete</button>
                </form>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
            </table>
            </div>
        </div>

        <!-- Update Gallery Form (Hidden by default) -->
        <div class="card mb-4" id="update-gallery-form" style="display:none;">
            <div class="card-header">
            <h3>Update Gallery</h3>
            </div>
            <div class="card-body">
            <form method="POST" action="">
            <input type="hidden" id="update-gallery-id" name="gallery_id">
            <div class="mb-3">
            <label for="update-name" class="form-label">Name</label>
            <input type="text" class="form-control" id="update-name" name="name" required>
            </div>
            <div class="mb-3">
            <label for="update-description" class="form-label">Description</label>
            <textarea class="form-control" id="update-description" name="description" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary" name="update">Update</button>
            </form>
            </div>
        </div>

        <script>
            document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('update-gallery-id').value = this.dataset.id;
                document.getElementById('update-name').value = this.dataset.name;
                document.getElementById('update-description').value = this.dataset.description;
                document.getElementById('update-gallery-form').style.display = 'block';
            });
            });
        </script>

    <!-- Bootstrap JS for alert dismissal functionality -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
