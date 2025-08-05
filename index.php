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
<style>
    .container {
    max-width: 600px;
    margin: 0 auto;
}

h2.text-center {
    margin-bottom: 30px;
    font-size: 24px;
    color: #333;
}

.form-group {
    margin-bottom: 15px;
}

label {
    font-weight: bold;
    color: #555;
}

input, textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
}

textarea {
    resize: vertical;
}

button {
    background-color: #007bff;
    color: #fff;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

button:hover {
    background-color: #0056b3;
}

</style>
<body>
    <section class="slider-container">
    <div class="slider-images">
        <!-- Wildlife Images -->
        <div class="slider-img">
        <img src="Images/W02.JPG" alt="Golden Sunrise">
        <h1 style="font-size: 24px;">Golden Sunrise</h1>
        <div class="details">
            <h2 style="font-size: 18px;">Nature's Majesty</h2>
            <p style="font-size: 14px;">Experience the serenity of wildlife at dawn.</p>
        </div>
        </div>
        <div class="slider-img">
        <img src="Images/W03.JPG" alt="Into the Wild">
        <h1 style="font-size: 24px;">Into the Wild</h1>
        <div class="details">
            <h2 style="font-size: 18px;">Wilderness Explorer</h2>
            <p style="font-size: 14px;">Discover the untamed beauty of nature.</p>
        </div>
        </div>
        <div class="slider-img">
        <img src="Images/W04.JPG" alt="Silent Forest">
        <h1 style="font-size: 24px;">Silent Forest</h1>
        <div class="details">
            <h2 style="font-size: 18px;">Harmony of Life</h2>
            <p style="font-size: 14px;">Find peace amidst the lush greenery.</p>
        </div>
        </div>

        <!-- Wedding Images -->
        <div class="slider-img active">
        <img src="Images/wed01.JPG" alt="Elegant Union">
        <h1 style="font-size: 24px;">Elegant Union</h1>
        <div class="details">
            <h2 style="font-size: 18px;">A Moment to Cherish</h2>
            <p style="font-size: 14px;">Celebrating love in timeless style.</p>
        </div>
        </div>
        <div class="slider-img">
        <img src="Images/wed02.JPG" alt="Blissful Bride">
        <h1 style="font-size: 24px;">Blissful Bride</h1>
        <div class="details">
            <h2 style="font-size: 18px;">Beauty and Grace</h2>
            <p style="font-size: 14px;">Capturing the essence of happiness.</p>
        </div>
        </div>
        <div class="slider-img">
        <img src="Images/Wed03.JPG" alt="Forever Begins">
        <h1 style="font-size: 24px;">Forever Begins</h1>
        <div class="details">
            <h2 style="font-size: 18px;">Vows of Eternity</h2>
            <p style="font-size: 14px;">A journey of love starts here.</p>
        </div>
        </div>
        <div class="slider-img">
        <img src="Images/wed04.JPG" alt="Joyful Celebration">
        <h1 style="font-size: 24px;">Joyful Celebration</h1>
        <div class="details">
            <h2 style="font-size: 18px;">Hearts United</h2>
            <p style="font-size: 14px;">A festive gathering of love and family.</p>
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
        <img src="Images/my03.JPG" alt="Scottish Landscape Photography" class="img-fluid rounded shadow" style="width: 420px; height: 400px;">
      </div>
       <!-- Text Column -->
    <div class="col-md-6">
    <h3>Our Mission</h3>
    <p>Welcome to the world of Malcolm Lismore Photography, where the rugged beauty of the Scottish coastline and its captivating wildlife meet the artistry of fine photography. Malcolm is passionate about capturing the natural world’s essence and creating timeless memories for his clients. Whether you’re drawn to breathtaking landscapes or need a skilled photographer for your special day, Malcolm’s dedication and creativity ensure an exceptional experience.</p>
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
      <!-- Service 1: Wedding Photography -->
      <div class="col-md-4">
        <div class="card">
          <img src="Images/Wed03.JPG" alt="Wedding Photography" class="card-img-top">
          <div class="card-body">
            <h5 class="card-title">Wedding Photography</h5>
            <p class="card-text">Capture your special moments with stunning wedding photography. We create timeless memories of your big day.</p>
          </div>
        </div>
      </div>
      <!-- Service 2: Wildlife Photography -->
      <div class="col-md-4">
        <div class="card">
          <img src="Images/W05.JPG" alt="Wildlife Photography" class="card-img-top">
          <div class="card-body">
            <h5 class="card-title">Wildlife Photography</h5>
            <p class="card-text">Explore the beauty of the natural world through our lens. Our wildlife photography captures the essence of nature.</p>
          </div>
        </div>
      </div>
      <!-- Service 3: Event Photography -->
      <div class="col-md-4">
        <div class="card">
          <img src="Images/f01.JPG" alt="Event Photography" class="card-img-top">
          <div class="card-body">
            <h5 class="card-title">Event Photography</h5>
            <p class="card-text">Whether it's a birthday, anniversary, or corporate event, we provide professional photography services to suit every occasion.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<div class="container mt-5">
      <section id="contact" class="mt-5">
        <h2 class="text-center mb-4">Contact Malcolm</h2>
        <p class="text-center text-muted">Feel free to reach out for any photography needs or inquiries.</p>
        
        <form action="store_enquiry.php" method="post" class="p-4 shadow-lg rounded bg-light">
          <!-- Name Field -->
          <div class="form-group mb-3">
            <label for="name" class="form-label">Name</label>
            <input 
              type="text" id="name" name="name" class="form-control" placeholder="Enter your full name" 
              required>
          </div>

          <!-- Email Address Field -->
          <div class="form-group mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input 
              type="email" id="email" name="email" class="form-control" placeholder="Enter your email address" required>
          </div>

          <!-- Event Type Field -->
          <div class="form-group mb-3">
            <label for="event_type" class="form-label">Event Type</label>
            <input 
              type="text" id="event_type" name="event_type" class="form-control" placeholder="e.g., Wedding, Birthday, Corporate Event" required>
          </div>

          <!-- Event Date Field -->
          <div class="form-group mb-3">
            <label for="event_date" class="form-label">Event Date</label>
            <input type="date" id="event_date" name="event_date" class="form-control" required>
          </div>

          <!-- Location Field -->
          <div class="form-group mb-3">
            <label for="location" class="form-label">Location</label>
            <input type="text"id="location"name="location" class="form-control" placeholder="Enter the event location" required>
          </div>

          <!-- Message Field -->
          <div class="form-group mb-4">
            <label for="message" class="form-label">Message</label>
            <textarea 
              id="message" name="message" class="form-control" rows="5" placeholder="Describe your inquiry or provide additional details" 
              required></textarea>
          </div>

          <!-- Submit Button -->
          <div class="text-center">
            <button type="submit" class="btn btn-primary px-5">Send</button>
          </div>
        </form>
      </section>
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
