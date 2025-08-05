<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Photo Gallery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
      /* Custom Styles */
      .card a {
        text-decoration: none; /* Remove underline */
        color: inherit; /* Inherit color from card */
      }

      .card a:hover {
        text-decoration: none; /* Keep no underline on hover */
        color: #0056b3; /* Hover color change */
      }

      .card-title {
        font-size: 1.25rem;
        font-weight: bold;
      }

      .card-body {
        padding: 1.5rem;
      }

      .container h2 {
        font-size: 2rem;
        font-weight: 700;
      }

      .text-muted {
        font-size: 1rem;
      }

      .price {
        font-size: 1.75rem;
        font-weight: bold;
        color: #28a745; /* Green color for price */
      }

      /* Ensure no underline on links in cards */
      .card a:focus, .card a:hover {
        text-decoration: none !important; /* Remove any underline on hover or focus */
        color: inherit !important; /* Ensure color stays consistent */
      }
    </style>
  </head>
  <body>
    
    <?php
    include 'Header.php';  // Include header
    include 'db.php';      // Include database connection

    // Define categories with their corresponding gallery IDs
    $categories = [7 => 'Wedding', 8 => 'Wildlife', 9 => 'Events'];
    $category_photos = [];

    // Fetch photos for each category from the database
    foreach ($categories as $gallery_id => $category_name) {
        $query = "SELECT 
                    p.photo_id, p.title, p.description, p.image_url, p.price, 
                    g.name AS gallery_name, g.description AS gallery_description
                  FROM photographs p
                  JOIN gallery_photos gp ON p.photo_id = gp.photo_id
                  JOIN galleries g ON gp.gallery_id = g.gallery_id
                  WHERE g.gallery_id = $gallery_id
                  ORDER BY p.upload_date DESC";

        $result = $conn->query($query);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $category_photos[$category_name][] = $row;
            }
        }
    }
    ?>

    <div class="container mt-5">
      <h2 class="text-center mb-4">Photo Gallery</h2>

      <?php
      // Loop through each category and display photos
      foreach ($categories as $gallery_id => $category_name) {
          echo "<h3 class='mt-4'>" . $category_name . " Photos</h3>";
          echo "<p>" . (isset($category_photos[$category_name][0]['gallery_description']) ? $category_photos[$category_name][0]['gallery_description'] : 'No description available for this gallery.') . "</p>";
          
          if (isset($category_photos[$category_name]) && !empty($category_photos[$category_name])) {
              echo "<div class='row row-cols-1 row-cols-md-3 g-4'>";

              foreach ($category_photos[$category_name] as $photo) {
                  $price = number_format($photo['price'], 2); // Format price

                  echo "<div class='col'>
                          <a href='UserContact.php?photo_id=" . $photo['photo_id'] . "'>  
                            <div class='card h-100'>
                              <img src='" . $photo['image_url'] . "' class='card-img-top' alt='" . $photo['title'] . "'>
                              <div class='card-body'>
                                <h5 class='card-title'>" . $photo['title'] . "</h5>
                                <p class='text-muted'>" . (isset($photo['description']) ? $photo['description'] : 'No description available') . "</p>
                                <div class='price'>$" . $price . "</div> <!-- Display price -->
                                <!-- Add a button below the photo description -->
                                <a href='UserContact.php?photo_id=" . $photo['photo_id'] . "' class='btn btn-primary mt-3'>Contact</a>
                              </div>
                            </div>
                          </a>
                        </div>";
              }

              echo "</div>";
          } else {
              echo "<p>No photos available in this category.</p>";
          }
      }
      ?>

    </div>

    <br>

    <?php include "Fooder.php"; ?> <!-- Include footer -->

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  </body>
</html>
