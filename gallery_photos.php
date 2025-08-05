<?php
session_start();
include 'db.php';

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

// Add Photo to Gallery
function addPhotoToGallery($gallery_id, $photo_id) {
    global $conn;

    // Check if the gallery_id exists in the Galleries table
    $galleryCheck = $conn->prepare("SELECT * FROM Galleries WHERE gallery_id = ?");
    $galleryCheck->bind_param("i", $gallery_id);
    $galleryCheck->execute();
    $galleryResult = $galleryCheck->get_result();

    // Check if the photo_id exists in the Photographs table
    $photoCheck = $conn->prepare("SELECT * FROM Photographs WHERE photo_id = ?");
    $photoCheck->bind_param("i", $photo_id);
    $photoCheck->execute();
    $photoResult = $photoCheck->get_result();

    // If both the gallery and photo exist, insert the data into Gallery_Photos
    if ($galleryResult->num_rows > 0 && $photoResult->num_rows > 0) {
        $stmt = $conn->prepare("INSERT INTO Gallery_Photos (gallery_id, photo_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $gallery_id, $photo_id);
        $stmt->execute();
        $stmt->close();
        echo "Photo added to gallery successfully!";
    } else {
        echo "Error: Either the Gallery ID or Photo ID does not exist.";
    }

    $galleryCheck->close();
    $photoCheck->close();
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        addPhotoToGallery($_POST['gallery_id'], $_POST['photo_id']);
    } elseif (isset($_POST['remove'])) {
        removePhotoFromGallery($_POST['gallery_id'], $_POST['photo_id']);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Photos in Gallery</title>
    <link rel="stylesheet" href="CSS/Galleries.css">
    <link rel="stylesheet" href="CSS/Nav.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.1/css/boxicons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Sidebar Navigation -->
    <form action="gallery_crud.php" method="POST">
        <button type="submit" name="create" class="btn btn-primary">ADD</button>
    </form>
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
        <h2>Manage Photos in Gallery</h2>

        <!-- Add Photo to Gallery Form -->
        <h3 class="mb-4">Add Photo</h3>
        <form method="POST" action="" class="mb-5">
            <div class="mb-3">
                <label for="gallery_id" class="form-label">Select Gallery:</label>
                <select name="gallery_id" id="gallery_id" class="form-select" required>
                    <?php 
                    $result = $conn->query("SELECT * FROM Galleries");
                    while ($gallery = $result->fetch_assoc()) { ?>
                        <option value="<?= $gallery['gallery_id'] ?>"><?= $gallery['name'] ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="photo_id" class="form-label">Photo ID:</label>
                <input type="number" name="photo_id" id="photo_id" class="form-control" required>
            </div>
            <button type="submit" name="add" class="btn btn-success">Add Photo</button>
        </form>

        <hr class="my-5">

        <!-- Remove Photo from Gallery Form -->
        <h3 class="mb-4">Remove Photo</h3>
        <form method="POST" action="">
            <div class="mb-3">
                <label for="gallery_id" class="form-label">Select Gallery:</label>
                <select name="gallery_id" id="gallery_id" class="form-select" required>
                    <?php 
                    $result = $conn->query("SELECT * FROM Galleries");
                    while ($gallery = $result->fetch_assoc()) { ?>
                        <option value="<?= $gallery['gallery_id'] ?>"><?= $gallery['name'] ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="photo_id" class="form-label">Photo ID:</label>
                <input type="number" name="photo_id" id="photo_id" class="form-control" required>
            </div>
            <button type="submit" name="remove" class="btn btn-danger">Remove Photo</button>
        </form>
        <hr>

        <!-- Display Added Photos in Gallery -->
        <h3>Gallery Photos</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Gallery Name</th>
                    <th>Photo ID</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT g.name AS gallery_name, gp.photo_id 
                        FROM Gallery_Photos gp
                        INNER JOIN Galleries g ON gp.gallery_id = g.gallery_id";
                $result = $conn->query($query);
                while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= htmlspecialchars($row['gallery_name']) ?></td>
                        <td><?= htmlspecialchars($row['photo_id']) ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <div class="row">
                <?php if (!empty($photographs)): ?>
                    <?php foreach ($photographs as $photo): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card">
                                <br>
                                <img src="<?php echo htmlspecialchars($photo['image_url']); ?>" 
                                    class="card-img-top mx-auto d-block" 
                                    alt="<?php echo htmlspecialchars($photo['title']); ?>" 
                                    style="width: 280px; height: 250px;">
                                <div class="card-body">
                                    <h5 class="card-title">Photo ID: <?php echo htmlspecialchars($photo['photo_id']); ?></h5>
                                    <p class="card-text"><?php echo htmlspecialchars($photo['description']); ?></p>
                                </div>
                            </div>
                        </div>

                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No photographs found.</p>
                    <?php endif; ?>
        </div>

    </div>
</body>
</html>
