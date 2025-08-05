<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Malcolm Lismore - Photography Portfolio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1200px;
            margin: auto;
            padding-top: 30px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            color: #2c3e50;
        }
        .header p {
            font-size: 1.4rem;
            color: #7f8c8d;
        }
        .profile-img {
            width: 250px;
            height: 250px;
            margin: 30px auto;
            border-radius: 50%;
            display: block;
            object-fit: cover;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
        }
        .section-title {
            font-size: 2.2rem;
            color: #2c3e50;
            font-family: 'Playfair Display', serif;
            margin: 20px 0;
            text-align: center;
        }
        .about-me p, .skills ul, .experience ul {
            font-size: 1.1rem;
            color: #34495e;
            line-height: 1.8;
            margin: 15px 0;
            text-align: justify;
        }
        .skills ul, .experience ul {
            list-style-type: none;
            padding: 0;
        }
        .skills ul li, .experience ul li {
            margin: 10px 0;
        }
        .skills ul li::before, .experience ul li::before {
            content: "✓";
            color: #3498db;
            font-weight: bold;
            margin-right: 10px;
        }
        .contact {
            text-align: center;
            margin-top: 40px;
            background-color: #ecf0f1;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }
        .contact h2 {
            font-size: 2rem;
            font-family: 'Playfair Display', serif;
            color: #2c3e50;
        }
        .btn-primary {
            background-color: #3498db;
            border: none;
            padding: 10px 20px;
            font-size: 1.1rem;
            border-radius: 50px;
            margin-top: 20px;
        }
        .btn-primary:hover {
            background-color: #2980b9;
        }
        .footer {
            text-align: center;
            margin-top: 50px;
            padding: 20px;
            font-size: 1rem;
            color: #7f8c8d;
        }
    </style>
</head>
<body>
    <?php include "Header.php" ?>
    <div class="container">
        <!-- Header Section -->
        <div class="header">
            <h1>Malcolm Lismore</h1>
            <p>Freelance Photographer | North West Coast, Scotland</p>
        </div>

        <!-- Profile Image -->
        <img src="images/my03.jpg" alt="Malcolm Lismore" class="profile-img">

        <!-- About Me Section -->
        <div class="about-me">
            <h2 class="section-title">Who I Am</h2>
            <p>Hello! I’m Malcolm Lismore, a passionate freelance photographer based on Scotland's breathtaking North West coast. My work revolves around capturing the untamed beauty of rugged landscapes, vibrant wildlife, and coastal birds. With every click of my camera, I aim to create visuals that tell a story and inspire awe.</p>
            <p>Beyond nature photography, I am skilled in capturing life’s most cherished moments—be it weddings, portraits, or special events. My mission is to help clients relive those memories through timeless images.</p>
        </div>

        <!-- Skills Section -->
        <div class="skills">
            <h2 class="section-title">My Skills</h2>
            <ul>
                <li>Expertise in wildlife, landscape, and event photography</li>
                <li>Proficient in advanced editing software like Photoshop and Lightroom</li>
                <li>Skilled in creating striking compositions and lighting setups</li>
                <li>Ability to adapt to diverse environments for optimal shots</li>
            </ul>
    </div>

        <!-- Experience Section -->
        <div class="experience">
            <h2 class="section-title">My Experience</h2>
            <ul>
                <li>10+ years of professional photography experience</li>
                <li>Exhibited works in local art galleries</li>
                <li>Covered over 50 weddings and countless special events</li>
                <li>Published images in regional and wildlife magazines</li>
            </ul>
        </div>

        <!-- Contact Information Section -->
        <div class="contact">
            <h2>Let’s Collaborate</h2>
            <p>Whether you're looking to capture the essence of your special day or need a breathtaking landscape for your home, I’m here to bring your vision to life. Feel free to reach out to discuss your project.</p>
            <p><a href="contact.html" class="btn btn-primary">Contact Me</a></p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>&copy; 2024 Malcolm Lismore Photography. All rights reserved.</p>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
<?php include "Fooder.php" ?>
</html>
