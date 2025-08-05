<?php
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

// Handle deletion
if (isset($_POST['user_id'])) {
    $user_id = $_POST['user_id'];

    // SQL to delete user by ID
    $sql = "DELETE FROM users WHERE user_id = ?";
    $stmt = $connection->prepare($sql);
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        // Success message with SweetAlert
        echo "<script>
                Swal.fire('Deleted!', 'User has been deleted.', 'success').then(() => {
                    window.location.href = 'Profile.php';
                });
              </script>";
    } else {
        // Error message
        echo "<script>
                Swal.fire('Error!', 'There was an issue deleting the user.', 'error').then(() => {
                    window.location.href = 'Profile.php';
                });
              </script>";
    }
    $stmt->close();
}

?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="layout.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.1/css/boxicons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="CSS/Nav.css">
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
            <li><a href="Enquiries.php"><i class='bx bx-envelope'></i> Enquiries</a></li>
            <li><a href="logout_code.php"><i class='bx bx-log-out'></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2>List of Users</h2>
        <a class="btn btn-primary" href="NewUserAssign.php" role="button">New Account Assign</a>
        <br><br>
        <table class="table">
            <thead>
                <tr>
                    <th>UserID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
<?php
// Fetch users from database and display in the table
$sql = "SELECT * FROM users";
$result = $connection->query($sql);

if (!$result) {
    die("Query failed: " . $connection->error);
}

while ($row = $result->fetch_assoc()) {
    echo "
    <tr>
        <td>{$row['user_id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td>{$row['phone']}</td>
        <td>{$row['address']}</td>
        <td>
            <a class='btn btn-primary btn-sm' href='Edit.php?id={$row['user_id']}'>Edit</a>
            <form action='' method='POST' style='display:inline;' onsubmit='return confirmDelete()'>
                <input type='hidden' name='user_id' value='{$row['user_id']}'>
                <button type='submit' class='btn btn-danger btn-sm'>Delete</button>
            </form>
        </td>
    </tr>";
}
?>
            </tbody>
        </table>
    </div>

    <script>
    function confirmDelete() {
        return Swal.fire({
            title: 'Are you sure?',
            text: 'This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel!'
        }).then((result) => {
            if (result.isConfirmed) {
                return true; // Form can be submitted
            } else {
                return false; // Prevent form submission
            }
        });
    }
    </script>

</body>
</html>
