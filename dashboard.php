<?php
session_start();
include 'db_connect.php';

// 1. Security Check: Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 2. Verify User Role (Double Security)
$user_sql = "SELECT * FROM users WHERE id = '$user_id'";
$user_result = mysqli_query($conn, $user_sql);
$user_data = mysqli_fetch_assoc($user_result);

if($user_data['role'] != 'owner') {
    echo "<div style='text-align:center; padding:50px;'>
            <h2>Access Denied</h2>
            <p>You are logged in as a Student. This page is for Owners only.</p>
            <a href='index.php'>Go Home</a>
          </div>";
    exit();
}

// 3. Fetch My Properties
$prop_sql = "SELECT * FROM properties WHERE owner_id = '$user_id' ORDER BY id DESC";
$prop_result = mysqli_query($conn, $prop_sql);

// 4. Fetch BOOKING REQUESTS for this Owner
// We use a JOIN query to connect bookings -> properties -> owner
$book_sql = "SELECT b.*, p.title as property_name 
             FROM bookings b 
             JOIN properties p ON b.property_id = p.id 
             WHERE p.owner_id = '$user_id' 
             ORDER BY b.booking_date DESC";
$book_result = mysqli_query($conn, $book_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Owner Dashboard - PG Life</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="logo.jpg" alt="Logo" width="40" height="40" class="me-2 rounded-circle">
                <span class="fw-bold">PG LIFE - Owner Panel</span>
            </a>
            <div class="d-flex">
                <span class="text-white me-3 align-self-center d-none d-md-block">Welcome, <?php echo $user_data['full_name']; ?></span>
                <a href="index.php" class="btn btn-outline-light btn-sm me-2">Back to Home</a>
                <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        
        <h4 class="mb-3 text-primary">📢 Recent Booking Requests</h4>
        <div class="card shadow-sm mb-5">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-secondary">
                            <tr>
                                <th>Student Name</th>
                                <th>Phone Number</th>
                                <th>Property Requested</th>
                                <th>Date</th>
                                <th>Status / Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($book_result) > 0): ?>
                                <?php while($booking = mysqli_fetch_assoc($book_result)): ?>
                                    <tr>
                                        <td class="fw-bold"><?php echo $booking['full_name']; ?></td>
                                        
                                        <td>
                                            <a href="tel:<?php echo $booking['phone']; ?>" class="text-decoration-none fw-bold text-dark">
                                                📞 <?php echo $booking['phone']; ?>
                                            </a>
                                        </td>
                                        
                                        <td><?php echo $booking['property_name']; ?></td>
                                        
                                        <td class="small text-muted"><?php echo date('d M Y', strtotime($booking['booking_date'])); ?></td>
                                        
                                        <td>
                                            <?php if($booking['status'] == 'pending'): ?>
                                                <a href="update_booking.php?id=<?php echo $booking['id']; ?>&status=confirmed" class="btn btn-sm btn-success me-1">
                                                    ✅ Accept
                                                </a>
                                                <a href="update_booking.php?id=<?php echo $booking['id']; ?>&status=cancelled" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to REJECT this booking?');">
                                                    ❌ Reject
                                                </a>
                                            
                                            <?php elseif($booking['status'] == 'confirmed'): ?>
                                                <span class="badge bg-success fs-6">Confirmed</span>
                                            
                                            <?php else: ?>
                                                <span class="badge bg-danger fs-6">Cancelled</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <h5>No booking requests yet.</h5>
                                        <p class="small">Wait for students to find your rooms!</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="text-success">🏠 My Properties</h4>
            <a href="add_property.php" class="btn btn-success">+ Add New Room</a>
        </div>

        <div class="card shadow-sm mb-5">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0 align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Price</th>
                                <th>Type</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($prop_result) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($prop_result)): ?>
                                    <tr>
                                        <td>
                                            <img src="uploads/<?php echo $row['image_path']; ?>" width="80" height="50" style="object-fit: cover; border-radius: 5px;">
                                        </td>
                                        <td class="fw-bold"><?php echo $row['title']; ?></td>
                                        <td>₹<?php echo $row['price']; ?></td>
                                        <td><span class="badge bg-info text-dark"><?php echo $row['type']; ?></span></td>
                                        <td>
                                            <a href="property_details.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">View</a>
                                            <a href="edit_property.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                            <a href="delete_property.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Permanently delete this property?');">Delete</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <h4>No properties found!</h4>
                                        <p>Click "Add New Room" to upload your first house.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</body>
</html>