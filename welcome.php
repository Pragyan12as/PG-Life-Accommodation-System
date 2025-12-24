<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to PG Life</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Custom Styles for the Welcome Page */
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .hero-section {
            /* Background Image */
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1555854877-bab0e564b8d5?ixlib=rb-1.2.1&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
        }
        .hero-content h1 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .hero-content p {
            font-size: 1.5rem;
            margin-bottom: 40px;
            color: #f8f9fa;
        }
        .btn-custom {
            padding: 15px 40px;
            font-size: 1.2rem;
            border-radius: 50px;
            text-transform: uppercase;
            font-weight: bold;
            transition: transform 0.3s;
        }
        .btn-custom:hover {
            transform: scale(1.05);
        }
        .features-icon {
            font-size: 3rem;
            color: #ffc107;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top p-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="logo.jpg" alt="Logo" width="50" height="50" class="me-2 rounded-circle">
                <span class="fw-bold fs-3">PG LIFE</span>
            </a>
            <div>
                <a href="login.php" class="btn btn-outline-light me-2">Login</a>
                <a href="register.php" class="btn btn-warning">Sign Up</a>
            </div>
        </div>
    </nav>

    <div class="hero-section">
        <div class="container hero-content">
            <h1>Find Your Second Home</h1>
            <p>The easiest way to find PGs, Hostels, and Rental Rooms across India.</p>
            <p>No Brokers. No Hassle. Just Comfort.</p>
            
            <a href="index.php" class="btn btn-warning btn-custom text-dark mt-3">Get Started &rarr;</a>
        </div>
    </div>

    <div class="container py-5 text-center">
        <h2 class="mb-5 fw-bold">Why Choose PG Life?</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="p-4 shadow-sm rounded">
                    <div class="features-icon">&#127968;</div> <h4>Verified Rooms</h4>
                    <p class="text-muted">We ensure every listing is genuine and verified for your safety.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="p-4 shadow-sm rounded">
                    <div class="features-icon">&#128176;</div> <h4>Zero Brokerage</h4>
                    <p class="text-muted">Connect directly with owners. Save money by avoiding middlemen.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="p-4 shadow-sm rounded">
                    <div class="features-icon">&#128269;</div> <h4>Smart Search</h4>
                    <p class="text-muted">Filter by price, location, and room type to find your perfect match.</p>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3">
        <p class="mb-0">&copy; 2025 PG Life. Designed by Pragyan Saswat Panda.</p>
    </footer>

</body>
</html>