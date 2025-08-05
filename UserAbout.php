<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Malcolm Lismore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .about-section {
            background-color: #f8f9fa;
            padding: 50px 0;
        }
        .profile-image {
            border-radius: 10px;
            max-width: 100%;
            height: auto;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .about-text {
            font-size: 1.1rem;
            line-height: 1.8;
        }
    </style>
</head>
<body>
    <?php include "Header.php"; ?> 

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <!-- Profile Image -->
                <div class="col-md-5">
                    <img src="Images/my03.jpg" alt="Malcolm Lismore" class="profile-image">
                </div>
                <!-- About Text -->
                <div class="col-md-7">
                    <h2>About Malcolm Lismore</h2>
                    <p class="about-text">
                        Malcolm Lismore is a talented freelance photographer based on the breathtaking North West coast of Scotland. With a deep-rooted passion for the natural world, he has spent years capturing the rugged beauty of the Scottish landscape, the majesty of its wildlife, and the charm of its coastal birds. His photography speaks to the soul, celebrating the untamed splendor of nature.
                    </p>
                    <p class="about-text">
                        Beyond his love for nature, Malcolm offers his expertise for weddings, portraits, and special events. Whether it’s a couple’s big day or a unique family gathering, Malcolm’s eye for detail and ability to tell stories through his lens make him the perfect choice for capturing unforgettable moments.
                    </p>
                    <p class="about-text">
                        Always striving to expand his reach and showcase his skills, Malcolm is excited to connect with new clients through this website. Explore his work, and feel free to make an enquiry about how he can bring your vision to life.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <?php include "Fooder.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
