<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home Page</title>
  <!-- Linking CSS -->
  <link rel="stylesheet" href="CSS/HomeTopImage.css">
  <?php include 'Header.php'; ?>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
  <section class="slider-container">
    <div class="slider-images">
      <!-- Slider Image 1 -->
      <div class="slider-img">
        <img src="Images/W01.JPG" alt="Mike">
        <h1>Mike</h1>
        <div class="details">
          <h2>Mike</h2>
          <p>Web3 Developer</p>
        </div>
      </div>
      <!-- Slider Image 2 -->
      <div class="slider-img">
        <img src="Images/W01.JPG" alt="Samite">
        <h1>Samite</h1>
        <div class="details">
          <h2>Wildlife</h2>
          <p>WordPress Developer</p>
        </div>
      </div>
      <!-- Slider Image 3 -->
      <div class="slider-img">
        <img src="Images/W01.JPG" alt="Hashi">
        <h1>Hashi</h1>
        <div class="details">
          <h2>Hashi</h2>
          <p>Java Developer</p>
        </div>
      </div>
      <!-- Slider Image 4 -->
      <div class="slider-img active">
        <img src="Images/W01.JPG" alt="Kaity">
        <h1>Kaity</h1>
        <div class="details">
          <h2>Kaity</h2>
          <p>Web Developer</p>
        </div>
      </div>
      <!-- Slider Image 5 -->
      <div class="slider-img">
        <img src="Images/W01.JPG" alt="Lauren">
        <h1>Lauren</h1>
        <div class="details">
          <h2>Lauren</h2>
          <p>PHP Developer</p>
        </div>
      </div>
      <!-- Slider Image 6 -->
      <div class="slider-img">
        <img src="Images/W01.JPG" alt="Ryan">
        <h1>Ryan</h1>
        <div class="details">
          <h2>Ryan</h2>
          <p>SEO Developer</p>
        </div>
      </div>
      <!-- Slider Image 7 -->
      <div class="slider-img">
        <img src="Images/W01.JPG" alt="Dakes">
        <h1>Dakes</h1>
        <div class="details">
          <h2>Dakes</h2>
          <p>SQL Developer</p>
        </div>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section class="about-section py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">About Us</h2>
    <div class="row align-items-center">
      <!-- Image Column -->
      <div class="col-md-6 mb-4 mb-md-0">
        <img src="Images/W01.JPG" alt="About Us" class="img-fluid rounded shadow">
      </div>
      <!-- Text Column -->
      <div class="col-md-6">
        <h3>Our Mission</h3>
        <p>We are a team of passionate developers committed to providing innovative solutions. Our mission is to deliver high-quality, reliable, and scalable services to clients around the world. With a focus on excellence and customer satisfaction, we strive to help businesses succeed in an ever-evolving digital landscape.</p>
      </div>
    </div>
  </div>
</section>

<select name="text-center mb-4" id="">
  <form action="">
    <img src="" alt="">
  </form>
</select>

  <!-- Services Section -->
  <section class="services-section py-5">
    <div class="container">
      <h2 class="text-center mb-4">Our Services</h2>
      <div class="row">
        <!-- Service 1 -->
        <div class="col-md-4">
          <div class="card">
            <img src="Images/W01.JPG" alt="Service 1" class="card-img-top">
            <div class="card-body">
              <h5 class="card-title">Web Development</h5>
              <p class="card-text">We create responsive and user-friendly websites tailored to your needs. From design to deployment, we handle it all.</p>
            </div>
          </div>
        </div>
        <!-- Service 2 -->
        <div class="col-md-4">
          <div class="card">
            <img src="Images/W01.JPG" alt="Service 2" class="card-img-top">
            <div class="card-body">
              <h5 class="card-title">Mobile App Development</h5>
              <p class="card-text">Our team specializes in building mobile applications for both Android and iOS. We aim to provide seamless user experiences.</p>
            </div>
          </div>
        </div>
        <!-- Service 3 -->
        <div class="col-md-4">
          <div class="card">
            <img src="Images/W01.JPG" alt="Service 3" class="card-img-top">
            <div class="card-body">
              <h5 class="card-title">Digital Marketing</h5>
              <p class="card-text">Boost your online presence with our comprehensive digital marketing strategies, including SEO, SEM, and social media marketing.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="container mt-5">
    <div class="row g-3">
      <!-- First Photo -->
      <div class="col-md-4">
        <div class="photo-container">
          <img src="Images/1.png" alt="Photo 1">
          <div class="photo-caption">Mike - Web3 Developer</div>
        </div>
      </div>
      <!-- Second Photo -->
      <div class="col-md-4">
        <div class="photo-container">
          <img src="Images/2.png" alt="Photo 2">
          <div class="photo-caption">Samite - WordPress Developer</div>
        </div>
      </div>
      <!-- Third Photo -->
      <div class="col-md-4">
        <div class="photo-container">
          <img src="Images/3.png" alt="Photo 3">
          <div class="photo-caption">Hashi - Java Developer</div>
        </div>
      </div>
    </div>
  </div>

  <?php include 'Fooder.php'; ?>
  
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
