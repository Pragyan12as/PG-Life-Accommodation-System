<?php
session_start();
include 'db_connect.php';

// 1. Get Property ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}
$id = $_GET['id'];

// 2. FETCH PROPERTY + OWNER DETAILS
$sql = "SELECT p.*, u.full_name as owner_name, u.phone as owner_phone, u.email as owner_email 
        FROM properties p 
        JOIN users u ON p.owner_id = u.id 
        WHERE p.id = '$id'";

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "Property not found!";
    exit();
}

// 3. CALCULATE AVAILABILITY
$total_beds = $row['total_beds'];
$count_sql = "SELECT COUNT(*) as booked FROM bookings WHERE property_id = '$id' AND status = 'confirmed'";
$count_result = mysqli_query($conn, $count_sql);
$count_data = mysqli_fetch_assoc($count_result);

$beds_taken = $count_data['booked'];
$beds_available = $total_beds - $beds_taken;

// 4. Handle Review Submission
if (isset($_POST['submit_review'])) {
    if(!isset($_SESSION['user_id'])) {
        echo "<script>alert('Please Login to write a review');</script>";
    } else {
        $user_id = $_SESSION['user_id'];
        $rating = $_POST['rating'];
        $review_text = $_POST['review_text'];
        
        $review_sql = "INSERT INTO reviews (property_id, user_id, rating, review_text) VALUES ('$id', '$user_id', '$rating', '$review_text')";
        mysqli_query($conn, $review_sql);
        header("Location: property_details.php?id=$id"); 
        exit();
    }
}

// 5. Fetch Reviews
$reviews_query = "SELECT r.*, u.full_name FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.property_id = '$id' ORDER BY r.created_at DESC";
$reviews_result = mysqli_query($conn, $reviews_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $row['title']; ?> - PG Life</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f8f9fa; }
        .carousel-item img { height: 450px; object-fit: cover; border-radius: 8px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark bg-dark mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="logo.jpg" alt="Logo" width="40" height="40" class="me-2 rounded-circle border border-white">
                <span class="fw-bold">PG LIFE</span>
            </a>
            <a href="index.php" class="btn btn-outline-light btn-sm">Back to Home</a>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row">
            
            <div class="col-md-8">
                
                <div class="card shadow-sm mb-4 border-0 p-1 bg-white">
                    <div id="roomCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="uploads/<?php echo $row['image_path']; ?>" class="d-block w-100" alt="Main Photo">
                            </div>
                            <?php if(!empty($row['image2'])): ?>
                            <div class="carousel-item">
                                <img src="uploads/<?php echo $row['image2']; ?>" class="d-block w-100" alt="Second Photo">
                            </div>
                            <?php endif; ?>
                            <?php if(!empty($row['image3'])): ?>
                            <div class="carousel-item">
                                <img src="uploads/<?php echo $row['image3']; ?>" class="d-block w-100" alt="Third Photo">
                            </div>
                            <?php endif; ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#roomCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#roomCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                        </button>
                    </div>
                </div>
                
                <div class="card shadow-sm p-4 mb-5 border-0">
                    <h4 class="mb-4">⭐ Customer Reviews</h4>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                    <div class="bg-light p-3 rounded mb-4 border">
                        <form method="POST">
                            <label class="fw-bold mb-2">Write a Review:</label>
                            <div class="d-flex gap-2 mb-2">
                                <select name="rating" class="form-select w-auto">
                                    <option value="5">5 Stars (Excellent)</option>
                                    <option value="4">4 Stars (Good)</option>
                                    <option value="3">3 Stars (Average)</option>
                                </select>
                            </div>
                            <textarea name="review_text" class="form-control mb-2" rows="2" placeholder="Share your experience..." required></textarea>
                            <button type="submit" name="submit_review" class="btn btn-primary btn-sm px-4">Post Review</button>
                        </form>
                    </div>
                    <?php endif; ?>

                    <div class="reviews-list">
                        <?php if(mysqli_num_rows($reviews_result) > 0): ?>
                            <?php while($review = mysqli_fetch_assoc($reviews_result)): ?>
                                <div class="d-flex border-bottom pb-3 mb-3">
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold mb-0"><?php echo $review['full_name']; ?></h6>
                                        <div class="text-warning small mb-1">
                                            <?php echo str_repeat("★", $review['rating']); ?>
                                        </div>
                                        <p class="text-muted small mb-0"><?php echo $review['review_text']; ?></p>
                                    </div>
                                    <small class="text-muted"><?php echo date('d M Y', strtotime($review['created_at'])); ?></small>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p class="text-center text-muted py-3">No reviews yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow border-0 p-4 sticky-top" style="top: 20px;">
                    
                    <h2 class="fw-bold mb-1"><?php echo $row['title']; ?></h2>
                    <p class="text-muted mb-3">
                        <span class="badge bg-secondary"><?php echo $row['state']; ?></span> 
                        <span class="badge bg-info text-dark"><?php echo $row['type']; ?></span>
                    </p>
                    
                    <h3 class="text-primary fw-bold mb-3">₹<?php echo $row['price']; ?> <span class="fs-6 text-muted fw-normal">/ month</span></h3>

                    <div class="mb-4 text-center">
                        <?php if($beds_available > 0): ?>
                            <?php if($row['type'] == 'PG (Shared)'): ?>
                                <div class="alert alert-success border-success py-2">
                                    <h5 class="alert-heading fw-bold mb-0">✅ <?php echo $beds_available; ?> Beds Left</h5>
                                    <small>Hurry! Filling fast.</small>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-success border-success py-2">
                                    <h5 class="alert-heading fw-bold mb-0">✅ Available</h5>
                                    <small>Ready to Move In</small>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="alert alert-danger border-danger py-2">
                                <h5 class="alert-heading fw-bold mb-0">❌ House Full</h5>
                                <small>No current vacancies.</small>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold text-uppercase small text-muted">Hosted By</h6>
                        <div class="bg-light p-3 rounded border">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 45px; height: 45px; font-weight:bold; font-size: 1.2rem;">
                                    <?php echo strtoupper(substr($row['owner_name'], 0, 1)); ?>
                                </div>
                                <div>
                                    <p class="mb-0 fw-bold text-dark"><?php echo $row['owner_name']; ?></p>
                                    <small class="text-success fw-bold">✔ Verified Owner</small>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <a href="tel:<?php echo $row['owner_phone']; ?>" class="btn btn-outline-dark btn-sm text-start">
                                    📞 <?php echo $row['owner_phone']; ?>
                                </a>
                                <a href="mailto:<?php echo $row['owner_email']; ?>" class="btn btn-outline-dark btn-sm text-start">
                                    ✉️ <?php echo $row['owner_email']; ?>
                                </a>
                            </div>
                        </div>
                    </div>
                    <hr>

                    <h6 class="fw-bold">Description</h6>
                    <p class="text-muted small"><?php echo nl2br($row['description']); ?></p>
                    
                    <hr>

                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php if($beds_available > 0): ?>
                            <form action="book_property.php" method="POST">
                                <input type="hidden" name="property_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="book_now" class="btn btn-success w-100 py-3 fw-bold shadow-sm text-uppercase" onclick="return confirm('Send Booking Request to Owner?');">
                                    Request Booking
                                </button>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-secondary w-100 py-3 fw-bold text-uppercase" disabled>
                                ⚠️ Sold Out
                            </button>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary w-100 py-3 fw-bold">Login to Book</a>
                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>