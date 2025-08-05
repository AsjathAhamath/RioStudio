<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Malcolm Lismore Photography</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .hero {
      background: url('Images/W01.JPG') center/cover no-repeat;
      height: 100vh;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }
  </style>
</head>
<body>
  <!-- Hero Section -->
  <header class="hero">
    <div>
      <h1 class="display-4">Malcolm Lismore Photography</h1>
      <p class="lead">Capturing the beauty of Scotland's landscapes and wildlife.</p>
      <a href="#about" class="btn btn-primary btn-lg mt-3">Learn More</a>
    </div>
  </header>

  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="#">ML Photography</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#pricing">Pricing</a></li>
          <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- About Section -->
  <section id="about" class="py-5">
    <div class="container text-center">
      <h2 class="mb-4">About Malcolm</h2>
      <p>Malcolm Lismore is a freelance photographer with a passion for the natural world. Based on the rugged northwest coast of Scotland, he specializes in landscapes, wildlife, and coastal birds while also capturing weddings, portraits, and special events.</p>
      <img src="Images/malcolm.jpg" class="img-fluid rounded-circle mt-4" alt="Malcolm Lismore">
    </div>
  </section>
</body>
</html>
