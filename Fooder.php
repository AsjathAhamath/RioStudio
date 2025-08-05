<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Footer</title>
    <link rel="stylesheet" href="CSS/Fooder.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
      .hover-link:hover {
        background-color: rgba(255, 255, 255, 0.1);
        transition: 0.3s ease;
      }
      .footer {
        position: relative;
        bottom: 0;
        width: 100%;
      }
    </style>
  </head>
  <body>

    <!-- Footer Section -->
    <footer class="footer bg-dark text-white py-4">
      <div class="container">
        <div class="row text-center text-md-start">

          <!-- About Malcolm Section -->
          <div class="col-md-4 mb-4 mb-md-0">
            <h5>About Malcolm</h5>
            <p>
              Malcolm Lismore is a passionate freelance photographer from the North West coast of Scotland, 
              specializing in landscape, wildlife, and event photography. Capturing the beauty of nature and special moments, 
              Malcolm offers unique services for all occasions.
            </p>
          </div>

          <!-- Quick Links Section -->
          <div class="col-md-4 mb-4 mb-md-0">
            <h5 class="text-white mb-3">Quick Links</h5>
            <ul class="list-unstyled">
              <li><a href="index.php" class="text-white text-decoration-none d-block py-2 px-3 rounded hover-link">Home</a></li>
              <li><a href="UserAbout.php" class="text-white text-decoration-none d-block py-2 px-3 rounded hover-link">About Malcolm</a></li>
              <li><a href="Portfolio.php" class="text-white text-decoration-none d-block py-2 px-3 rounded hover-link">Portfolio</a></li>
              <li><a href="UserGallery.php" class="text-white text-decoration-none d-block py-2 px-3 rounded hover-link">Gallery</a></li>
              <li><a href="UserContact.php" class="text-white text-decoration-none d-block py-2 px-3 rounded hover-link">Contact Us</a></li>
            </ul>
          </div>
          
          <!-- Social Media Section -->
          <div class="col-md-4">
            <h5>Follow Malcolm</h5>
            <a href="https://www.facebook.com/fakeprofile" class="text-white me-3" aria-label="Facebook">
              <i class="bi bi-facebook fs-4"></i>
            </a>
            <a href="https://www.twitter.com/fakeprofile" class="text-white me-3" aria-label="Twitter">
              <i class="bi bi-twitter fs-4"></i>
            </a>
            <a href="https://www.instagram.com/fakeprofile" class="text-white me-3" aria-label="Instagram">
              <i class="bi bi-instagram fs-4"></i>
            </a>
            <a href="https://www.linkedin.com/in/fakeprofile" class="text-white" aria-label="LinkedIn">
              <i class="bi bi-linkedin fs-4"></i>
            </a>
          </div>
        </div>

        <!-- Footer Bottom Section -->
        <div class="row mt-4">
          <div class="col text-center">
            <p class="mb-0">&copy; 2024 Malcolm Lismore Photography. All rights reserved.</p>
          </div>
        </div>
      </div>
    </footer>

    <!-- Bootstrap Icons CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>
