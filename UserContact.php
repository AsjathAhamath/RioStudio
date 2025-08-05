<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Malcolm Photography - Contact Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
    <!-- Header Include -->
    <?php include "Header.php"; ?>

    <!-- Contact Section -->
    <div class="container mt-5">
        <section id="contact" class="mt-5">
            <h2 class="text-center mb-4">Contact Malcolm</h2>
            <p class="text-center text-muted">Feel free to reach out for any photography needs or inquiries.</p>

            <!-- Display Message (Success/Error) -->
            <div id="response-message" class="text-center mb-4"></div>

            <form id="enquiry-form" class="p-4 shadow-lg rounded bg-light">
                <!-- Name Field -->
                <div class="form-group mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Enter your full name" required>
                </div>

                <!-- Email Address Field -->
                <div class="form-group mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email address" required>
                </div>

                <!-- Event Type Field -->
                <div class="form-group mb-3">
                    <label for="event_type" class="form-label">Event Type</label>
                    <input type="text" id="event_type" name="event_type" class="form-control" placeholder="e.g., Wedding, Birthday, Corporate Event" required>
                </div>

                <!-- Event Date Field -->
                <div class="form-group mb-3">
                    <label for="event_date" class="form-label">Event Date</label>
                    <input type="date" id="event_date" name="event_date" class="form-control" required>
                </div>

                <!-- Location Field -->
                <div class="form-group mb-3">
                    <label for="location" class="form-label">Location</label>
                    <input type="text" id="location" name="location" class="form-control" placeholder="Enter the event location" required>
                </div>

                <!-- Message Field -->
                <div class="form-group mb-4">
                    <label for="message" class="form-label">Message</label>
                    <textarea id="message" name="message" class="form-control" rows="5" placeholder="Describe your inquiry or provide additional details" required></textarea>
                </div>

                <!-- Submit Button -->
                <div class="text-center">
                    <button type="submit" class="btn btn-primary px-5">Send</button>
                </div>
            </form>
        </section>
    </div>

    <!-- Footer Include -->
    <?php include "Fooder.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
        $(document).ready(function() {
            $("#enquiry-form").on("submit", function(event) {
                event.preventDefault();  // Prevent form from refreshing the page
                
                $.ajax({
                    url: "store_enquiry.php",
                    type: "POST",
                    data: $(this).serialize(),
                    success: function(response) {
                        $("#response-message").html('<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>Success!</strong> ' + response + '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    },
                    error: function() {
                        $("#response-message").html('<div class="alert alert-danger alert-dismissible fade show" role="alert"><strong>Error!</strong> There was an issue submitting your enquiry. Please try again later.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    }
                });
            });
        });
    </script>
</body>

</html>
