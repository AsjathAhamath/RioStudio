<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            font-family: 'Arial', sans-serif;
            overflow: hidden;
            position: relative;
        }

        .login-container {
            display: flex;
            max-width: 900px;
            width: 100%;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            overflow: hidden;
            position: relative;
            z-index: 2;
        }

        .form-section {
            flex: 1;
            padding: 40px;
        }

        .form-section h2 {
            margin-bottom: 20px;
            font-weight: 700;
            color: #333;
            text-align: center;
            font-size: 36px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #007bff;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }

        .form-section .form-group label {
            font-weight: 600;
            color: #555;
        }

        .form-section .form-control {
            border-radius: 5px;
        }

        .form-section .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            font-weight: 600;
            border-radius: 5px;
        }

        .form-section .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }

        .form-section .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
            font-weight: 600;
            border-radius: 5px;
        }

        .form-section .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #545b62;
        }

        .form-section .register-link {
            display: block;
            margin-top: 15px;
            text-align: center;
            font-weight: 600;
            color: #007bff;
            text-decoration: none;
        }

        .form-section .register-link:hover {
            color: #0056b3;
        }

        .image-section {
            flex: 1;
            background: url('https://img.freepik.com/premium-photo/cinematic-camera-icon-elegant-white-vector-logo-set-bold-black-background_983420-10327.jpg') no-repeat center center/cover;
        }

        /* Bubble animation */
        .bubble {
            position: absolute;
            bottom: -50px;
            border-radius: 50%;
            background-color: rgba(0, 123, 255, 0.6);
            animation: bubbleAnimation 6s infinite;
            opacity: 0;
        }

        .bubble:nth-child(1) {
            width: 80px;
            height: 80px;
            animation-duration: 6s;
            animation-delay: 0s;
        }

        .bubble:nth-child(2) {
            width: 60px;
            height: 60px;
            animation-duration: 8s;
            animation-delay: 2s;
        }

        .bubble:nth-child(3) {
            width: 100px;
            height: 100px;
            animation-duration: 7s;
            animation-delay: 1s;
        }

        .bubble:nth-child(4) {
            width: 90px;
            height: 90px;
            animation-duration: 9s;
            animation-delay: 3s;
        }

        .bubble:nth-child(5) {
            width: 50px;
            height: 50px;
            animation-duration: 10s;
            animation-delay: 5s;
        }

        @keyframes bubbleAnimation {
            0% {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
            100% {
                transform: translateY(-600px) scale(1.2);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Form section on the left -->
        <div class="form-section">
            <h2>Login</h2>
            <form id="loginForm" method="POST" action="login_code.php">
                <input type="hidden" name="login" value="1">
                
                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
            <a href="register.php" class="register-link">Don't have an account? Register</a>
            <a href="index.php" class="btn btn-secondary btn-block mt-3">Back</a>
        </div>
        <!-- Image section on the right -->
        <div class="image-section"></div>
    </div>

    <!-- Bubble elements -->
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>
    <div class="bubble"></div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#loginForm').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'POST',
                    url: 'login_code.php',
                    data: $(this).serialize(),
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                confirmButtonText: 'OK'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href = 'dashboard.php';
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: response.message
                            });
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>
