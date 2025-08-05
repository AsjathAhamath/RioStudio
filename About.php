<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Page</title>
  <!-- Linking CSS -->
  <link rel="stylesheet" href="CSS/AboutTopImage.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
  <section class="slider-container">
    <div class="slider-images">
      <!-- Slider Image 1 -->
      <div class="slider-img">
        <img src="Images/1.png" alt="Mike">
        <h1>Mike</h1>
        <div class="details">
          <h2>Mike</h2>
          <p>Web3 Developer</p>
        </div>
      </div>

      <!-- Slider Image 2 -->
      <div class="slider-img">
        <img src="Images/2.png" alt="Samite">
        <h1>Samite</h1>
        <div class="details">
          <h2>Samite</h2>
          <p>WordPress Developer</p>
        </div>
      </div>

      <!-- Slider Image 3 -->
      <div class="slider-img">
        <img src="Images/3.png" alt="Hashi">
        <h1>Hashi</h1>
        <div class="details">
          <h2>Hashi</h2>
          <p>Java Developer</p>
        </div>
      </div>

      <!-- Slider Image 4 -->
      <div class="slider-img active">
        <img src="Images/4.png" alt="Kaity">
        <h1>Kaity</h1>
        <div class="details">
          <h2>Kaity</h2>
          <p>Web Developer</p>
        </div>
      </div>

      <!-- Slider Image 5 -->
      <div class="slider-img">
        <img src="Images/5.png" alt="Lauren">
        <h1>Lauren</h1>
        <div class="details">
          <h2>Lauren</h2>
          <p>PHP Developer</p>
        </div>
      </div>

      <!-- Slider Image 6 -->
      <div class="slider-img">
        <img src="Images/6.png" alt="Ryan">
        <h1>Ryan</h1>
        <div class="details">
          <h2>Ryan</h2>
          <p>SEO Developer</p>
        </div>
      </div>

      <!-- Slider Image 7 -->
      <div class="slider-img">
        <img src="Images/7.png" alt="Dakes">
        <h1>Dakes</h1>
        <div class="details">
          <h2>Dakes</h2>
          <p>SQL Developer</p>
        </div>
      </div>
    </div>
  </section>

  <!-- jQuery Script -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $(document).ready(function () {
      $(".slider-img").on("click", function () {
        // Remove 'active' class from all images
        $(".slider-img").removeClass("active");
        // Add 'active' class to the clicked image
        $(this).addClass("active");
      });
    });
  </script>
</body>
</html>
